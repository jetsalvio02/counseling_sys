<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
require_once dirname(dirname(__DIR__)) . "/config/helper.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle preflight request
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}

try {
    // Get PUT data
    $input = json_decode(file_get_contents("php://input"), true);

    // Validate required fields
    if (
        !isset($input['id']) ||
        !isset($input['session_date']) ||
        !isset($input['session_number']) ||
        !isset($input['session_sop']) ||
        !isset($input['session_goal']) ||
        !isset($input['technique_used']) ||
        !isset($input['session_outcomes']) ||
        !isset($input['plans']) ||
        !isset($input['referral_id'])
    ) {
        http_response_code(400);
        echo json_encode(["message" => "Missing required fields"]);
        exit;
    }

    // Check if session exists
    $checkQuery = "SELECT id FROM sessions_summaries WHERE id = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->execute([$input['id']]);
    
    if (!$checkStmt->fetch()) {
        http_response_code(404);
        echo json_encode(["message" => "Session not found"]);
        exit;
    }

    // Update session
    $query = "UPDATE sessions_summaries SET 
        session_date = ?,
        session_number = ?,
        session_sop = ?,
        session_goal = ?,
        technique_used = ?,
        session_outcomes = ?,
        plans = ?,
        recommendations = ?,
        referral_id = ?
        WHERE id = ?";

    $stmt = $conn->prepare($query);
    $result = $stmt->execute([
        $input['session_date'],
        $input['session_number'],
        $input['session_sop'],
        $input['session_goal'],
        $input['technique_used'],
        $input['session_outcomes'],
        $input['plans'],
        $input['recommendations'] ?? 'NA',
        $input['referral_id'],
        $input['id']
    ]);

    if ($result) {
        http_response_code(200);
        echo json_encode([
            "message" => "Session updated successfully",
            "id" => $input['id']
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to update session"]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal server error: " . $e->getMessage()]);
}
?>