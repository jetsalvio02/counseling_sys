<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
require_once dirname(dirname(__DIR__)) . "/config/constants.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["message" => "Method Not Allowed"]);
    exit;
}

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data["username"]) || empty($data["password"])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Fields are required"]);
        exit;
    }

    $query = "SELECT * FROM users WHERE username = :username AND password = :password AND is_approved = 1";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":username", $data["username"]);
    $stmt->bindParam(":password", $data["password"]);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION["user_id"] = $user["user_id"];
        http_response_code(200);
        echo json_encode(["success" => true, "message" => "Login successful"]);
    } else {
        // Check if user exists but is not approved
        $check_user = $conn->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
        $check_user->bindParam(":username", $data["username"]);
        $check_user->bindParam(":password", $data["password"]);
        $check_user->execute();

        if ($check_user->rowCount() > 0) {
            http_response_code(403);
            echo json_encode(["success" => false, "message" => "Your account is pending approval. Please contact administrator."]);
        } else {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Incorrect username or password"]);
        }
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["message" => "Internal Server Error: " . $e->getMessage()]);
}
