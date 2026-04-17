<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'uandcwhe_global_db');

// Application configuration
define('APP_NAME', 'U&C Wheels International Transport');
define('APP_VERSION', '1.0.0');
define('API_VERSION', 'v1');

// JWT Configuration
define('JWT_SECRET', 'your-secret-key-here-change-in-production');
define('JWT_EXPIRY', 3600); // 1 hour

// Timezone
date_default_timezone_set('UTC');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
?>