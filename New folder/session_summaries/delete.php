<?php
require_once("../config/db.php");

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

// Check if the ID is provided and valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$id = intval($_GET['id']);

// Delete the session summary from the database
$query = "DELETE FROM session_summaries WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Redirect to session summaries page after successful deletion
    header("Location: " . BASE_URL . "session_summaries/");
    exit();
} else {
    echo "Error deleting session: " . $stmt->error;
}
?>
