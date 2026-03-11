<?php
/**
 * Application Constants
 */

// Application Info
define('APP_NAME', 'Content Generation System');
define('APP_VERSION', '1.0.0');
define('APP_ENVIRONMENT', getenv('APP_ENV') ?: 'production');
define('APP_DEBUG', APP_ENVIRONMENT === 'development');

// Paths
define('BASE_PATH', dirname(dirname(__FILE__)));
define('CORE_PATH', BASE_PATH . '/core');
define('CONFIG_PATH', BASE_PATH . '/config');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('UPLOADS_PATH', STORAGE_PATH . '/uploads');
define('GENERATED_PATH', UPLOADS_PATH . '/generated');
define('TEMPLATES_PATH', UPLOADS_PATH . '/templates');
define('DB_PATH', STORAGE_PATH . '/db');

// URLs
define('BASE_URL', 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST']);
define('ADMIN_URL', BASE_URL . '/admin');
define('PUBLIC_URL', BASE_URL . '/public');

// Database
define('DB_FILE', DB_PATH . '/app.db');
define('DB_BACKUP_PATH', DB_PATH . '/backups');

// File Upload
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// Image Generation
define('IMAGE_QUALITY', 90);
define('GENERATED_IMAGE_TTL', 86400); // 24 hours
define('GENERATED_IMAGE_PATH', GENERATED_PATH);

// Session
define('SESSION_TIMEOUT', 3600); // 1 hour
define('SESSION_COOKIE_LIFETIME', 2592000); // 30 days

// Admin
define('ADMIN_SESSION_TIMEOUT', 7200); // 2 hours
define('ADMIN_PASSWORD_HASH', password_hash('admin', PASSWORD_BCRYPT)); // Default: 'admin' (change in production)

// Pagination
define('ITEMS_PER_PAGE', 20);
define('ADMIN_ITEMS_PER_PAGE', 15);

// File Cleanup
define('CLEANUP_INTERVAL', 86400); // 24 hours
define('CLEANUP_DAYS', 7); // Delete files older than 7 days

// Validation
define('MIN_FIELD_NAME_LENGTH', 1);
define('MAX_FIELD_NAME_LENGTH', 100);
define('MIN_TEMPLATE_NAME_LENGTH', 3);
define('MAX_TEMPLATE_NAME_LENGTH', 255);

// Field Types
define('FIELD_TYPES', [
    'text' => 'Text',
    'textarea' => 'Textarea',
    'email' => 'Email',
    'phone' => 'Phone',
    'number' => 'Number',
    'date' => 'Date',
    'select' => 'Dropdown',
    'checkbox' => 'Checkbox',
    'radio' => 'Radio',
    'richtext' => 'Rich Text'
]);

// Validation Rules
define('VALIDATION_RULES', [
    'required' => 'Required',
    'email' => 'Email Format',
    'numeric' => 'Numeric Only',
    'url' => 'URL Format',
    'min' => 'Minimum Value',
    'max' => 'Maximum Value',
    'minlength' => 'Minimum Length',
    'maxlength' => 'Maximum Length',
    'pattern' => 'Custom Pattern',
    'match' => 'Match Field'
]);

// Text Transform Options
define('TEXT_TRANSFORMS', [
    'none' => 'None',
    'uppercase' => 'Uppercase',
    'lowercase' => 'Lowercase',
    'capitalize' => 'Capitalize'
]);

// Font Families
define('FONT_FAMILIES', [
    'Arial' => 'Arial',
    'Helvetica' => 'Helvetica',
    'Times New Roman' => 'Times New Roman',
    'Courier New' => 'Courier New',
    'Georgia' => 'Georgia',
    'Verdana' => 'Verdana',
    'Comic Sans MS' => 'Comic Sans MS',
    'Trebuchet MS' => 'Trebuchet MS',
    'Impact' => 'Impact'
]);

// Font Sizes
define('FONT_SIZES', range(8, 72, 2));

// Font Weights
define('FONT_WEIGHTS', [
    'normal' => 'Normal',
    'bold' => 'Bold',
    'lighter' => 'Lighter'
]);

// Font Styles
define('FONT_STYLES', [
    'normal' => 'Normal',
    'italic' => 'Italic',
    'oblique' => 'Oblique'
]);

// Text Alignment
define('TEXT_ALIGNS', [
    'left' => 'Left',
    'center' => 'Center',
    'right' => 'Right'
]);
?>
