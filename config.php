<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'u569411482_mbtorres');
define('DB_PASS', 'MBtorres@01012000');
define('DB_NAME', 'u569411482_mbtorres');

// Application configuration
define('APP_NAME', 'MB Torres Hardware');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'https://mbtorreshardware.shop/');

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set timezone - Philippines Standard Time
date_default_timezone_set('Asia/Manila');

// Set MySQL timezone to match PHP timezone
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->exec("SET time_zone = '+08:00'");
} catch (Exception $e) {
    // Log error but continue
    error_log("Failed to set MySQL timezone: " . $e->getMessage());
}

// Include required files
if (file_exists('classes/Database.php')) {
    require_once 'classes/Database.php';
} else {
    die('Database class file not found. Please ensure classes/Database.php exists.');
}

if (file_exists('includes/functions.php')) {
    require_once 'includes/functions.php';
} else {
    die('Functions file not found. Please ensure includes/functions.php exists.');
}
?>