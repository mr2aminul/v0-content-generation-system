<?php
/**
 * Helper Functions
 */

/**
 * Autoload classes
 */
spl_autoload_register(function($class) {
    $file = CORE_PATH . '/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

/**
 * JSON response helper
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Redirect helper
 */
function redirect($url, $statusCode = 302) {
    http_response_code($statusCode);
    header('Location: ' . $url);
    exit;
}

/**
 * Check admin session
 */
function requireAdmin() {
    if (empty($_SESSION['admin_id'])) {
        redirect(BASE_URL . '/admin-login');
    }
    
    // Check session timeout
    if (isset($_SESSION['admin_login_time']) && time() - $_SESSION['admin_login_time'] > ADMIN_SESSION_TIMEOUT) {
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_login_time']);
        redirect(BASE_URL . '/admin-login?expired=1');
    }
    
    $_SESSION['admin_login_time'] = time();
}

/**
 * Check guest session
 */
function requireGuest() {
    // Initialize guest session if not exists
    if (empty($_SESSION['guest_id'])) {
        $_SESSION['guest_id'] = Security::generateToken(16);
    }
}

/**
 * Get page title
 */
function pageTitle($title) {
    return $title . ' - ' . APP_NAME;
}

/**
 * Generate CSRF token field
 */
function csrfToken() {
    $token = Security::generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES) . '">';
}

/**
 * Format date
 */
function formatDate($date, $format = 'Y-m-d H:i:s') {
    if (empty($date)) {
        return '';
    }
    return date($format, strtotime($date));
}

/**
 * Format timestamp to relative time
 */
function timeAgo($timestamp) {
    $time = time() - strtotime($timestamp);
    $units = [
        31536000 => 'year',
        2592000 => 'month',
        604800 => 'week',
        86400 => 'day',
        3600 => 'hour',
        60 => 'minute',
        1 => 'second'
    ];

    foreach ($units as $unit => $name) {
        $numberOf = floor($time / $unit);
        if ($numberOf >= 1) {
            return $numberOf . ' ' . $name . ($numberOf > 1 ? 's' : '') . ' ago';
        }
    }

    return 'Just now';
}

/**
 * Get color brightness
 */
function getColorBrightness($color) {
    // Remove # if present
    $color = ltrim($color, '#');
    
    // Convert to RGB
    $r = hexdec(substr($color, 0, 2));
    $g = hexdec(substr($color, 2, 2));
    $b = hexdec(substr($color, 4, 2));
    
    // Calculate brightness
    return ($r * 299 + $g * 587 + $b * 114) / 1000;
}

/**
 * Get contrast color
 */
function getContrastColor($color) {
    $brightness = getColorBrightness($color);
    return $brightness > 128 ? '#000000' : '#FFFFFF';
}

/**
 * Convert hex to RGB array
 */
function hexToRgb($hex) {
    $hex = ltrim($hex, '#');
    return [
        'r' => hexdec(substr($hex, 0, 2)),
        'g' => hexdec(substr($hex, 2, 2)),
        'b' => hexdec(substr($hex, 4, 2))
    ];
}

/**
 * Convert RGB to hex
 */
function rgbToHex($r, $g, $b) {
    return '#' . str_pad(dechex($r), 2, '0', STR_PAD_LEFT) . 
           str_pad(dechex($g), 2, '0', STR_PAD_LEFT) . 
           str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
}

/**
 * Sanitize filename
 */
function sanitizeFilename($filename) {
    return Security::secureFilename($filename);
}

/**
 * Get template download link
 */
function getTemplateDownloadLink($templateId) {
    return BASE_URL . '/public/download?template_id=' . $templateId;
}

/**
 * Log API request
 */
function logApiRequest($endpoint, $method, $responseCode, $duration) {
    $logFile = STORAGE_PATH . '/api.log';
    $logEntry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'endpoint' => $endpoint,
        'method' => $method,
        'status_code' => $responseCode,
        'duration_ms' => $duration,
        'ip' => Security::getClientIp()
    ];
    
    file_put_contents($logFile, json_encode($logEntry) . "\n", FILE_APPEND | LOCK_EX);
}

/**
 * Check if in admin area
 */
function isAdminArea() {
    return strpos($_SERVER['REQUEST_URI'] ?? '', '/admin') === 0;
}

/**
 * Get current page
 */
function getCurrentPage() {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = trim($uri, '/');
    $parts = explode('/', $uri);
    return $parts[count($parts) - 1] ?? '';
}

/**
 * Truncate string
 */
function truncateString($string, $length = 100, $suffix = '...') {
    if (strlen($string) <= $length) {
        return $string;
    }
    return substr($string, 0, $length) . $suffix;
}

/**
 * Generate slug
 */
function generateSlug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

/**
 * Validate hex color
 */
function isValidHexColor($color) {
    return preg_match('/^#[a-f0-9]{6}$/i', $color) === 1;
}

/**
 * Validate decimal
 */
function isValidDecimal($value) {
    return is_numeric($value) && filter_var($value, FILTER_VALIDATE_FLOAT) !== false;
}
?>
