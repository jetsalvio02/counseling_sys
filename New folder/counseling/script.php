<?php
require_once("../config/db.php");


if (isset($_POST["create-student-data"])) {
    $student_id = $_POST["student_id"];
    $email = $_POST["email"];
    $nationality = $_POST["nationality"];

    if (empty($student_id) || empty($email) || empty($nationality)) {
        echo "<scrip>alert('Fields are required');</script>";
        exit();
    }

    $query = "INSERT INTO student_data(email, nationality, student_id) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $email, $nationality, $student_id);

    if ($stmt->execute()) {
        echo "<script>alert('Successfully Submitted');</script>";
        echo '<script>window.location.href = "' . BASE_URL . 'counseling/";</script>';
        exit();
    } else {
        echo "<script>alert('Failed to Submitted');</script>";
        exit();
    }
}

if (isset($_POST["update-student-data"])) {
    $id = $_POST["couselee_id"];
    $email = $_POST["email"];
    $nationality = $_POST["nationality"];
    $student_id = $_POST["student_id"];

    if (empty($id) || empty($student_id) || empty($email) || empty($nationality)) {
        echo "<script>alert('Fields are required');</script>";
        exit();
    }

    $updateQuery = "UPDATE student_data SET email = ?, nationality = ?, student_id = ? WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("ssii", $email, $nationality, $student_id, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Successfully Submitted');</script>";
        echo '<script>window.location.href = "' . BASE_URL . 'counseling/";</script>';
        exit();
    } else {
        echo "<script>alert('Failed to Submitted');</script>";
        exit();
    }
}
