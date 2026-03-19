<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

// Validate required fields
if (
    !isset($_POST['referral_id']) || !isset($_POST['attended_by']) ||
    !isset($_POST['case_at_hand']) || !isset($_POST['attending_counselor']) ||
    !isset($_POST['acknowledgement_date'])
) {
    $_SESSION['error'] = "All required fields must be filled.";
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

// Sanitize inputs
$referral_id = intval($_POST['referral_id']);
$attended_by = trim($_POST['attended_by']);
$case_at_hand = intval($_POST['case_at_hand']);
$attending_counselor = trim($_POST['attending_counselor']);
$acknowledgement_date = $_POST['acknowledgement_date'];

// Optional fields
$followup_count = isset($_POST['followup_count']) && $_POST['followup_count'] !== '' ? intval($_POST['followup_count']) : null;
$referred_to = isset($_POST['referred_to']) && $_POST['referred_to'] !== '' ? trim($_POST['referred_to']) : null;

try {
    // Check if acknowledgement already exists for this referral
    $checkStmt = $conn->prepare("SELECT id FROM acknowledgement WHERE referral_id = ?");
    $checkStmt->execute([$referral_id]);
    $exists = $checkStmt->fetch();

    if ($exists) {
        // Update existing record
        $stmt = $conn->prepare("
            UPDATE acknowledgement 
            SET attended_by = ?, 
                case_at_hand = ?, 
                attending_counselor = ?, 
                date = ?,
                followup_count = ?,
                referred_to = ?,
                updated_at = NOW()
            WHERE referral_id = ?
        ");
        $stmt->execute([
            $attended_by,
            $case_at_hand,
            $attending_counselor,
            $acknowledgement_date,
            $followup_count,
            $referred_to,
            $referral_id
        ]);
        $_SESSION['success'] = "Acknowledgement updated successfully!";
    } else {
        // Insert new record
        $stmt = $conn->prepare("
            INSERT INTO acknowledgement 
            (referral_id, attended_by, case_at_hand, attending_counselor, date, followup_count, referred_to, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $referral_id,
            $attended_by,
            $case_at_hand,
            $attending_counselor,
            $acknowledgement_date,
            $followup_count,
            $referred_to
        ]);
        $_SESSION['success'] = "Acknowledgement saved successfully!";
    }

    // Redirect back to the acknowledgement form
    header("Location: acknowledgement_form.php?id=" . $referral_id);
    exit;
} catch (PDOException $e) {
    $_SESSION['error'] = "Database error: " . $e->getMessage();
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}
