<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
require_once dirname(dirname(__DIR__)) . "/config/helper.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle preflight request
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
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
    // Check if session exists
    $checkQuery = "SELECT id FROM sessions_summaries WHERE id = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->execute([$id]);
    
    if (!$checkStmt->fetch()) {
        http_response_code(404);
        echo json_encode(["message" => "Session not found"]);
        exit;
    }

    // Delete the session
    $query = "DELETE FROM sessions_summaries WHERE id = ?";
    $stmt = $conn->prepare($query);
    $result = $stmt->execute([$id]);

    if ($result) {
        http_response_code(200);
        echo json_encode([
            "message" => "Session deleted successfully",
            "id" => $id
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to delete session"]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal server error: " . $e->getMessage()]);
}
?>