<?php
session_start();
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

if (isset($_POST["btn-update"])) {
    $id = $_POST["id"];
    $studentName = $_POST["studentName"];
    $gradeLevel = $_POST["gradeLevel"];
    $sex = $_POST["sex"];
    $dor = $_POST["dor"];
    $reasonReferral = $_POST["reasonReferral"];
    $actionsTaken = $_POST["actionsTaken"];
    $agreement = $_POST["agreement"];
    $parentName = $_POST["parentName"];
    $parentContact = $_POST["parentContact"];
    $referredBy = $_POST["referredBy"];
    $designation = $_POST["designation"];
    $contactNumber = $_POST["contactNumber"];
    $referringPerson = $_POST["referringPerson"];
    $department = $_POST["department"];
    $confirmation = $_POST["confirmation"];
    $caseStatus = $_POST["caseStatus"];
    $counselorName = $_POST["counselorName"];
    $date = $_POST["date"];

    $referral_list = [
        "studentName" => $studentName,
        "gradeLevel" => $gradeLevel,
        "sex" => $sex,
        "dor" => $dor,
        "reasonReferral" => $reasonReferral,
        "actionsTaken" => $actionsTaken,
        "agreement" => $agreement,
        "parentName" => $parentName,
        "parentContact" => $parentContact,
        "referredBy" => $referredBy,
        "designation" => $designation,
        "contactNumber" => $contactNumber,
        "referringPerson" => $referringPerson,
        "department" => $department,
        "confirmation" => $confirmation,
        "caseStatus" => $caseStatus,
        "counselorName" => $counselorName,
        "date" => $date
    ];

    $referralListJson = json_encode($referral_list);

    $query = "UPDATE referral SET referral_list = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $referralListJson, $id);

    if ($stmt->execute()) {
        header("Location: " . BASE_URL . "referral/");
        exit();
    } else {
        echo "Failed to update: " . $stmt->error;
    }
}
?>
