<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}

$id = $_GET["id"] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(["message" => "ID parameter is required"]);
    exit;
}

try {
    $quert = "SELECT *, referrals.id, referrals.designation, referrals.reffered_by, users.full_name AS REFERRED_BY,
    referrals.student_id, student_inventory.personal_id, personal_data.full_name AS STUDENT_NAME,
    referrals.date_submitted
    FROM referrals
    LEFT JOIN users ON referrals.reffered_by = users.user_id
    LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
    LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
    WHERE referrals.id = :id";

    $stmt = $conn->prepare($quert);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    $referral = $stmt->fetch(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($referral, JSON_PRETTY_PRINT);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
