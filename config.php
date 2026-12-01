<?php
/**
 * Configuration File
 *
 * This file contains environment detection, database credentials,
 * and error reporting settings for both local development (XAMPP)
 * and production hosting (InfinityFree).
 */

// Start session for authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Environment Detection
// Detects if running on localhost or any local network IP (e.g., 192.168.x.x, 10.x.x.x)
$host_name = $_SERVER['HTTP_HOST'] ?? '';
// Remove port if present (e.g. localhost:8080)
$host_name = preg_replace('/:\d+$/', '', $host_name);

$is_localhost = (php_sapi_name() === 'cli')
             || ($host_name === 'localhost')
             || ($host_name === '127.0.0.1')
             || ($host_name === '[::1]')
             || preg_match('/^(192\.168\.|10\.|172\.(1[6-9]|2[0-9]|3[0-1])\.)/', $host_name)
             || preg_match('/\.local$/i', $host_name);

// 2. Error Reporting Settings
if ($is_localhost) {
    // Local Development: Show all errors
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    // Production (InfinityFree): Hide errors from end-users for security
    ini_set('display_errors', 0);
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
}

// 3. Database Credentials
if ($is_localhost) {
    // Local Configuration (XAMPP default)
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'mrsolar_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    // InfinityFree Configuration
    define('DB_HOST', 'sql307.infinityfree.com');
    define('DB_NAME', 'if0_42390892_mydb');
    define('DB_USER', 'if0_42390892');
    define('DB_PASS', 'mPcfsQIXswHmDU');

}

// Common Database Settings
define('DB_CHARSET', 'utf8mb4');

// 4. Admin Authentication Credentials
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'mrsolar123'); // Change this to a secure password in production

