<?php
include 'session_summaries.php'; // Include session management functions

// Database connection

include 'config/db.php';
function handleReferralSubmission() {
    global $conn; // Use the global connection variable

    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validate and sanitize input data
        $studentName = filter_input(INPUT_POST, 'studentName', FILTER_SANITIZE_STRING);
        $gradeLevel = filter_input(INPUT_POST, 'gradeLevel', FILTER_SANITIZE_STRING);
        $dateReferral = filter_input(INPUT_POST, 'dateReferral', FILTER_SANITIZE_STRING);
        $reasonReferral = filter_input(INPUT_POST, 'reasonReferral', FILTER_SANITIZE_STRING);
        $actionsTaken = filter_input(INPUT_POST, 'actionsTaken', FILTER_SANITIZE_STRING);
        $studentAgreement = filter_input(INPUT_POST, 'studentAgreement', FILTER_SANITIZE_STRING);
        $parentName = filter_input(INPUT_POST, 'parentName', FILTER_SANITIZE_STRING);
        $parentContact = filter_input(INPUT_POST, 'parentContact', FILTER_SANITIZE_STRING);
        $referredBy = filter_input(INPUT_POST, 'referredBy', FILTER_SANITIZE_STRING);
        $designation = filter_input(INPUT_POST, 'designation', FILTER_SANITIZE_STRING);
        $contactNumber = filter_input(INPUT_POST, 'contactNumber', FILTER_SANITIZE_STRING);
        
        // Prepare the SQL statement with the correct column names
        $query = "INSERT INTO referrals (name_of_student, grade_level, date_of_referral, reasons, initial_actions, student_agreed, parent_name, parent_contact, referred_by, designation, contact_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        // Prepare the statement
        if ($stmt = mysqli_prepare($conn, $query)) {
            // Bind parameters
            mysqli_stmt_bind_param($stmt, "sssssssssss", $studentName, $gradeLevel, $dateReferral, $reasonReferral, $actionsTaken, $studentAgreement, $parentName, $parentContact, $referredBy, $designation, $contactNumber);
            
            // Execute the statement
            if (mysqli_stmt_execute($stmt)) {
                echo "Referral submitted successfully!";
            } else {
                echo "Error executing query: " . mysqli_error($conn);
            }
            
            // Close the statement
            mysqli_stmt_close($stmt);
        } else {
            echo "Error preparing statement: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid request method.";
    }
}

function handleSessionSubmission() {
    global $conn; // Use the global connection variable

    // Check if the form is submitted for adding a session
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'addSession') {
        // Validate and sanitize input data
        $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);
        
        // Call the addSession function
        addSession($title, $description, $date);
        echo "Session added successfully!";
    }

    // Check if the form is submitted for editing a session
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'editSession') {
        $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
        $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_STRING);
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
        $date = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);
        
        // Call the editSession function
        editSession($id, $title, $description, $date);
        echo "Session updated successfully!";
    }

    // Check if the form is submitted for deleting a session
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'deleteSession') {
        $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
        
        // Call the deleteSession function
        deleteSession($id);
        echo "Session deleted successfully!";
    }
}

if (basename($_SERVER['PHP_SELF']) == 'process_referral.php') {
    handleReferralSubmission();
    handleSessionSubmission();

}
?>
