<?php
/**
 * Main Entry Point - Router
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/helpers.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace(parse_url(BASE_URL, PHP_URL_PATH), '', $uri);
$uri = trim($uri, '/');

// Route handling
if (strpos($uri, 'api/') === 0) {
    // API routes
    $apiFile = __DIR__ . '/api/' . str_replace('api/', '', $uri) . '.php';
    
    if (file_exists($apiFile)) {
        require_once $apiFile;
    } else {
        jsonResponse(['error' => 'API endpoint not found'], 404);
    }
} elseif (strpos($uri, 'admin') === 0) {
    // Admin routes
    $parts = explode('/', trim($uri, '/'));
    $page = $parts[1] ?? 'index';
    
    // Admin login is special case
    if ($page === 'login') {
        require_once __DIR__ . '/admin/login.php';
    } else {
        // Check admin session
        requireAdmin();
        
        $adminFile = __DIR__ . '/admin/' . $page . '.php';
        
        if (file_exists($adminFile)) {
            require_once $adminFile;
        } else {
            require_once __DIR__ . '/admin/index.php';
        }
    }
} elseif (strpos($uri, 'public') === 0) {
    // Public/Frontend routes
    $parts = explode('/', trim($uri, '/'));
    $page = $parts[1] ?? 'index';
    
    requireGuest();
    
    $publicFile = __DIR__ . '/public/' . $page . '.php';
    
    if (file_exists($publicFile)) {
        require_once $publicFile;
    } else {
        require_once __DIR__ . '/public/index.php';
    }
} else {
    // Default to public
    requireGuest();
    require_once __DIR__ . '/public/index.php';
}
?>
