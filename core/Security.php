<?php
/**
 * Security Class - Security utilities and helpers
 */

class Security {
    /**
     * Generate CSRF token
     */
    public static function generateCsrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verify CSRF token
     */
    public static function verifyCsrfToken($token) {
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    /**
     * Sanitize input
     */
    public static function sanitize($input) {
        if (is_array($input)) {
            return array_map([self::class, 'sanitize'], $input);
        }
        
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Escape output
     */
    public static function escape($output) {
        return htmlspecialchars($output, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Hash password
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verify password
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    /**
     * Generate random token
     */
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length / 2));
    }

    /**
     * Rate limit check
     */
    public static function checkRateLimit($key, $limit = 60, $window = 3600) {
        $cacheFile = STORAGE_PATH . '/rate_limit_' . md5($key) . '.json';
        $now = time();
        
        $data = [];
        if (file_exists($cacheFile)) {
            $content = file_get_contents($cacheFile);
            $data = json_decode($content, true) ?? [];
        }
        
        // Clean old entries
        $data = array_filter($data, function($timestamp) use ($now, $window) {
            return $timestamp > ($now - $window);
        });
        
        $count = count($data);
        if ($count >= $limit) {
            return false;
        }
        
        // Add new entry
        $data[$now . '_' . uniqid()] = $now;
        file_put_contents($cacheFile, json_encode($data), LOCK_EX);
        
        return true;
    }

    /**
     * Validate file upload
     */
    public static function validateFileUpload($file, $allowedTypes = [], $maxSize = MAX_UPLOAD_SIZE) {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['success' => false, 'error' => 'Invalid file upload'];
        }

        if ($file['size'] > $maxSize) {
            return ['success' => false, 'error' => 'File size exceeds maximum allowed'];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowedTypes)) {
            return ['success' => false, 'error' => 'Invalid file type'];
        }

        return ['success' => true, 'mimeType' => $mimeType];
    }

    /**
     * Get client IP
     */
    public static function getClientIp() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        }
        return trim($ip);
    }

    /**
     * Validate email
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate URL
     */
    public static function validateUrl($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validate JSON
     */
    public static function validateJson($json) {
        json_decode($json);
        return json_last_error() === JSON_ERROR_NONE;
    }

    /**
     * Create secure filename
     */
    public static function secureFilename($filename) {
        $filename = basename($filename);
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        return $filename;
    }

    /**
     * Create upload directory structure
     */
    public static function createUploadDir($path) {
        $fullPath = UPLOADS_PATH . '/' . trim($path, '/');
        if (!is_dir($fullPath)) {
            mkdir($fullPath, 0755, true);
        }
        return $fullPath;
    }

    /**
     * Delete file securely
     */
    public static function deleteFile($filepath) {
        if (!empty($filepath) && file_exists($filepath) && is_file($filepath)) {
            return unlink($filepath);
        }
        return false;
    }

    /**
     * Log activity
     */
    public static function logActivity($action, $details = []) {
        $logFile = STORAGE_PATH . '/activity.log';
        $timestamp = date('Y-m-d H:i:s');
        $ip = self::getClientIp();
        $userId = $_SESSION['admin_id'] ?? 'guest';
        
        $logEntry = [
            'timestamp' => $timestamp,
            'action' => $action,
            'user_id' => $userId,
            'ip' => $ip,
            'details' => json_encode($details)
        ];
        
        file_put_contents($logFile, json_encode($logEntry) . "\n", FILE_APPEND | LOCK_EX);
    }
}
?>
