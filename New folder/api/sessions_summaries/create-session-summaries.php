<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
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

if (
    empty($data["session_date"]) || empty($data["session_number"]) ||
    empty($data["session_sop"]) || empty($data["session_goal"]) ||
    empty($data["technique_used"]) || empty($data["session_outcomes"]) ||
    empty($data["plans"]) || empty($data["referral_id"])
) {
    http_response_code(400);
    echo json_encode(["message" => "Fields are required"]);
    exit;
}

try {
    $query = "INSERT INTO sessions_summaries (session_date, session_number, session_sop, session_goal,
    technique_used, session_outcomes, plans, recommendations, referral_id) VALUES (:session_date, 
    :session_number, :session_sop, :session_goal, :technique_used, :session_outcomes, :plans, 
    :recommendations, :referral_id)";

    $stmt = $conn->prepare($query);

    // Bind parameters
    $stmt->bindParam(":session_date", $data["session_date"]);
    $stmt->bindParam(":session_number", $data["session_number"]);
    $stmt->bindParam(":session_sop", $data["session_sop"]);
    $stmt->bindParam(":session_goal", $data["session_goal"]);
    $stmt->bindParam(":technique_used", $data["technique_used"]);
    $stmt->bindParam(":session_outcomes", $data["session_outcomes"]);
    $stmt->bindParam(":plans", $data["plans"]);
    $stmt->bindParam(":recommendations", $data["recommendations"]);
    $stmt->bindParam(":referral_id", $data["referral_id"]);

    $stmt->execute();

    http_response_code(201);
    echo json_encode(["message" => "Session saved successfully"]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Database error", "error" => $e->getMessage()]);
}
