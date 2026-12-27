<?php
session_start();
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $_SESSION = [];
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 3600,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
    session_destroy();
}
header('location: login.php');
exit;
