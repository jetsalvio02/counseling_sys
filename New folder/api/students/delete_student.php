<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
header("Content-Type: application/json");

// ✅ Only allow DELETE requests
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["message" => "Invalid request method"]);
    exit;
}

$student_id = $_GET['id'] ?? null;

if (!$student_id) {
    http_response_code(400);
    echo json_encode(["message" => "Missing student ID"]);
    exit;
}

// 🔹 Fetch all related IDs for the student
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
    // Start transaction
    $conn->beginTransaction();

    // Delete from all related tables
    $tables = [
        "personal_data" => $student["personal_id"],
        "family_background" => $student["family_background_id"],
        "scholastic_record" => $student["scholastic_id"],
        "health_condition" => $student["health_condition_id"],
        "personality_data" => $student["personality_id"],
        "social_relationships_data" => $student["social_relationships_id"],
        "areas_concerns" => $student["areas_concerns_id"],
        "narratives" => $student["narratives_id"]
    ];

    foreach ($tables as $table => $id) {
        if ($id) {
            $stmt = $conn->prepare("DELETE FROM {$table} WHERE id = :id");
            $stmt->execute([":id" => $id]);
        }
    }

    // Finally delete from main student_inventory table
    $stmt = $conn->prepare("DELETE FROM student_inventory WHERE id = :id");
    $stmt->execute([":id" => $student_id]);

    // Commit all deletions
    $conn->commit();

    echo json_encode(["message" => "Student and related records deleted successfully"]);
} catch (PDOException $e) {
    $conn->rollBack();
    http_response_code(500);
    echo json_encode(["message" => "Database error: " . $e->getMessage()]);
}
