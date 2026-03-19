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

    if (empty($data["id"])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "User ID is required"]);
        exit;
    }

    $id = intval($data["id"]);
    $full_name = trim($data["full_name"]);
    $username = trim($data["username"]);
    $password = trim($data["password"]);
    $role = trim($data["role"]);

    // Check if username belongs to another user
    $check = $conn->prepare("SELECT * FROM users WHERE username = :username AND id != :id");
    $check->bindParam(":username", $username);
    $check->bindParam(":id", $id);
    $check->execute();

    if ($check->rowCount() > 0) {
        http_response_code(409);
        echo json_encode(["success" => false, "message" => "Username already taken by another user"]);
        exit;
    }

    // Update user
    $update = $conn->prepare("
        UPDATE users 
        SET full_name = :full_name, username = :username, password = :password, role = :role 
        WHERE id = :id
    ");

    $update->bindParam(":full_name", $full_name);
    $update->bindParam(":username", $username);
    $update->bindParam(":password", $password);
    $update->bindParam(":role", $role);
    $update->bindParam(":id", $id);

    if ($update->execute()) {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "message" => "User updated successfully",
            "user" => [
                "id" => $id,
                "full_name" => $full_name,
                "username" => $username,
                "role" => $role
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Failed to update user"]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
}
