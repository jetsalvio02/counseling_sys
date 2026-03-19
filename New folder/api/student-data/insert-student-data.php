<?php
// File: /api/student-data/insert-student-data.php

header('Content-Type: application/json');
require_once dirname(dirname(__DIR__)) . "/config/db.php";

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get and validate input data
    $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $nationality = isset($_POST['nationality']) ? trim($_POST['nationality']) : '';

    // Validation
    if ($student_id <= 0) {
        throw new Exception('Invalid student ID');
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Please provide a valid email address');
    }

    if (empty($nationality)) {
        throw new Exception('Please provide nationality');
    }

    // Check if student data already exists
    $checkStmt = $conn->prepare("SELECT id FROM student_data WHERE student_id = ?");
    $checkStmt->execute([$student_id]);
    
    if ($checkStmt->fetch()) {
        // Update existing record
        $stmt = $conn->prepare("UPDATE student_data SET email = ?, nationality = ? WHERE student_id = ?");
        $stmt->execute([$email, $nationality, $student_id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Student data updated successfully'
        ]);
    } else {
        // Insert new record
        $stmt = $conn->prepare("INSERT INTO student_data (student_id, email, nationality, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$student_id, $email, $nationality]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Student data added successfully',
            'id' => $conn->lastInsertId()
        ]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>