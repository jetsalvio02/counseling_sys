<?php

require_once dirname(dirname(__DIR__)) . "/config/db.php";

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}


if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $id = $_GET["id"] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(["message" => "ID parameter is required"]);
        exit;
    }

    try {
        $query = "SELECT student_inventory.id, student_inventory.personal_id, 
        personal_data.id AS PERSONAL_DATA_ID, 
        --personal_data.full_name AS STUDENT_NAME, 
        personal_data.first_name , 
        personal_data.middle_name , 
        personal_data.last_name , 
        personal_data.age,
        personal_data.sex, 
        personal_data.religion, 
        personal_data.nickname, 
        personal_data.contact_no, 
        personal_data.fb_account,
        personal_data.dob, 
        personal_data.birth_place, 
        personal_data.present_address, 
        personal_data.email_address, 
        personal_data.nationality, 
        student_inventory.family_background_id, 
        family_background.id AS FAMILY_BACKGROUND_ID, 
        family_background.father_name, 
        family_background.father_age,
        family_background.father_status,
        family_background.father_occupation,
        family_background.father_workplace,
        family_background.father_edu_att, 
        family_background.father_contact_no,
        family_background.mother_name,
        family_background.mother_age, 
        family_background.mother_status, 
        family_background.mother_occupation, 
        family_background.mother_workplace, 
        family_background.mother_edu_att, 
        family_background.mother_contact_no, 
        family_background.monthly_income, 
        family_background.parent_status, 
        family_background.living_with, 
        family_background.father_attitude_values, 
        family_background.mother_attitude_values, 
        family_background.family_members, 
        family_background.studying_members, 
        family_background.birth_order, 
        family_background.guardian_name, 
        family_background.guardian_contact_no, 
        family_background.relationship, 
        family_background.address, 
        student_inventory.scholastic_id, 
        scholastic_record.id AS SCHOLASTIC_RECORD_ID,
        scholastic_record.grade_six, 
        scholastic_record.school_address, 
        scholastic_record.current_school_address, 
        scholastic_record.current_year, 
        scholastic_record.section,
        scholastic_record.school_last_att, 
        scholastic_record.school_last_address, 
        scholastic_record.prev_honor_award, 
        scholastic_record.best_subjects, 
        scholastic_record.least_subjects, 
        student_inventory.health_condition_id,
        health_condition.id AS HEALTH_CONDITION_ID,
        health_condition.illnesses, 
        health_condition.allergies, 
        health_condition.concerns, 
        health_condition.accidental, 
        student_inventory.personality_id,
        personality_data.id AS PERSONALITY_DATA_ID, 
        personality_data.personality, 
        personality_data.things_like, 
        personality_data.things_hate, 
        personality_data.free_time, 
        personality_data.talent_skills, 
        student_inventory.social_relationships_id, 
        social_relationships_data.id AS SOCIAL_RELATIONSHIPS_DATA_ID,
        social_relationships_data.home_terms, 
        social_relationships_data.school_terms, 
        student_inventory.areas_concerns_id,
        areas_concerns.id AS AREAS_OF_CONCERN_ID, 
        areas_concerns.areas_concerns,
        student_inventory.narratives_id,
        narratives.id AS NARRATIVES_ID, 
        narratives.plans,
        narratives.future
        FROM student_inventory
        LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
        LEFT JOIN family_background ON student_inventory.family_background_id = family_background.id
        LEFT JOIN scholastic_record ON student_inventory.scholastic_id = scholastic_record.id
        LEFT JOIN health_condition ON student_inventory.health_condition_id = health_condition.id
        LEFT JOIN personality_data ON student_inventory.personality_id = personality_data.id
        LEFT JOIN social_relationships_data ON student_inventory.social_relationships_id = social_relationships_data.id
        LEFT JOIN areas_concerns ON student_inventory.areas_concerns_id = areas_concerns.id
        LEFT JOIN narratives ON student_inventory.narratives_id = narratives.id
        WHERE student_inventory.id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $result["parent_status"] = json_decode($result["parent_status"] ?? "null", true) ?? $result["parent_status"];
        $result["prev_honor_award"] = json_decode($result["prev_honor_award"] ?? "null", true) ?? $result["prev_honor_award"];
        $result["best_subjects"] = json_decode($result["best_subjects"] ?? "null", true) ?? $result["best_subjects"];
        $result["least_subjects"] = json_decode($result["least_subjects"] ?? "null", true) ?? $result["least_subjects"];
        $result["illnesses"] = json_decode($result["illnesses"] ?? "null", true) ?? $result["illnesses"];
        $result["allergies"] = json_decode($result["allergies"] ?? "null", true) ?? $result["allergies"];
        $result["personality"] = json_decode($result["personality"] ?? "null", true) ?? $result["personality"];
        $result["home_terms"] = json_decode($result["home_terms"] ?? "null", true) ?? $result["home_terms"];
        $result["school_terms"] = json_decode($result["school_terms"] ?? "null", true) ?? $result["school_terms"];

        http_response_code(200);
        echo json_encode($result);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
        exit;
    }
}
