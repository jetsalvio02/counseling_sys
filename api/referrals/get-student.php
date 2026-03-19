<?php
// api/referrals/get-all-students.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../../config/db.php';

try {
    // Query to get unique students from referrals with their latest referral data
    $query = "SELECT 
                r.student_id,
                s.name,
                r.grade,
                r.level,
                r.reasons,
                r.date_submitted,
                CONCAT(r.grade, ' ', r.level) as grade_level
              FROM referrals r
              INNER JOIN (
                  SELECT student_id, MAX(id) as latest_id
                  FROM referrals
                  GROUP BY student_id
              ) latest ON r.id = latest.latest_id
              LEFT JOIN students s ON r.student_id = s.id
              ORDER BY s.name ASC";

    $stmt = $conn->prepare($query);
    $stmt->execute();

    $students = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $students[] = [
            'student_id' => $row['student_id'],
            'name' => $row['name'],
            'grade' => $row['grade'],
            'level' => $row['level'],
            'grade_level' => $row['grade_level'],
            'reasons' => $row['reasons'],
            'date_submitted' => $row['date_submitted']
        ];
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'students' => $students,
        'count' => count($students)
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>