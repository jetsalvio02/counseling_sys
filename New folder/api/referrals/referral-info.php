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

try {
    $query = "SELECT referrals.id, CONCAT(referrals.grade, '-', referrals.level) AS GRADE_LEVEL, referrals.reasons, referrals.initial_actions, 
    referrals.student_agreement, referrals.guardian_name, referrals.guardian_contact_no, referrals.designation, 
    referrals.contact_no, referrals.date_submitted, referrals.student_id, student_inventory.personal_id, 
    personal_data.full_name AS STUDENT_NAME, referrals.reffered_by FROM referrals
    LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
    LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
    WHERE referrals.reffered_by = :reffered_by";
    $stmt = $conn->prepare($query);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
