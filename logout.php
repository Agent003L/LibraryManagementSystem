<?php
// logout.php - Ends the user session securely
require_once 'session.php';

// Unset all session variables
$_SESSION = [];

// Destroy the session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destroy the session
session_destroy();

// Start a fresh session to set flash message
session_start();
setFlash('success', 'You have been successfully logged out.');

// Redirect to login page
header('Location: login.php');
exit();
?>
