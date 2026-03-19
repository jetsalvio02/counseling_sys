<?php
require_once dirname(dirname(__DIR__)) . "/config/helper.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (empty($data["case_status"]) || empty($data["follow_ups"]) || empty($data["referred_to"]) || empty($data["referral_id"])) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

if (!is_array($data["case_status"])) {
    http_response_code(400);
    echo json_encode(["message" => "Case Status must be an array"]);
    exit;
}

$caseStatus = json_encode($data["case_status"]);
$followUps = validate($data["follow_ups"]);
$referredTo = validate($data["referred_to"]);
$referralId = validate($data["referral_id"]);


try {
    $query = "INSERT INTO acknowledgement(case_status, follow_ups, referred_to, referral_id) 
    VALUES (:case_status, :follow_ups, :referred_to, :referral_id)";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":case_status", $caseStatus);
    $stmt->bindParam(":follow_ups", $followUps);
    $stmt->bindParam(":referred_to", $referredTo);
    $stmt->bindParam(":referral_id", $referralId);
    $stmt->execute();

    $updateQuery = "UPDATE referrals SET has_acknowledge = 1 WHERE id = :referral_id";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bindParam(":referral_id", $referralId, PDO::PARAM_INT);
    $updateStmt->execute();

    http_response_code(201);
    echo json_encode(["message" => "Acknowledgement created successfully"], JSON_PRETTY_PRINT);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
