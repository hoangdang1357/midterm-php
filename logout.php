<?php

session_start();

// Xóa tất cả session
$_SESSION = [];
session_destroy();

// Xóa cookie session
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

// Chuyển về trang login
header("Location: admin_login.php");
exit;
