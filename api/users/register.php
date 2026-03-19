<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
require_once dirname(dirname(__DIR__)) . "/config/constants.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}

try {
    $data = json_decode(file_get_contents("php://input"), true);

    // Validate input
    // if (empty($data["full_name"]) || empty($data["username"]) || empty($data["password"]) || empty($data["role"])) {
    //     http_response_code(400);
    //     echo json_encode(["success" => false, "message" => "All fields are required"]);
    //     exit;
    // }

    $full_name = trim($data["full_name"]);
    $username = trim($data["username"]);
    $password = trim($data["password"]);
    $role = trim($data["role"]);

    // Check if username already exists
    $check = $conn->prepare("SELECT * FROM users WHERE username = :username");
    $check->bindParam(":username", $username);
    $check->execute();

    if ($check->rowCount() > 0) {
        http_response_code(409); // Conflict
        echo json_encode(["success" => false, "message" => "Username already exists"]);
        exit;
    }

    // Hash the password before saving (recommended for security)
    // $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into database (default is_approved = 0)
    $insert = $conn->prepare("INSERT INTO users (full_name, username, password, role, is_approved) VALUES (:full_name, :username, :password, :role, 0)");
    $insert->bindParam(":full_name", $full_name);
    $insert->bindParam(":username", $username);
    $insert->bindParam(":password", $password);
    $insert->bindParam(":role", $role);

    if ($insert->execute()) {
        http_response_code(201); // Created
        echo json_encode([
            "success" => true,
            "message" => "User registered successfully",
            "user" => [
                "full_name" => $full_name,
                "username" => $username,
                "role" => $role
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Failed to register user"]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
}
