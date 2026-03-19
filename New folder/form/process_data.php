<?php
// Database connection
function dbConnect() {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'counselee_db';

    $conn = new mysqli($host, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

// Insert student data
function addStudent($data) {
    $conn = dbConnect();

    // Prepare and sanitize data
    $name = $conn->real_escape_string($data['name']);
    $gradeLevel = $conn->real_escape_string($data['gradeLevel']);
    $birthday = $conn->real_escape_string($data['birthday']);
    $age = (int) $data['age'];
    $birthOrder = $conn->real_escape_string($data['birthOrder']);
    $email = $conn->real_escape_string($data['email']);
    $nationality = $conn->real_escape_string($data['nationality']);
    $residence = $conn->real_escape_string($data['residence']);
    $fatherName = $conn->real_escape_string($data['fatherName']);
    $fatherAge = (int) $data['fatherAge'];
    $fatherOccupation = $conn->real_escape_string($data['fatherOccupation']);
    $fatherContact = $conn->real_escape_string($data['fatherContact']);
    $motherName = $conn->real_escape_string($data['motherName']);
    $motherAge = (int) $data['motherAge'];
    $motherOccupation = $conn->real_escape_string($data['motherOccupation']);
    $motherContact = $conn->real_escape_string($data['motherContact']);
    $familyIncome = $conn->real_escape_string($data['familyIncome']);
    $parentStatus = $conn->real_escape_string($data['parentStatus']);
    $dateTime = $conn->real_escape_string($data['dateTime']);

    // SQL query
    $sql = "INSERT INTO students (
                name, grade_level, birthday, age, birth_order, email, nationality, residence,
                father_name, father_age, father_occupation, father_contact,
                mother_name, mother_age, mother_occupation, mother_contact,
                family_income, parent_status, date_time
            ) VALUES (
                '$name', '$gradeLevel', '$birthday', '$age', '$birthOrder', '$email', '$nationality', '$residence',
                '$fatherName', '$fatherAge', '$fatherOccupation', '$fatherContact',
                '$motherName', '$motherAge', '$motherOccupation', '$motherContact',
                '$familyIncome', '$parentStatus', '$dateTime'
            )";

    if ($conn->query($sql) === TRUE) {
        echo "Student data added successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    addStudent($_POST);
}
?>
