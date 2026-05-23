<?php
// session.php - Session management for Book Library System

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if a user is currently logged in.
 * Redirects to login page if not authenticated.
 */
function requireLogin() {
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Check if a user is logged in (returns boolean).
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get the currently logged-in username.
 */
function getUsername() {
    return $_SESSION['username'] ?? 'Guest';
}

/**
 * Get the currently logged-in user ID.
 */
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Set a flash message to display on the next page load.
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear the flash message.
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>
