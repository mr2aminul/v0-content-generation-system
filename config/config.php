<?php
/**
 * Main Configuration
 */

require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/database.php';

// Create necessary directories
$directories = [
    STORAGE_PATH,
    UPLOADS_PATH,
    TEMPLATES_PATH,
    GENERATED_PATH,
    DB_PATH,
    DB_BACKUP_PATH
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Error Handling
if (APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
}

// Session Configuration
ini_set('session.name', 'CGS_SESSION');
ini_set('session.cookie_lifetime', SESSION_COOKIE_LIFETIME);
ini_set('session.gc_maxlifetime', SESSION_TIMEOUT);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.cookie_samesite', 'Strict');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default timezone
date_default_timezone_set('UTC');

// Set header to prevent caching
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Set default content type
if (strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false) {
    header('Content-Type: application/json');
} else {
    header('Content-Type: text/html; charset=utf-8');
}
?>
