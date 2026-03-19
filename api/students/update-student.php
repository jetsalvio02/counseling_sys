<?php
require_once dirname(dirname(__DIR__)) . "/config/helper.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}



$data = json_decode(file_get_contents("php://input"), true);

// PERSONAL DATA
$personal_data_id = validate($data["personal_data_id"]);
$first_name = validate(trim($data["first_name"]));
$middle_name = validate(trim($data["middle_name"]));
$last_name = validate(trim($data["last_name"]));
$age = validate($data["age"]);
$sex = validate(trim($data["sex"]));
$religion = validate(trim($data["religion"]));
$nickname = validate(trim($data["nickname"]));
$contactNo = validate(trim($data["contact_no"]));
$fbAccount = validate(trim($data["fb_account"]));
$dob = validate($data["dob"]);
$birthPlace = validate(trim($data["birth_place"]));
$presentAddress = validate(trim($data["present_address"]));
$email = validate(trim($data["email"]));
$nationality = validate(trim($data["nationality"]));

// FAMILY BACKGROUND
$family_background_id = validate($data["family_background_id"]);
$fatherName = validate(trim($data["father_name"]));
$fatherAge = validate($data["father_age"]);
$fatherStatus = validate(trim($data["father_status"]));
$fatherOccupation = validate(trim($data["father_occupation"]));
$fatherWorkplace = validate(trim($data["father_workplace"]));
$fatherEduAtt = validate(trim($data["father_edu_att"]));
$fatherContact = validate(trim($data["father_contact_no"]));
$motherName = validate(trim($data["mother_name"]));
$motherAge = validate($data["mother_age"]);
$motherStatus = validate(trim($data["mother_status"]));
$motherOccupation = validate(trim($data["mother_occupation"]));
$motherWorkplace = validate(trim($data["mother_workplace"]));
$motherEduAtt = validate(trim($data["mother_edu_att"]));
$motherContact = validate(trim($data["mother_contact_no"]));
$monthlyIncome = validate(trim($data["monthly_income"]));
$parentsStatus = isset($data["parent_status"]) ? json_encode($data["parent_status"]) : json_encode([]);
$livingWith = validate(trim($data["living_with"]));
$fatherAttitudeValues = validate(trim($data["father_attitude_values"]));
$motherAttitudeValues = validate(trim($data["mother_attitude_values"]));
$familyMembers = validate($data["family_members"]);
$studyingMembers = validate($data["studying_members"]);
$birthOrder = validate(trim($data["birth_order"]));
$guardianName = validate(trim($data["guardian_name"]));
$guardianContactNo = validate(trim($data["guardian_contact_no"]));
$relationship = validate(trim($data["relationship"]));
$address = validate(trim($data["address"]));

// SCHOLASTIC RECORD
$scholastic_record_id = validate($data["scholastic_record_id"]);
$grade_six = validate(trim($data["grade_six"]));
$school_address  = validate(trim($data["school_address"]));
$current_school_address = validate(trim($data["current_school_address"]));
$current_year = validate(trim($data["current_year"]));
$section = validate(trim($data["section"]));
$school_last_att = validate(trim($data["school_last_att"]));
$school_last_address = validate(trim($data["school_last_address"]));
$prev_honor_award = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["prev_honor_award"] ?? [])));
$best_subjects = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["best_subjects"] ?? [])));
$least_subjects = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["least_subjects"] ?? [])));

// HEALTH CONDITION
$health_condition_id = validate($data["health_condition_id"]);
$illnesses = json_encode((array)($data["illnesses"] ?? []));
$allergies = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["allergies"] ?? [])));
$concerns = validate(trim($data["concerns"]));
$accidental = validate(trim($data["accidental"]));

// PERSONALITY DATA
$personality_data_id = validate($data["personality_data_id"]);
$personality = isset($data["personality"]) ? json_encode($data["personality"]) : json_encode([]);
$things_like = validate(trim($data["things_like"]));
$things_hate = validate(trim($data["things_hate"]));
$free_time = validate(trim($data["free_time"]));
$talent_skills = validate(trim($data["talent_skills"]));

// SOCIAL RELATIONSHIPS DATA
$social_relationships_data_id = validate($data["social_relationships_data_id"]);
$home_terms = isset($data["home_terms"]) ? json_encode($data["home_terms"]) : json_encode([]);
$school_terms = isset($data["school_terms"]) ? json_encode($data["school_terms"]) : json_encode([]);

