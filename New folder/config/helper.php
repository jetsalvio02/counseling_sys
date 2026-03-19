<?php
require_once "db.php";

function  getCurrentUser($id)
{
    try {
        global $conn;
        $query = "SELECT * FROM users WHERE user_id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    } catch (PDOException $e) {
        die("Failed to get current user: " . $e->getMessage());
    }
}

function validate($value)
{
    if (is_null($value)) return "";

    if (is_string($value)) {
        $trimmed = trim($value);
        return $trimmed === "" ? "" : $trimmed;
    }

    if (is_array($value)) {
        return empty($value) ? "" : $value;
    }

    if (is_numeric($value)) {
        return $value;
    }

    return $value;
}
