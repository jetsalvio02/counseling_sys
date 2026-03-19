<?php
require_once("../config/db.php");

// Check if the user is logged in
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

// Check if an ID was passed via GET
if (!isset($_GET['id'])) {
    echo "No referral ID provided.";
    exit();
}

$referralId = intval($_GET['id']); // ensure it's an integer for safety

// Prepare and execute the delete statement
$query = "DELETE FROM referral WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $referralId);

if ($stmt->execute()) {
    // Redirect back to the list or success page
    header("Location: " . BASE_URL . "referral/");
    exit();
} else {
    echo "Failed to delete referral: " . $stmt->error;
}
?>
