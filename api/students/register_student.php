<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$requiredFields = [
    // PERSONAL DATA
    "full_name",
    "age",
    "sex",
    "religion",
    "nickname",
    "contact_no",
    "fb_account",
    "dob",
    "birth_place",
    "present_address",
    // FAMILY BACKGROUND
    "father_name",
    "father_age",
    "father_status",
    "father_occupation",
    "father_workplace",
    "father_edu_att",
    "father_contact_no",
    "mother_name",
    "mother_age",
    "mother_status",
    "mother_occupation",
    "mother_workplace",
    "mother_edu_att",
    "mother_contact_no",
    "monthly_income",
    "parent_status",
    "living_with",
    "father_attitude_values",
    "mother_attitude_values",
    "family_members",
    "family_members_studying",
    "birth_order",
    "guardian_name",
    "guardian_contact_no",
    "relationship",
    "address",
    // SCHOLASTIC RECORD
    "grade_six",
    "school_address",
    "current_school_address",
    "current_year_section",
    "school_last_att",
    "school_last_address",
    "prev_honor_award",
    "best_subjects",
    "least_subjects",
    // HEALTH CONDITION
    "illnesses",
    "allergies",
    "concerns",
    "accidental",
    // PERSONALITY DATA
    "personality",
    "things_like",
    "things_hate",
    "free_time",
    "talent_skills",
    // SOCIAL RELATIONSHIPS DATA
    "home_terms",
    "school_terms",
    // AREAS OF CONCERN
    "areas_concerns",
    // NARRATIVES
    "plans",
    "future"
];

foreach ($requiredFields as $field) {
    if (
        !isset($data[$field]) ||
        (is_string($data[$field]) && trim($data[$field]) === "") ||
        (is_array($data[$field]) && empty($data[$field]))
    ) {
        http_response_code(400);
        echo json_encode(["message" => "Fields are required"]);
        exit;
    }
}

// PERSONAL DATA
$fullName        = trim($data["full_name"]);
$age             = trim($data["age"]);
$sex             = trim($data["sex"]);
$religion        = trim($data["religion"]);
$nickname        = trim($data["nickname"]);
$contactNo       = trim($data["contact_no"]);
$fbAccount       = trim($data["fb_account"]);
$dob             = trim($data["dob"]);
$birthPlace      = trim($data["birth_place"]);
$presentAddress  = trim($data["present_address"]);
$email           = trim($data["email"]);
$nationality     = trim($data["nationality"]);

// FAMILY BACKGROUND
$fatherName      = trim($data["father_name"]);
$fatherAge       = trim($data["father_age"]);
$fatherStatus    = trim($data["father_status"]);
$fatherOccupation = trim($data["father_occupation"]);
$fatherWorkplace = trim($data["father_workplace"]);
$fatherEduAtt    = trim($data["father_edu_att"]);
$fatherContact   = trim($data["father_contact_no"]);

$motherName      = trim($data["mother_name"]);
$motherAge       = trim($data["mother_age"]);
$motherStatus    = trim($data["mother_status"]);
$motherOccupation = trim($data["mother_occupation"]);
$motherWorkplace = trim($data["mother_workplace"]);
$motherEduAtt    = trim($data["mother_edu_att"]);
$motherContact   = trim($data["mother_contact_no"]);

$monthlyIncome   = trim($data["monthly_income"]);
$parentsStatus   = isset($data["parent_status"]) ? json_encode($data["parent_status"]) : json_encode([]);
$livingWith      = trim($data["living_with"]);
$fatherAttitudeValues = trim($data["father_attitude_values"]);
$motherAttitudeValues = trim($data["mother_attitude_values"]);
$familyMembers   = trim($data["family_members"]);
$studyingMembers = trim($data["family_members_studying"]);
$birthOrder      = trim($data["birth_order"]);
$guardianName    = trim($data["guardian_name"]);
$guardianContactNo = trim($data["guardian_contact_no"]);
$relationship    = trim($data["relationship"]);
$address         = trim($data["address"]);

// SCHOLASTIC RECORD
$grade_six       = trim($data["grade_six"]);
$school_address  = trim($data["school_address"]);
$current_school_address = trim($data["current_school_address"]);
$current_year_section = trim($data["current_year_section"]);
$school_last_att = trim($data["school_last_att"]);
$school_last_address = trim($data["school_last_address"]);

$prev_honor_award = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["prev_honor_award"] ?? [])));
$best_subjects    = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["best_subjects"] ?? [])));
$least_subjects   = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["least_subjects"] ?? [])));

// HEALTH CONDITION
$illnesses       = json_encode((array)($data["illnesses"] ?? []));
$allergies       = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["allergies"] ?? [])));
$concerns        = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["concerns"] ?? [])));
$accidental      = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["accidental"] ?? [])));

