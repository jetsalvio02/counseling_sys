<?php
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

if (isset($_POST["btn-submit"])) {
    $fullname = $_POST["fullname"];
    $age = $_POST["age"];
    $sex = $_POST["sex"];
    $religion = $_POST["religion"];
    $nickname = $_POST["nickname"];
    $contactNumber = $_POST["contactNumber"];
    $fbAccount = $_POST["fbAccount"];
    $dob = $_POST["dob"];
    $birthPlace = $_POST["birthPlace"];
    $presentAddress = $_POST["presentAddress"];

    // family Background
    $fatherName = trim($_POST["fatherName"]);
    $fatherAge = $_POST["fatherAge"];
    $fatherStatus = $_POST["fatherStatus"];
    $fatherOccupation = $_POST["fatherOccupation"];
    $fatherWorkplace = $_POST["fatherWorkplace"];
    $fatherEduAtt = $_POST["fatherEduAtt"];
    $fatherContact = $_POST["fatherContact"];


    $personal_data = [
        "fullname" => $fullname,
        "age" => $age,
        "sex" => $sex,
        "religion" => $religion,
        "nickname" => $nickname,
        "contactNumber" => $contactNumber,
        "fbAccount" => $fbAccount,
        "dob" => $dob,
        "birthPlace" => $birthPlace,
        "presentAdress" => $presentAddress,
    ];

    $family_background = [
        "fatherName" => $fatherName,
        "fatherAge" => $fatherAge,
        "fatherStatus" => $fatherStatus,
        "fatherOccupation" =>  $fatherOccupation,
        "fatherWorkplace " => $fatherWorkplace,
        "fatherEduAtt " => $fatherEduAtt,
        "fatherContact" => $fatherContact
    ];

    $personalDataJson = json_encode($personal_data);
    $familtyBackgroundJson = json_encode($family_background);

    $query = "INSERT INTO student_inventory(personal_data, family_background) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $personalDataJson, $familtyBackgroundJson);
    if ($stmt->execute()) {
        header("Location: " . BASE_URL . "student-inventory/");
    } else {
        echo "Failed to submit";
    }
}