// AREAS OF CONCERN
$areas_concerns_id = validate($data["areas_concerns_id"]);
$areasConcerns = trim($data["areas_concerns"]);

// NARRATIVES
$narratives_id = validate($data["narratives_id"]);
$plans = trim($data["plans"]);
$future = trim($data["future"]);


// PERSONAL DATA
if (!$personal_data_id || !$first_name || !$middle_name || !$last_name || !$age || !$sex || !$religion || !$nickname || !$contactNo || !$fbAccount || !$dob || !$birthPlace || !$presentAddress) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

// FAMILY BACKGROUND
if (!$family_background_id || !$fatherName || !$fatherAge || !$fatherStatus || !$fatherOccupation || !$fatherWorkplace || !$fatherEduAtt || !$fatherContact) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

if (!$motherName || !$motherAge || !$motherStatus || !$motherOccupation || !$motherWorkplace || !$motherEduAtt || !$motherContact) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

if (!$monthlyIncome || empty($parentsStatus) || !$livingWith || !$fatherAttitudeValues || !$motherAttitudeValues || !$familyMembers || !$studyingMembers || !$birthOrder || !$guardianName || !$guardianContactNo || !$relationship || !$address) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

// SCHOLASTIC RECORD
if (!$scholastic_record_id || !$grade_six || !$school_address || !$current_school_address || !$current_year || !$section || !$school_last_att || !$school_last_address) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

if (empty($prev_honor_award) || empty($best_subjects) || empty($least_subjects)) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

// HEALTH CONDITION
if (!$health_condition_id || empty($illnesses) || empty($allergies) || !$concerns || !$accidental) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

// PERSONALITY DATA
if (!$personality_data_id || empty($personality) || !$things_like || !$things_hate || !$free_time || !$talent_skills) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

// SOCIAL RELATIONSHIPS DATA
if (!$social_relationships_data_id || empty($home_terms) || empty($school_terms)) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

// AREAS OF CONCERN
if (!$areas_concerns_id || !$areasConcerns) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}

// NARRATIVES
if (!$narratives_id || !$plans || !$future) {
    http_response_code(400);
    echo json_encode(["message" => "Fill out all required fields"]);
    exit;
}