// PERSONALITY DATA
$personality     = isset($data["personality"]) ? json_encode($data["personality"]) : json_encode([]);
$things_like     = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["things_like"] ?? [])));
$things_hate     = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["things_hate"] ?? [])));
$free_time       = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["free_time"] ?? [])));
$talent_skills   = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["talent_skills"] ?? [])));

// SOCIAL RELATIONSHIPS DATA
$home_terms      = isset($data["home_terms"]) ? json_encode($data["home_terms"]) : json_encode([]);
$school_terms    = isset($data["school_terms"]) ? json_encode($data["school_terms"]) : json_encode([]);

// AREAS OF CONCERN
$areasConcerns   = trim($data["areas_concerns"]);

// NARRATIVES
$plans           = trim($data["plans"]);
$future          = trim($data["future"]);

try {
    // PERSONAL DATA
    $pquery = "INSERT INTO personal_data (full_name, age, sex, religion, nickname, contact_no, fb_account, dob, birth_place, present_address, email_address, nationality)
               VALUES (:full_name, :age, :sex, :religion, :nickname, :contact_no, :fb_account, :dob, :birth_place, :present_address, :email, :nationality)";
    $pstmt = $conn->prepare($pquery);
    $pstmt->bindParam(":full_name", $fullName);
    $pstmt->bindParam(":age", $age);
    $pstmt->bindParam(":sex", $sex);
    $pstmt->bindParam(":religion", $religion);
    $pstmt->bindParam(":nickname", $nickname);
    $pstmt->bindParam(":contact_no", $contactNo);
    $pstmt->bindParam(":fb_account", $fbAccount);
    $pstmt->bindParam(":dob", $dob);
    $pstmt->bindParam(":birth_place", $birthPlace);
    $pstmt->bindParam(":present_address", $presentAddress);
    $pstmt->bindParam(":email", $presentAddress);
    $pstmt->bindParam(":present_address", $presentAddress);
    $pstmt->bindParam(":email", $email);
    $pstmt->bindParam(":nationality", $nationality);
    $pstmt->execute();

    // FAMILY BACKGROUND
    $fbquery = "INSERT INTO family_background(father_name, father_age, father_status, father_occupation, father_workplace, father_edu_att, father_contact_no,
        mother_name, mother_age, mother_status, mother_occupation, mother_workplace, mother_edu_att, mother_contact_no,
        monthly_income, parent_status, living_with, father_attitude_values, mother_attitude_values,
        family_members, studying_members, birth_order, guardian_name, guardian_contact_no, relationship, address)
        VALUES (:father_name, :father_age, :father_status, :father_occupation, :father_workplace, :father_edu_att, :father_contact_no,
        :mother_name, :mother_age, :mother_status, :mother_occupation, :mother_workplace, :mother_edu_att, :mother_contact_no,
        :monthly_income, :parent_status, :living_with, :father_attitude_values, :mother_attitude_values,
        :family_members, :studying_members, :birth_order, :guardian_name, :guardian_contact_no, :relationship, :address)";
    $fbstmt = $conn->prepare($fbquery);
    $fbstmt->bindParam(":father_name", $fatherName);
    $fbstmt->bindParam(":father_age", $fatherAge);
    $fbstmt->bindParam(":father_status", $fatherStatus);
    $fbstmt->bindParam(":father_occupation", $fatherOccupation);
    $fbstmt->bindParam(":father_workplace", $fatherWorkplace);
    $fbstmt->bindParam(":father_edu_att", $fatherEduAtt);
    $fbstmt->bindParam(":father_contact_no", $fatherContact);
    $fbstmt->bindParam(":mother_name", $motherName);
    $fbstmt->bindParam(":mother_age", $motherAge);
    $fbstmt->bindParam(":mother_status", $motherStatus);
    $fbstmt->bindParam(":mother_occupation", $motherOccupation);
    $fbstmt->bindParam(":mother_workplace", $motherWorkplace);
    $fbstmt->bindParam(":mother_edu_att", $motherEduAtt);
    $fbstmt->bindParam(":mother_contact_no", $motherContact);
    $fbstmt->bindParam(":monthly_income", $monthlyIncome);
    $fbstmt->bindParam(":parent_status", $parentsStatus);
    $fbstmt->bindParam(":living_with", $livingWith);
    $fbstmt->bindParam(":father_attitude_values", $fatherAttitudeValues);
    $fbstmt->bindParam(":mother_attitude_values", $motherAttitudeValues);
    $fbstmt->bindParam(":family_members", $familyMembers);
    $fbstmt->bindParam(":studying_members", $studyingMembers);
    $fbstmt->bindParam(":birth_order", $birthOrder);
    $fbstmt->bindParam(":guardian_name", $guardianName);
    $fbstmt->bindParam(":guardian_contact_no", $guardianContactNo);
    $fbstmt->bindParam(":relationship", $relationship);
    $fbstmt->bindParam(":address", $address);
    $fbstmt->execute();

    // SCHOLASTIC RECORD
    $srquery = "INSERT INTO scholastic_record(grade_six, school_address, current_school_address, current_year_section, school_last_att, school_last_address, prev_honor_award, best_subjects, least_subjects)
                VALUES (:grade_six, :school_address, :current_school_address, :current_year_section, :school_last_att, :school_last_address, :prev_honor_award, :best_subjects, :least_subjects)";
    $srstmt = $conn->prepare($srquery);
    $srstmt->bindParam(":grade_six", $grade_six);
    $srstmt->bindParam(":school_address", $school_address);
    $srstmt->bindParam(":current_school_address", $current_school_address);
    $srstmt->bindParam(":current_year_section", $current_year_section);
    $srstmt->bindParam(":school_last_att", $school_last_att);
    $srstmt->bindParam(":school_last_address", $school_last_address);
    $srstmt->bindParam(":prev_honor_award", $prev_honor_award);
    $srstmt->bindParam(":best_subjects", $best_subjects);
    $srstmt->bindParam(":least_subjects", $least_subjects);
    $srstmt->execute();

    // HEALTH CONDITION
    $hcquery = "INSERT INTO health_condition(illnesses, allergies, concerns, accidental)
                VALUES (:illnesses, :allergies, :concerns, :accidental)";
    $hcstmt = $conn->prepare($hcquery);
    $hcstmt->bindParam(":illnesses", $illnesses);
    $hcstmt->bindParam(":allergies", $allergies);
    $hcstmt->bindParam(":concerns", $concerns);
    $hcstmt->bindParam(":accidental", $accidental);
    $hcstmt->execute();

    // PERSONALITY DATA
    $persquery = "INSERT INTO personality_data(personality, things_like, things_hate, free_time, talent_skills)
                  VALUES (:personality, :things_like, :things_hate, :free_time, :talent_skills)";
    $persstmt = $conn->prepare($persquery);
    $persstmt->bindParam(":personality", $personality);
    $persstmt->bindParam(":things_like", $things_like);
    $persstmt->bindParam(":things_hate", $things_hate);
    $persstmt->bindParam(":free_time", $free_time);
    $persstmt->bindParam(":talent_skills", $talent_skills);
    $persstmt->execute();

    // SOCIAL RELATIONSHIPS DATA
    $scdquery = "INSERT INTO social_relationships_data(home_terms, school_terms)
                 VALUES (:home_terms, :school_terms)";
    $scdstmt = $conn->prepare($scdquery);
    $scdstmt->bindParam(":home_terms", $home_terms);
    $scdstmt->bindParam(":school_terms", $school_terms);
    $scdstmt->execute();

    // AREAS OF CONCERN
    $acquery = "INSERT INTO areas_concerns(areas_concerns)
                VALUES (:areas_concerns)";
    $acstmt = $conn->prepare($acquery);
    $acstmt->bindParam(":areas_concerns", $areasConcerns);
    $acstmt->execute();

    // NARRATIVES
    $nquery = "INSERT INTO narratives(plans, future)
               VALUES (:plans, :future)";
    $nstmt = $conn->prepare($nquery);
    $nstmt->bindParam(":plans", $plans);
    $nstmt->bindParam(":future", $future);
    $nstmt->execute();


    $personal_id = $conn->lastInsertId(); // after personal_data insert
    $family_background_id = $conn->lastInsertId(); // after family_background insert
    $scholastic_id = $conn->lastInsertId(); // after scholastic_record insert
    $health_condition_id = $conn->lastInsertId(); // after health_condition insert
    $personality_id = $conn->lastInsertId(); // after personality_data insert
    $social_relationships_id = $conn->lastInsertId(); // after social_relationships_data insert
    $areas_concerns_id = $conn->lastInsertId(); // after areas_concerns insert
    $narratives_id = $conn->lastInsertId(); // after narratives insert

    // STUDENT INVENTORY
    $siquery = "INSERT INTO student_inventory(personal_id, family_background_id, scholastic_id, health_condition_id, personality_id, social_relationships_id, areas_concerns_id, narratives_id) 
    VALUES (:personal_id, :family_background_id, :scholastic_id, :health_condition_id, :personality_id, :social_relationships_id, :areas_concerns_id, :narratives_id)";

    $sistmt = $conn->prepare($siquery);
    $sistmt->bindParam(":personal_id", $personal_id);
    $sistmt->bindParam(":family_background_id", $family_background_id);
    $sistmt->bindParam(":scholastic_id", $scholastic_id);
    $sistmt->bindParam(":health_condition_id", $health_condition_id);
    $sistmt->bindParam(":personality_id", $personality_id);
    $sistmt->bindParam(":social_relationships_id", $social_relationships_id);
    $sistmt->bindParam(":areas_concerns_id", $areas_concerns_id);
    $sistmt->bindParam(":narratives_id", $narratives_id);
    $sistmt->execute();

    http_response_code(201);
    echo json_encode(["message" => "Student registered successfully with all data."]);
} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error."]);
}
