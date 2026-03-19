<?php
require_once("../config/db.php");
// session_start(); 

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

if (isset($_POST["btn-submit"])) {
    $studentName = $_POST["studentName"];
    $yearSection = $_POST["yearSection"];
    $sessionNumber = $_POST["sessionNumber"];
    $date = $_POST["date"];
    $problemStatement = $_POST["problemStatement"];
    $goal = $_POST["goal"];
    $technique = $_POST["technique"];
    $outcomes = $_POST["outcomes"];
    $plans = $_POST["plans"];
    $recommendations = $_POST["recommendations"];

    $session_summary = [
        "studentName" => $studentName,
        "yearSection" => $yearSection,
        "sessionNumber" => $sessionNumber,
        "date" => $date,
        "problemStatement" => $problemStatement,
        "goal" => $goal,
        "technique" => $technique,
        "outcomes" => $outcomes,
        "plans" => $plans,
        "recommendations" => $recommendations,
    ];

    $sessionSummaryJson = json_encode($session_summary);

    $query = "INSERT INTO session_summaries(session_summary) VALUES (?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $sessionSummaryJson); // Only 1 parameter

    if ($stmt->execute()) {
        header("Location: " . BASE_URL . "session_summaries/");
        exit();
    } else {
        echo "Failed to submit: " . $stmt->error;
    }

    $stmt->close();
}
?>