try {
    // PERSONAL DATA UPDATE QUERY
    $pdquery = "UPDATE personal_data SET first_name = :first_name, middle_name = :middle_name, last_name = :last_name, age = :age, sex = :sex, religion = :religion, 
    nickname = :nickname, contact_no = :contact_no, fb_account = :fb_account, dob = :dob, birth_place = :birth_place, 
    present_address = :present_address, email_address = :email, nationality = :nationality WHERE id = :id";
    $pdstmt = $conn->prepare($pdquery);
    $pdstmt->bindParam(":first_name", $first_name);
    $pdstmt->bindParam(":middle_name", $middle_name);
    $pdstmt->bindParam(":last_name", $last_name);
    $pdstmt->bindParam(":age", $age);
    $pdstmt->bindParam(":sex", $sex);
    $pdstmt->bindParam(":religion", $religion);
    $pdstmt->bindParam(":nickname", $nickname);
    $pdstmt->bindParam(":contact_no", $contactNo);
    $pdstmt->bindParam(":fb_account", $fbAccount);
    $pdstmt->bindParam(":dob", $dob);
    $pdstmt->bindParam(":birth_place", $birthPlace);
    $pdstmt->bindParam(":present_address", $presentAddress);
    $pdstmt->bindParam(":email", $email);
    $pdstmt->bindParam(":nationality", $nationality);
    $pdstmt->bindParam(":id", $personal_data_id);
    $pdstmt->execute();

    // FAMILY BACKGROUND UPDATE QUERY
    $fbquery = "UPDATE family_background SET father_name = :father_name, father_age = :father_age, father_status = :father_status, 
    father_occupation = :father_occupation, father_workplace = :father_workplace, father_edu_att = :father_edu_att, 
    father_contact_no = :father_contact_no, mother_name = :mother_name, mother_age = :mother_age, mother_status = :mother_status, 
    mother_occupation = :mother_occupation, mother_workplace = :mother_workplace, mother_edu_att = :mother_edu_att, 
    mother_contact_no = :mother_contact_no, monthly_income = :monthly_income, parent_status = :parent_status, 
    living_with = :living_with, father_attitude_values = :father_attitude_values, mother_attitude_values = :mother_attitude_values,
    family_members = :family_members, studying_members = :studying_members, birth_order = :birth_order, guardian_name = :guardian_name, 
    guardian_contact_no = :guardian_contact_no, relationship = :relationship, address = :address WHERE id = :id";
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
    $fbstmt->bindParam(":id", $family_background_id);
    $fbstmt->execute();

    // SCHOLASTIC RECORD UPDATE QUERY
    $srquery = "UPDATE scholastic_record SET grade_six = :grade_six, school_address = :school_address, current_school_address = :current_school_address, 
    current_year = :current_year, section = :section, school_last_att = :school_last_att, school_last_address = :school_last_address, 
    prev_honor_award = :prev_honor_award, best_subjects = :best_subjects, least_subjects = :least_subjects WHERE id = :id";
    $srstmt = $conn->prepare($srquery);
    $srstmt->bindParam(":grade_six", $grade_six);
    $srstmt->bindParam(":school_address", $school_address);
    $srstmt->bindParam(":current_school_address", $current_school_address);
    $srstmt->bindParam(":current_year", $current_year);
    $srstmt->bindParam(":section", $section);
    $srstmt->bindParam(":school_last_att", $school_last_att);
    $srstmt->bindParam(":school_last_address", $school_last_address);
    $srstmt->bindParam(":prev_honor_award", $prev_honor_award);
    $srstmt->bindParam(":best_subjects", $best_subjects);
    $srstmt->bindParam(":least_subjects", $least_subjects);
    $srstmt->bindParam(":id", $scholastic_record_id);
    $srstmt->execute();

    // HEALTH CONDITION UPDATE QUERY
    $hcquery = "UPDATE health_condition SET illnesses = :illnesses, allergies = :allergies, concerns = :concerns, 
    accidental = :accidental WHERE id = :id";
    $hcstmt = $conn->prepare($hcquery);
    $hcstmt->bindParam(":illnesses", $illnesses);
    $hcstmt->bindParam(":allergies", $allergies);
    $hcstmt->bindParam(":concerns", $concerns);
    $hcstmt->bindParam(":accidental", $accidental);
    $hcstmt->bindParam(":id", $health_condition_id);
    $hcstmt->execute();

    // PERSONALITY DATA UPDATE QUERY
    $persquery = "UPDATE personality_data SET personality = :personality, things_like = :things_like, 
    things_hate = :things_hate, free_time = :free_time, talent_skills = :talent_skills 
    WHERE id = :id";
    $persstmt = $conn->prepare($persquery);
    $persstmt->bindParam(":personality", $personality);
    $persstmt->bindParam(":things_like", $things_like);
    $persstmt->bindParam(":things_hate", $things_hate);
    $persstmt->bindParam(":free_time", $free_time);
    $persstmt->bindParam(":talent_skills", $talent_skills);
    $persstmt->bindParam(":id", $personality_data_id);
    $persstmt->execute();

    // SOCIAL RELATIONSHIPS DATA UPDATE QUERY
    $scdquery = "UPDATE social_relationships_data SET home_terms = :home_terms, 
    school_terms = :school_terms WHERE id = :id";
    $scdstmt = $conn->prepare($scdquery);
    $scdstmt->bindParam(":home_terms", $home_terms);
    $scdstmt->bindParam(":school_terms", $school_terms);
    $scdstmt->bindParam(":id", $social_relationships_data_id);
    $scdstmt->execute();

    // AREAS OF CONCERN UPDATE QUERY
    $acquery = "UPDATE areas_concerns SET areas_concerns = :areas_concerns WHERE id = :id";
    $acstmt = $conn->prepare($acquery);
    $acstmt->bindParam(":areas_concerns", $areasConcerns);
    $acstmt->bindParam(":id", $areas_concerns_id);
    $acstmt->execute();

    // NARRATIVES UPDATE QUERY
    $nquery = "UPDATE narratives SET plans = :plans, future = :future WHERE id = :id";
    $nstmt = $conn->prepare($nquery);
    $nstmt->bindParam(":plans", $plans);
    $nstmt->bindParam(":future", $future);
    $nstmt->bindParam(":id", $narratives_id);
    $nstmt->execute();

    http_response_code(200);
    echo json_encode(["message" => "Data updated successfully"]);
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
