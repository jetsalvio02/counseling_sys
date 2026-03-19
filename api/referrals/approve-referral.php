<?php
require_once dirname(__DIR__, 2) . "/config/db.php";

header("Content-Type: application/json");

if (!isset($_GET['id'])) {
    echo json_encode(["error" => "Missing referral ID"]);
    exit;
}

$id = $_GET['id'];

try {
    $stmt = $conn->prepare("UPDATE referrals SET status = 1 WHERE id = :id");
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    echo json_encode(["success" => true, "message" => "Referral approved"]);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
