<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

try {
    $role = isset($_GET["role"]) ? $_GET["role"] : "";

    if ($role && in_array($role, ["admin", "teacher"])) {
        $query = "SELECT * FROM users WHERE role = :role";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":role", $role);
    } else {
        $query = "SELECT * FROM users";
        $stmt = $conn->prepare($query);
    }

    $stmt->execute();
    $referrals = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($referrals);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
