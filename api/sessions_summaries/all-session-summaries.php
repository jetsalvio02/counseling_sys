<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
require_once dirname(dirname(__DIR__)) . "/config/helper.php";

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
    $query = "SELECT sessions_summaries.id, sessions_summaries.session_date, referrals.student_id, 
    referrals.level AS GRADE_LEVEL, 
    student_inventory.personal_id, personal_data.first_name, personal_data.middle_name, personal_data.last_name FROM sessions_summaries
    LEFT JOIN referrals ON sessions_summaries.referral_id = referrals.id
    LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
    LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id";

    $stmt = $conn->prepare($query);
    $stmt->execute();
    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($res);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal server error: " . $e->getMessage()]);
}
