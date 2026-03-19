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

$level = validate($data["level"]);
$reasons = validate($data["reasons"]);
$initial_actions = validate($data["initial_actions"]);
$student_agreement = validate($data["student_agreement"]);
$designation = validate($data["designation"]);
$contact_no = validate($data["contact_no"]);
$date_submitted = validate($data["date_submitted"]);
$student_id = validate($data["student_id"]);
$reffered_by = validate($data["reffered_by"]);
$guardian_name = validate($data["guardian_name"]);
$guardian_contact_no = validate($data["guardian_contact_no"]);

if (
    !$level || !$reasons || !$initial_actions || !$student_agreement || !$designation ||
    !$contact_no || !$date_submitted || !$student_id || !$reffered_by
) {
    http_response_code(400);
    echo json_encode(["message" => "Fields are required"]);
    exit;
}

try {
    $query = "INSERT INTO referrals(level, reasons, initial_actions, student_agreement, designation, 
    contact_no, date_submitted, student_id, reffered_by, guardian_name, guardian_contact_no) VALUES 
    (:level, :reasons, :initial_actions, :student_agreement, :designation, :contact_no, :date_submitted, 
    :student_id, :reffered_by, :guardian_name, :guardian_contact_no)";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(":level", $level);
    $stmt->bindParam(":reasons", $reasons);
    $stmt->bindParam(":initial_actions", $initial_actions);
    $stmt->bindParam(":student_agreement", $student_agreement);
    $stmt->bindParam(":designation", $designation);
    $stmt->bindParam(":contact_no", $contact_no);
    $stmt->bindParam(":date_submitted", $date_submitted);
    $stmt->bindParam(":student_id", $student_id);
    $stmt->bindParam(":reffered_by", $reffered_by);
    $stmt->bindParam(":guardian_name", $guardian_name);
    $stmt->bindParam(":guardian_contact_no", $guardian_contact_no);

    $stmt->execute();

    http_response_code(201);
    echo json_encode(["message" => "Referral created successfully"]);
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
