<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
require_once dirname(dirname(__DIR__)) . "/config/constants.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get the referral ID from query parameter
$referral_id = $_GET['id'] ?? null;

if (!$referral_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Referral ID is required']);
    exit;
}

try {
    // Optional: Check if the referral belongs to the logged-in teacher
    if (isset($_SESSION['user_id'])) {
        $check_stmt = $conn->prepare("SELECT reffered_by FROM referrals WHERE id = :id");
        $check_stmt->bindParam(':id', $referral_id, PDO::PARAM_INT);
        $check_stmt->execute();
        $referral = $check_stmt->fetch(PDO::FETCH_ASSOC);

        if (!$referral) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Referral not found']);
            exit;
        }

        if ($referral['reffered_by'] != $_SESSION['user_id']) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
    }

    // Delete the referral
    $stmt = $conn->prepare("DELETE FROM referrals WHERE id = :id");
    $stmt->bindParam(':id', $referral_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Referral deleted successfully']);
    } else {
        throw new Exception('Failed to delete referral');
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
