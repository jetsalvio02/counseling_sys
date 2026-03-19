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

// Validate referral ID
if (!isset($_GET["id"]) || empty($_GET["id"])) {
    http_response_code(400);
    echo json_encode(["message" => "Referral ID is required"]);
    exit;
}

$referral_id = intval($_GET["id"]);

try {
    $query = "SELECT *, 
                referral.id,
                referral.grade,
                referral.level,
                CONCAT(referral.grade, '-', referral.level) AS GRADE_LEVEL,
                referral.reasons,
                referral.initial_actions,
                referral.student_agreement,
                referral.guardian_name,
                referral.guardian_contact_no,
                referral.designation,
                referral.contact_no,
                referral.date_submitted,
                referral.student_id,
                student_inventory.personal_id,
                personal_data.full_name AS STUDENT_NAME,
                referral.reffered_by,
                users.full_name AS reffered_by_name
              FROM referrals referral
              LEFT JOIN student_inventory ON referral.student_id = student_inventory.id
              LEFT JOIN scholastic_record ON referral.student_id = student_inventory.scholastic_id
              LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
              LEFT JOIN users ON referral.reffered_by = users.user_id
              WHERE referral.id = :id
              LIMIT 1";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $referral_id, PDO::PARAM_INT);
    $stmt->execute();

    $referral = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$referral) {
        http_response_code(404);
        echo json_encode(["message" => "Referral not found"]);
        exit;
    }

    http_response_code(200);
    echo json_encode($referral);
    exit;
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
    exit;
}
