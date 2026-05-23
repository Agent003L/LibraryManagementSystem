<?php
// authenticate.php - Processes login form credentials
require_once 'session.php';
require_once 'db.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

// Sanitize inputs
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Basic validation
if (empty($username) || empty($password)) {
    setFlash('error', 'Please enter both username and password.');
    header('Location: login.php');
    exit();
}

if (strlen($username) > 100) {
    setFlash('error', 'Invalid username format.');
    header('Location: login.php');
    exit();
}

// Query database for user
try {
    $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    setFlash('error', 'A database error occurred. Please try again.');
    header('Location: login.php');
    exit();
}

// Verify credentials
if ($user && password_verify($password, $user['password'])) {
    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);

    // Store user data in session
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];

    // Redirect to dashboard
    header('Location: dashboard.php');
    exit();
} else {
    // Invalid credentials — do NOT reveal which field was wrong
    setFlash('error', 'Invalid username or password. Please try again.');
    header('Location: login.php');
    exit();
}
?>
