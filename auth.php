<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ADMIN_LOGIN', 'admin');
define('ADMIN_PASSWORD', 'admin');

function checkLogin($login, $password) {
    if ($login === ADMIN_LOGIN && $password === ADMIN_PASSWORD) {
        session_regenerate_id(true); 
        $_SESSION['authorized'] = true;
        return true;
    }
    return false;
}

function isAuthorized() {
    return isset($_SESSION['authorized']) && $_SESSION['authorized'] === true;
}

function logout() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}