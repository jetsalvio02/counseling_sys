<?php
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);

    $query = "DELETE FROM student_inventory WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: " . BASE_URL . "student-inventory/");
        exit();
    } else {
        echo "Failed to delete record.";
    }
} else {
    echo "No ID specified.";
}
?>
