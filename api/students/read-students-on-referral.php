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
    $query = "SELECT *, student_inventory.id, student_inventory.family_background_id, student_inventory.personal_id, 
    personal_data.full_name AS STUDENT_NAME, family_background.guardian_name AS GUARDIAN,
    family_background.guardian_contact_no AS GUARDIAN_NO
    FROM student_inventory
    LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
    LEFT JOIN scholastic_record ON student_inventory.scholastic_id = scholastic_record.id
    LEFT JOIN family_background ON student_inventory.family_background_id = family_background.id";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($results, JSON_PRETTY_PRINT);
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
