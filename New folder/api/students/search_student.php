<?php
require_once dirname(__DIR__, 2) . "/config/db.php";
header("Content-Type: application/json");

$query = $_GET['query'] ?? '';

$sql = "
SELECT 
  si.id AS inventory_id,
  pd.full_name,
  pd.sex,
  sr.current_year_section AS grade_level
FROM student_inventory si
LEFT JOIN personal_data pd ON si.personal_id = pd.id
LEFT JOIN scholastic_record sr ON si.scholastic_id = sr.id
WHERE pd.full_name LIKE ?
LIMIT 10
";

$stmt = $conn->prepare($sql);
$search = "%$query%";
$stmt->execute([$search]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($students);
