<?php
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Personal Data

    $student_id = $_POST["student_id"] ?? null;

    $fullname = $_POST["fullname"];
    $age = $_POST["age"];
    $sex = $_POST["sex"];
    $religion = $_POST["religion"];
    $nickname = $_POST["nickname"];
    $studentContact = $_POST["studentContact"];
    $fbAccount = $_POST["fbAccount"];
    $dob = $_POST["dob"];
    $birthPlace = $_POST["birthPlace"];
    $presentAddress = $_POST["presentAddress"];
    $emailAddress = $_POST["emailAddress"];
    $nationality = $_POST["nationality"];

    // Family Background
    $fatherName = $_POST["fatherName"];
    $fatherAge = $_POST["fatherAge"];
    $fatherStatus = $_POST["fatherStatus"];
    $fatherOccupation = $_POST["fatherOccupation"];
    $fatherWorkplace = $_POST["fatherWorkplace"];
    $fatherEduAtt = $_POST["fatherEduAtt"];
    $fatherContact = $_POST["fatherContact"];
    $fatherPersonality = $_POST["fatherPersonality"];

    $motherName = $_POST["motherName"];
    $motherAge = $_POST["motherAge"];
    $motherStatus = $_POST["motherStatus"];
    $motherOccupation = $_POST["motherOccupation"];
    $motherWorkplace = $_POST["motherWorkplace"];
    $motherEduAtt = $_POST["motherEduAtt"];
    $motherContact = $_POST["motherContact"];
    $motherPersonality = $_POST["motherPersonality"];

    $monthlyIncome = $_POST["monthlyIncome"];
    $parentStatus = $_POST["parentStatus"];
    $livingWith = $_POST["livingWith"];
    $familyMembers = $_POST["familyMembers"];
    $familyMembersStudying = $_POST["familyMembersStudying"];
    $birthOrder = $_POST["birthOrder"];
    $guardiansName = $_POST["guardiansName"];
    $guardiansContact = $_POST["guardiansContact"];
    $relationship = $_POST["relationship"];
    $address = $_POST["address"];

    // Scholastic Record
    $grade_level = $_POST["grade_level"];
    $school_address = $_POST["school_address"];
    $current_school = $_POST["current_school"];
    $current_school_address = $_POST["current_school_address"];
    $current_year_section = $_POST["current_year_section"];
    $transfer_last_school = $_POST["transfer_last_school"];
    $transfer_school_address = $_POST["transfer_school_address"];
    $honors_awards = $_POST["honors_awards"];
    $best_subjects = $_POST["best_subjects"];
    $least_subjects = $_POST["least_subjects"];
    $academic_strand = $_POST["academic_strand"];
    $course_choice_1 = $_POST["course_choice_1"];
    $course_choice_2 = $_POST["course_choice_2"];
    $course_choice_3 = $_POST["course_choice_3"];

    // Health Condition
    $medicalConditions = $_POST["medicalConditions"]; // Check if this key exists
    $allergies = $_POST["allergies"];
    $special_needs = $_POST["special_needs"];
    $accident_history = $_POST["accident_history"];

    // Personality Data
    $personalityTraits = $_POST["personalityTraits"]; // Check if this key exists
    $things_you_like = $_POST["things_you_like"];
    $things_you_hate = $_POST["things_you_hate"];
    $free_time_activities = $_POST["free_time_activities"];

    // Social Relationships Data
    $familyRelations = $_POST["familyRelations"]; // Check if this key exists
    $schoolRelations = $_POST["schoolRelations"]; // Check if this key exists

    // Area of Concern
    $developmentAreas = $_POST["developmentAreas"]; // Check if this key exists
    $other_concern = $_POST["other_concern"];

    // Narrative
    $after_graduation_plans = $_POST["after_graduation_plans"];
    $yourself_in_10_years = $_POST["yourself_in_10_years"];

    // Prepare data for JSON encoding
    $personal_data = [
        "fullname" => $fullname,
        "age" => $age,
        "sex" => $sex,
        "religion" => $religion,
        "nickname" => $nickname,
        "studentContact" => $studentContact,
        "fbAccount" => $fbAccount,
        "dob" => $dob,
        "birthPlace" => $birthPlace,
        "presentAddress" => $presentAddress,
    ];

    $family_background = [
        "fatherName" => $fatherName,
        "fatherAge" => $fatherAge,
        "fatherStatus" => $fatherStatus,
        "fatherOccupation" => $fatherOccupation,
        "fatherWorkplace" => $fatherWorkplace,
        "fatherEduAtt" => $fatherEduAtt,
        "fatherContact" => $fatherContact,
        "fatherPersonality" => $fatherPersonality,
        "motherName" => $motherName,
        "motherAge" => $motherAge,
        "motherStatus" => $motherStatus,
        "motherOccupation" => $motherOccupation,
        "motherWorkplace" => $motherWorkplace,
        "motherEduAtt" => $motherEduAtt,
        "motherContact" => $motherContact,
        "motherPersonality" => $motherPersonality,
        "monthlyIncome" => $monthlyIncome,
        "parentStatus" => $parentStatus,
        "livingWith" => $livingWith,
        "familyMembers" => $familyMembers,
        "familyMembersStudying" => $familyMembersStudying,
        "birthOrder" => $birthOrder,
        "guardiansName" => $guardiansName,
        "guardiansContact" => $guardiansContact,
        "relationship" => $relationship,
        "address" => $address,
    ];

    $scholastic_record = [
        "grade_level" => $grade_level,
        "school_address" => $school_address,
        "current_school" => $current_school,
        "current_school_address" => $current_school_address,
        "current_year_section" => $current_year_section,
        "transfer_last_school" => $transfer_last_school,
        "transfer_school_address" => $transfer_school_address,
        "honors_awards" => $honors_awards,
        "best_subjects" => $best_subjects,
        "least_subjects" => $least_subjects,
        "academic_strand" => $academic_strand,
        "course_choice_1" => $course_choice_1,
        "course_choice_2" => $course_choice_2,
        "course_choice_3" => $course_choice_3,
    ];

    $health_condition = [
        "medicalConditions" => $medicalConditions,
        "allergies" => $allergies,
        "special_needs" => $special_needs,
        "accident_history" => $accident_history,
    ];

    $personality_data = [
        "personalityTraits" => $personalityTraits,
        "things_you_like" => $things_you_like,
        "things_you_hate" => $things_you_hate,
        "free_time_activities" => $free_time_activities,
    ];

    $social_relationship_data = [
        "familyRelations" => $familyRelations,
        "schoolRelations" => $schoolRelations,
    ];

    $areas_of_concern = [
        "developmentAreas" => $developmentAreas,
        "other_concern" => $other_concern,
    ];

    $naratives = [
        "after_graduation_plans" => $after_graduation_plans,
        "yourself_in_10_years" => $yourself_in_10_years,
    ];

    // JSON encode the data
    $personalDataJson = json_encode($personal_data);
    $familyBackgroundJson = json_encode($family_background);
    $scholasticRecordJson = json_encode($scholastic_record);
    $healthConditionJson = json_encode($health_condition);
    $personalityDataJson = json_encode($personality_data);
    $socialRelationshipDataJson = json_encode($social_relationship_data);
    $areasOfConcernJson = json_encode($areas_of_concern);
    $narativesJson = json_encode($naratives);

    if (isset($_POST["btn-update"])) {
        // update
        // Prepare the SQL query for update
        $query = "UPDATE student_inventory SET personal_data = ?, family_background = ?, scholastic_record = ?, 
    health_condition = ?, personality_data = ?, social_relationship_data = ?, areas_of_concern = ?, naratives = ? WHERE id = ?";

        $stmt = $conn->prepare($query);
        $stmt->bind_param(
            "ssssssssi",
            $personalDataJson,
            $familyBackgroundJson,
            $scholasticRecordJson,
            $healthConditionJson,
            $personalityDataJson,
            $socialRelationshipDataJson,
            $areasOfConcernJson,
            $narativesJson,
            $student_id
        );

        if ($stmt->execute()) {
            header("Location: " . BASE_URL . "student-inventory/");
            exit();
        } else {
            echo "Failed to update: " . $stmt->error; // Provide error details
        }

        $stmt->close();
    } else {
        // insert

        $query = "INSERT INTO student_inventory (personal_data, family_background, scholastic_record, 
    health_condition, personality_data, social_relationship_data, areas_of_concern, naratives) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        $stmt->bind_param(
            "ssssssss",
            $personalDataJson,
            $familyBackgroundJson,
            $scholasticRecordJson,
            $healthConditionJson,
            $personalityDataJson,
            $socialRelationshipDataJson,
            $areasOfConcernJson,
            $narativesJson
        );

        if ($stmt->execute()) {
            echo '<script>window.location.href = "' . BASE_URL . 'student-inventory/";</script>';
        } else {
            echo "Failed to submit";
        }

        $stmt->close();
    }

    // Prepare the SQL query

}
