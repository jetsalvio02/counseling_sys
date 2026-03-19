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
    $query = "SELECT referrals.id, CONCAT(referrals.grade, '-', referrals.level) AS GRADE_LEVEL, 
    referrals.student_id, student_inventory.personal_id, CONCAT (personal_data.first_name, personal_data.middle_name, '
    ' ,personal_data.last_name) AS STUDENT FROM referrals
    LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
    LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($results);
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
