<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$logout_to_admin_login = isset($_GET['admin']) && $_GET['admin'] === '1';
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $cookie_params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $cookie_params['path'],
        $cookie_params['domain'],
        $cookie_params['secure'],
        $cookie_params['httponly']
    );
}

session_destroy();
header('Location: ' . ($logout_to_admin_login ? 'admin_login.php' : 'login.php'));
exit();
