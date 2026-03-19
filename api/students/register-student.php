<?php
require_once dirname(dirname(__DIR__)) . "/config/helper.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    // PERSONAL DATA
    // $fullName = validate(trim($data["full_name"]));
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
    $email           = validate(trim($data["email"]));
    $nationality     = validate(trim($data["nationality"]));


    // FAMILY BACKGROUND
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
    $grade_six = validate(trim($data["grade_six"]));
    $school_address  = validate(trim($data["school_address"]));
    $current_school_address = validate(trim($data["current_school_address"]));
    $current_year = validate(trim($data["current_year"]));
    $section = validate(trim($data["section"]));
    $school_last_att = validate(trim($data["school_last_att"]));
    $school_last_address = validate(trim($data["school_last_address"]));
    $prev_honor_award = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["prev_honor_award"] ?? [])));
    $best_subjects    = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["best_subjects"] ?? [])));
    $least_subjects   = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["least_subjects"] ?? [])));

    // HEALTH CONDITION
    $illnesses = json_encode((array)($data["illnesses"] ?? []));
    $allergies = json_encode(array_map(fn($i) => $i["value"] ?? $i, (array)($data["allergies"] ?? [])));
    $concerns = validate(trim($data["concerns"]));
    $accidental = validate(trim($data["accidental"]));

    // PERSONALITY DATA
    $personality = isset($data["personality"]) ? json_encode($data["personality"]) : json_encode([]);
    $things_like = validate(trim($data["things_like"]));
    $things_hate = validate(trim($data["things_hate"]));
    $free_time = validate(trim($data["free_time"]));
    $talent_skills = validate(trim($data["talent_skills"]));

    // SOCIAL RELATIONSHIPS DATA
    $home_terms = isset($data["home_terms"]) ? json_encode($data["home_terms"]) : json_encode([]);
    $school_terms = isset($data["school_terms"]) ? json_encode($data["school_terms"]) : json_encode([]);

    // AREAS OF CONCERN
    $areasConcerns = trim($data["areas_concerns"]);

    // NARRATIVES
    $plans = trim($data["plans"]);
    $future = trim($data["future"]);

    // PERSONAL DATA
    if (!$first_name || !$middle_name || !$last_name || !$age || !$sex || !$religion || !$nickname || !$contactNo || !$fbAccount || !$dob || !$birthPlace || !$presentAddress) {
        http_response_code(400);
        echo json_encode(["message" => "Fill out all required fields"]);
        exit;
    }

    // FAMILY BACKGROUND
    if (!$fatherName || !$fatherAge || !$fatherStatus || !$fatherOccupation || !$fatherWorkplace || !$fatherEduAtt || !$fatherContact) {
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
    if (!$grade_six || !$school_address || !$current_school_address || !$current_year || !$section || !$school_last_att || !$school_last_address) {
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
    if (empty($illnesses) || empty($allergies) || !$concerns || !$accidental) {
        http_response_code(400);
        echo json_encode(["message" => "Fill out all required fields"]);
        exit;
    }

    // PERSONALITY DATA
    if (empty($personality) || !$things_like || !$things_hate || !$free_time || !$talent_skills) {
        http_response_code(400);
        echo json_encode(["message" => "Fill out all required fields"]);
        exit;
    }

    // SOCIAL RELATIONSHIPS DATA
    if (empty($home_terms) || empty($school_terms)) {
        http_response_code(400);
        echo json_encode(["message" => "Fill out all required fields"]);
        exit;
    }

    // AREAS OF CONCERN
    if (!$areasConcerns) {
        http_response_code(400);
        echo json_encode(["message" => "Fill out all required fields"]);
        exit;
    }

    // NARRATIVES
    if (!$plans || !$future) {
        http_response_code(400);
        echo json_encode(["message" => "Fill out all required fields"]);
        exit;
    }


    try {
        // PERSONAL DATA
        $pquery = "INSERT INTO personal_data (first_name, middle_name, last_name, age, sex, religion, nickname, contact_no, fb_account, dob, birth_place, present_address, email_address, nationality)
        VALUES (:first_name, :middle_name, :last_name, :age, :sex, :religion, :nickname, :contact_no, :fb_account, :dob, :birth_place, :present_address, :email, :nationality)";
        $pstmt = $conn->prepare($pquery);
        $pstmt->bindParam(":first_name", $first_name);
        $pstmt->bindParam(":middle_name", $middle_name);
        $pstmt->bindParam(":last_name", $last_name);
        $pstmt->bindParam(":age", $age);
        $pstmt->bindParam(":sex", $sex);
        $pstmt->bindParam(":religion", $religion);
        $pstmt->bindParam(":nickname", $nickname);
        $pstmt->bindParam(":contact_no", $contactNo);
        $pstmt->bindParam(":fb_account", $fbAccount);
        $pstmt->bindParam(":dob", $dob);
        $pstmt->bindParam(":birth_place", $birthPlace);
        $pstmt->bindParam(":present_address", $presentAddress);
        $pstmt->bindParam(":email", $email);
        $pstmt->bindParam(":nationality", $nationality);

        // FAMILY BACKGROUND
        $fbquery = "INSERT INTO family_background(father_name, father_age, father_status, father_occupation, father_workplace, father_edu_att, 
        father_contact_no, mother_name, mother_age, mother_status, mother_occupation, mother_workplace, mother_edu_att, mother_contact_no,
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

        // SCHOLASTIC RECORD
        $srquery = "INSERT INTO scholastic_record(grade_six, school_address, current_school_address, current_year, section, school_last_att, school_last_address, prev_honor_award, best_subjects, least_subjects)
        VALUES (:grade_six, :school_address, :current_school_address, :current_year, :section, :school_last_att, :school_last_address, :prev_honor_award, :best_subjects, :least_subjects)";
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

        // HEALTH CONDITION
        $hcquery = "INSERT INTO health_condition(illnesses, allergies, concerns, accidental)
        VALUES (:illnesses, :allergies, :concerns, :accidental)";
        $hcstmt = $conn->prepare($hcquery);
        $hcstmt->bindParam(":illnesses", $illnesses);
        $hcstmt->bindParam(":allergies", $allergies);
        $hcstmt->bindParam(":concerns", $concerns);
        $hcstmt->bindParam(":accidental", $accidental);

        // PERSONALITY DATA
        $persquery = "INSERT INTO personality_data(personality, things_like, things_hate, free_time, talent_skills)
        VALUES (:personality, :things_like, :things_hate, :free_time, :talent_skills)";
        $persstmt = $conn->prepare($persquery);
        $persstmt->bindParam(":personality", $personality);
        $persstmt->bindParam(":things_like", $things_like);
        $persstmt->bindParam(":things_hate", $things_hate);
        $persstmt->bindParam(":free_time", $free_time);
        $persstmt->bindParam(":talent_skills", $talent_skills);

        // SOCIAL RELATIONSHIPS DATA
        $scdquery = "INSERT INTO social_relationships_data(home_terms, school_terms)
        VALUES (:home_terms, :school_terms)";
        $scdstmt = $conn->prepare($scdquery);
        $scdstmt->bindParam(":home_terms", $home_terms);
        $scdstmt->bindParam(":school_terms", $school_terms);

        // AREAS OF CONCERN
        $acquery = "INSERT INTO areas_concerns(areas_concerns) VALUES (:areas_concerns)";
        $acstmt = $conn->prepare($acquery);
        $acstmt->bindParam(":areas_concerns", $areasConcerns);

        // NARRATIVES
        $nquery = "INSERT INTO narratives(plans, future) VALUES (:plans, :future)";
        $nstmt = $conn->prepare($nquery);
        $nstmt->bindParam(":plans", $plans);
        $nstmt->bindParam(":future", $future);

        // STUDENT INVENTORY
        $pstmt->execute();
        $personal_id = $conn->lastInsertId();

        $fbstmt->execute();
        $family_background_id = $conn->lastInsertId();

        $srstmt->execute();
        $scholastic_id = $conn->lastInsertId();

        $hcstmt->execute();
        $health_condition_id = $conn->lastInsertId();

        $persstmt->execute();
        $personality_id = $conn->lastInsertId();

        $scdstmt->execute();
        $social_relationships_id = $conn->lastInsertId();

        $acstmt->execute();
        $areas_concerns_id = $conn->lastInsertId();

        $nstmt->execute();
        $narratives_id = $conn->lastInsertId();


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
        echo json_encode(["message" => "New student registered successfully"]);
    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(["message" => "Internal Server Error."]);
    }
}
