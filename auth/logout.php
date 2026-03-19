<?php
require_once("../config/db.php");

if (isset($_SESSION["user_id"])) {
    $_SESSION = [];

    session_destroy();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    setcookie("remember_me", "", time() - 3600, "/");
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}
