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

$data = json_decode(file_get_contents("php://input"), true);

$referral_id = validate($data["referral_id"]);
$grade = validate($data["grade"]);
$level = validate($data["level"]);
$reasons = validate($data["reasons"]);
$initial_actions = validate($data["initial_actions"]);
$student_agreement = validate($data["student_agreement"]);
$guardian_name = validate($data["guardian_name"]);
$guardian_contact_no = validate($data["guardian_contact_no"]);
$designation = validate($data["designation"]);
$contact_no = validate($data["contact_no"]);
$student_id = validate($data["student_id"]);
$reffered_by = validate($data["reffered_by"]);

if (
    !$referral_id || !$grade || !$level || !$reasons || !$initial_actions || !$student_agreement ||
    !$guardian_name || !$guardian_contact_no || !$designation || !$contact_no || !$student_id || !$reffered_by
) {
    http_response_code(400);
    echo json_encode(["message" => "All fields are required"]);
    exit;
}

try {
    // ✅ Update query instead of insert
    $query = "UPDATE referrals SET 
        grade = :grade,
        level = :level,
        reasons = :reasons,
        initial_actions = :initial_actions,
        student_agreement = :student_agreement,
        guardian_name = :guardian_name,
        guardian_contact_no = :guardian_contact_no,
        designation = :designation,
        contact_no = :contact_no,
        student_id = :student_id,
        reffered_by = :reffered_by
    WHERE id = :referral_id";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(":grade", $grade);
    $stmt->bindParam(":level", $level);
    $stmt->bindParam(":reasons", $reasons);
    $stmt->bindParam(":initial_actions", $initial_actions);
    $stmt->bindParam(":student_agreement", $student_agreement);
    $stmt->bindParam(":guardian_name", $guardian_name);
    $stmt->bindParam(":guardian_contact_no", $guardian_contact_no);
    $stmt->bindParam(":designation", $designation);
    $stmt->bindParam(":contact_no", $contact_no);
    $stmt->bindParam(":student_id", $student_id);
    $stmt->bindParam(":reffered_by", $reffered_by);
    $stmt->bindParam(":referral_id", $referral_id, PDO::PARAM_INT);

    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        http_response_code(200);
        echo json_encode(["message" => "Referral updated successfully"]);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "No referral found or no changes made"]);
    }
    exit;

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
?>