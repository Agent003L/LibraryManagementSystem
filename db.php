<?php
// db.php - Database connection configuration
// Modify the values below to match your MySQL setup.

define('DB_HOST', 'localhost');
define('DB_NAME', 'library_db');   // Your database name
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASS', '');              // Your MySQL password
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // In production, log the error instead of displaying it
    error_log('Database connection failed: ' . $e->getMessage());
    die('<p style="color:red;font-family:sans-serif;padding:2rem;">
        ⚠ Database connection failed. Please check your <code>db.php</code> configuration.
        </p>');
}
?>
