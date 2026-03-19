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

// Check if ID is provided
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(["message" => "Session ID is required"]);
    exit;
}

$id = intval($_GET['id']);

try {
    $query = "SELECT 
        sessions_summaries.id,
        sessions_summaries.session_date,
        sessions_summaries.session_number,
        sessions_summaries.session_sop,
        sessions_summaries.session_goal,
        sessions_summaries.technique_used,
        sessions_summaries.session_outcomes,
        sessions_summaries.plans,
        sessions_summaries.recommendations,
        sessions_summaries.referral_id,
        CONCAT(referrals.grade, '-', referrals.level) AS GRADE_LEVEL,
        referrals.student_id,
        student_inventory.personal_id,
        personal_data.full_name AS STUDENT_NAME,
        personal_data.age,
        personal_data.sex,
        personal_data.contact_no,
        personal_data.present_address,
        referrals.reasons,
        users.full_name AS COUNSELOR_NAME,
        sessions_summaries.date_created
    FROM sessions_summaries
    LEFT JOIN referrals ON sessions_summaries.referral_id = referrals.id
    LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
    LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
    LEFT JOIN users ON sessions_summaries.created_by = users.user_id
    WHERE sessions_summaries.id = ?";

    $stmt = $conn->prepare($query);
    $stmt->execute([$id]);
    $session = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$session) {
        http_response_code(404);
        echo json_encode(["message" => "Session summary not found"]);
        exit;
    }

    http_response_code(200);
    echo json_encode($session);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal server error: " . $e->getMessage()]);
}
?>