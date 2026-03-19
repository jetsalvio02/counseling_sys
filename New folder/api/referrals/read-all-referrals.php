<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

try {
    $query = "SELECT referrals.id, referrals.level, referrals.reasons, referrals.initial_actions, 
    referrals.student_agreement, referrals.designation, referrals.contact_no, referrals.has_acknowledge,
    referrals.date_submitted, referrals.student_id, student_inventory.personal_id,
    personal_data.full_name AS STUDENT_NAME, referrals.reffered_by 
    FROM referrals
    LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
    LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
    WHERE referrals.reffered_by = :reffered_by";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":reffered_by", $_GET["reffered_by"]);
    $stmt->execute();
    $referrals = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($referrals);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
