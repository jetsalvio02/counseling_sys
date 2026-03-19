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


if ($_SERVER["REQUEST_METHOD"] === "GET") {
    try {
        $query = "SELECT *, student_inventory.id, student_inventory.personal_id, personal_data.full_name AS STUDENT_NAME FROM student_inventory
        LEFT JOIN scholastic_record ON student_inventory.scholastic_id = scholastic_record.id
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
}
