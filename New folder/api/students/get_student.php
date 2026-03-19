<?php
require_once dirname(__DIR__, 2) . "/config/db.php";
header("Content-Type: application/json");

$id = $_GET['id'] ?? 0;

$sql = "
SELECT 
  si.id AS inventory_id,
  pd.full_name,
  pd.sex,
  pd.contact_no AS student_contact,
  sr.current_year_section AS grade_level,
  fb.guardian_name,
  fb.guardian_contact_no,
  fb.relationship
FROM student_inventory si
LEFT JOIN personal_data pd ON si.personal_id = pd.id
LEFT JOIN scholastic_record sr ON si.scholastic_id = sr.id
LEFT JOIN family_background fb ON si.family_background_id = fb.id
WHERE si.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($student ?: []);
