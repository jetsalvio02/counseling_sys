<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Invalid request method"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$student_id = $_GET['id'] ?? null;

if (!$student_id) {
    http_response_code(400);
    echo json_encode(["message" => "Missing student ID"]);
    exit;
}

// 🔹 Fetch student-related IDs
$stmt = $conn->prepare("
    SELECT 
        personal_id, family_background_id, scholastic_id,
        health_condition_id, personality_id, social_relationships_id,
        areas_concerns_id, narratives_id
    FROM student_inventory
    WHERE id = :id
");
$stmt->execute([":id" => $student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    http_response_code(404);
    echo json_encode(["message" => "Student not found"]);
    exit;
}

try {
    // Example update — adjust your table/columns accordingly
    // $stmt = $conn->prepare("UPDATE personal 
    //     SET full_name = ?, age = ?, sex = ?, religion = ?, nickname = ?, contact_no = ?, fb_account = ?, dob = ?, birth_place = ?, present_address = ? 
    //     WHERE id = (SELECT personal_id FROM student_inventory WHERE id = ?)");
    // $stmt->execute([
    //     $data['full_name'],
    //     $data['age'],
    //     $data['sex'],
    //     $data['religion'],
    //     $data['nickname'],
    //     $data['contact_no'],
    //     $data['fb_account'],
    //     $data['dob'],
    //     $data['birth_place'],
    //     $data['present_address'],
    //     $student_id
    // ]);

    // // Update family background example
    // $stmt = $conn->prepare("UPDATE family_background 
    //     SET father_name = ?, father_age = ?, father_status = ?, father_occupation = ?, father_workplace = ?, father_edu_att = ?, father_contact_no = ?,
    //         mother_name = ?, mother_age = ?, mother_status = ?, mother_occupation = ?, mother_workplace = ?, mother_edu_att = ?, mother_contact_no = ?,
    //         monthly_income = ?, living_with = ?, parent_status = ?
    //     WHERE id = (SELECT family_background_id FROM student_inventory WHERE id = ?)");
    // $stmt->execute([
    //     $data['father_name'],
    //     $data['father_age'],
    //     $data['father_status'],
    //     $data['father_occupation'],
    //     $data['father_workplace'],
    //     $data['father_edu_att'],
    //     $data['father_contact_no'],
    //     $data['mother_name'],
    //     $data['mother_age'],
    //     $data['mother_status'],
    //     $data['mother_occupation'],
    //     $data['mother_workplace'],
    //     $data['mother_edu_att'],
    //     $data['mother_contact_no'],
    //     $data['monthly_income'],
    //     json_encode($data['living_with']),
    //     json_encode($data['parent_status']),
    //     $student_id
    // ]);

    // echo json_encode(["message" => "Student record updated successfully"]);

    // --- PERSONAL DATA ---
    $query = "UPDATE personal_data 
      SET full_name = :full_name, age = :age, sex = :sex, religion = :religion,
          nickname = :nickname, contact_no = :contact_no, fb_account = :fb_account,
          dob = :dob, birth_place = :birth_place, present_address = :present_address
      WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ":full_name" => $data["full_name"],
        ":age" => $data["age"],
        ":sex" => $data["sex"],
        ":religion" => $data["religion"],
        ":nickname" => $data["nickname"],
        ":contact_no" => $data["contact_no"],
        ":fb_account" => $data["fb_account"],
        ":dob" => $data["dob"],
        ":birth_place" => $data["birth_place"],
        ":present_address" => $data["present_address"],
        ":id" => $student["personal_id"]
    ]);

    // --- FAMILY BACKGROUND ---
    $query = "UPDATE family_background SET 
        father_name=:father_name, father_age=:father_age, father_status=:father_status, 
        father_occupation=:father_occupation, father_workplace=:father_workplace, 
        father_edu_att=:father_edu_att, father_contact_no=:father_contact_no,
        mother_name=:mother_name, mother_age=:mother_age, mother_status=:mother_status, 
        mother_occupation=:mother_occupation, mother_workplace=:mother_workplace, 
        mother_edu_att=:mother_edu_att, mother_contact_no=:mother_contact_no,
        monthly_income=:monthly_income, parent_status=:parent_status, living_with=:living_with,
        father_attitude_values=:father_attitude_values, mother_attitude_values=:mother_attitude_values,
        family_members=:family_members, studying_members=:studying_members, birth_order=:birth_order,
        guardian_name=:guardian_name, guardian_contact_no=:guardian_contact_no, 
        relationship=:relationship, address=:address
      WHERE id=:id";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ":father_name" => $data["father_name"],
        ":father_age" => $data["father_age"],
        ":father_status" => $data["father_status"],
        ":father_occupation" => $data["father_occupation"],
        ":father_workplace" => $data["father_workplace"],
        ":father_edu_att" => $data["father_edu_att"],
        ":father_contact_no" => $data["father_contact_no"],
        ":mother_name" => $data["mother_name"],
        ":mother_age" => $data["mother_age"],
        ":mother_status" => $data["mother_status"],
        ":mother_occupation" => $data["mother_occupation"],
        ":mother_workplace" => $data["mother_workplace"],
        ":mother_edu_att" => $data["mother_edu_att"],
        ":mother_contact_no" => $data["mother_contact_no"],
        ":monthly_income" => $data["monthly_income"],
        ":parent_status" => json_encode($data["parent_status"] ?? []),
        ":living_with" => $data["living_with"],
        ":father_attitude_values" => $data["father_attitude_values"],
        ":mother_attitude_values" => $data["mother_attitude_values"],
        ":family_members" => $data["family_members"],
        ":studying_members" => $data["family_members_studying"],
        ":birth_order" => $data["birth_order"],
        ":guardian_name" => $data["guardian_name"],
        ":guardian_contact_no" => $data["guardian_contact_no"],
        ":relationship" => $data["relationship"],
        ":address" => $data["address"],
        ":id" => $student["family_background_id"]
    ]);

    // --- SCHOLASTIC RECORD ---
    $query = "UPDATE scholastic_record SET 
        grade_six=:grade_six, school_address=:school_address, current_school_address=:current_school_address,
        current_year_section=:current_year_section, school_last_att=:school_last_att, 
        school_last_address=:school_last_address, prev_honor_award=:prev_honor_award,
        best_subjects=:best_subjects, least_subjects=:least_subjects
      WHERE id=:id";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ":grade_six" => $data["grade_six"],
        ":school_address" => $data["school_address"],
        ":current_school_address" => $data["current_school_address"],
        ":current_year_section" => $data["current_year_section"],
        ":school_last_att" => $data["school_last_att"],
        ":school_last_address" => $data["school_last_address"],
        ":prev_honor_award" => json_encode($data["prev_honor_award"] ?? []),
        ":best_subjects" => json_encode($data["best_subjects"] ?? []),
        ":least_subjects" => json_encode($data["least_subjects"] ?? []),
        ":id" => $student["scholastic_id"]
    ]);

    // --- HEALTH CONDITION ---
    $query = "UPDATE health_condition SET illnesses=:illnesses, allergies=:allergies, concerns=:concerns, accidental=:accidental WHERE id=:id";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ":illnesses" => json_encode($data["illnesses"] ?? []),
        ":allergies" => json_encode($data["allergies"] ?? []),
        ":concerns" => json_encode($data["concerns"] ?? []),
        ":accidental" => json_encode($data["accidental"] ?? []),
        ":id" => $student["health_condition_id"]
    ]);

    // --- PERSONALITY DATA ---
    $query = "UPDATE personality_data SET 
        personality=:personality, things_like=:things_like, things_hate=:things_hate, 
        free_time=:free_time, talent_skills=:talent_skills
      WHERE id=:id";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ":personality" => json_encode($data["personality"] ?? []),
        ":things_like" => json_encode($data["things_like"] ?? []),
        ":things_hate" => json_encode($data["things_hate"] ?? []),
        ":free_time" => json_encode($data["free_time"] ?? []),
        ":talent_skills" => json_encode($data["talent_skills"] ?? []),
        ":id" => $student["personality_id"]
    ]);

    // --- SOCIAL RELATIONSHIPS ---
    $query = "UPDATE social_relationships_data SET home_terms=:home_terms, school_terms=:school_terms WHERE id=:id";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ":home_terms" => json_encode($data["home_terms"] ?? []),
        ":school_terms" => json_encode($data["school_terms"] ?? []),
        ":id" => $student["social_relationships_id"]
    ]);

    // --- AREAS OF CONCERN ---
    $query = "UPDATE areas_concerns SET areas_concerns=:areas_concerns WHERE id=:id";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ":areas_concerns" => $data["areas_concerns"],
        ":id" => $student["areas_concerns_id"]
    ]);

    // --- NARRATIVES ---
    $query = "UPDATE narratives SET plans=:plans, future=:future WHERE id=:id";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        ":plans" => $data["plans"],
        ":future" => $data["future"],
        ":id" => $student["narratives_id"]
    ]);

    echo json_encode(["message" => "Student updated successfully"]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Database error: " . $e->getMessage()]);
}
