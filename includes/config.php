<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'uandcwhe_global_db');

// Application configuration
define('APP_NAME', 'U&C Wheels International Transport');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost:8080/booking/');

// JWT Configuration
define('JWT_SECRET', 'your-secret-key-here-change-in-production');
define('JWT_EXPIRY', 3600); // 1 hour

// Timezone
date_default_timezone_set('UTC');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>