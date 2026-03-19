<?php
// require_once dirname(__DIR__, 2) . "/config/db.php";


// $id = $_GET['id'];

// $query = $conn->prepare("UPDATE referrals SET status='not-approved' WHERE id=?");
// $query->bind_param("i", $id);

// if ($query->execute()) {
//     echo json_encode(["success" => true]);
// } else {
//     echo json_encode(["success" => false, "message" => "Query failed"]);
// }
require_once dirname(__DIR__, 2) . "/config/db.php";

header("Content-Type: application/json");

if (!isset($_GET['id'])) {
    echo json_encode(["error" => "Missing referral ID"]);
    exit;
}

$id = $_GET['id'];

try {
    $stmt = $conn->prepare("UPDATE referrals SET status = 0 WHERE id = :id");
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    echo json_encode(["success" => true, "message" => "Referral approved"]);
} catch (PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
