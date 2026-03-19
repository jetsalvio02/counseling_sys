<?php
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $studentId = intval($_GET['id']); // sanitize input

    $query = "DELETE FROM student_data WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $studentId);

    if ($stmt->execute()) {
        header("Location: " . BASE_URL . "counseling/?deleted=1");
        exit();
    } else {
        echo "Failed to delete record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "No student ID provided.";
}
?>
