<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

try {
    $month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

    // Parse the month (expected format: YYYY-MM)
    $parts = explode('-', $month);
    $year = isset($parts[0]) ? intval($parts[0]) : date('Y');
    $monthNum = isset($parts[1]) ? intval($parts[1]) : date('n');

    $query = "SELECT referrals.id, referrals.level, referrals.reasons, referrals.initial_actions, 
              referrals.student_agreement, referrals.designation, referrals.contact_no, referrals.date_submitted, 
              referrals.student_id, referrals.reffered_by, referrals.status, referrals.date_created,
              student_inventory.personal_id, 
              personal_data.full_name AS STUDENT_NAME,
              users.full_name AS REFERRED_BY
              FROM referrals
              LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
              LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
              LEFT JOIN users ON referrals.reffered_by = users.user_id
              WHERE YEAR(referrals.date_submitted) = :year AND MONTH(referrals.date_submitted) = :month
              ORDER BY referrals.date_created DESC";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(":year", $year);
    $stmt->bindParam(":month", $monthNum);
    $stmt->execute();
    $referrals = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($referrals);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}

