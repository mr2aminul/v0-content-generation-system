<?php
/**
 * Setup Script - One-time initialization
 */

define('BASE_PATH', __DIR__);

// Check PHP version
if (version_compare(PHP_VERSION, '8.0.0') < 0) {
    die('PHP 8.0 or higher is required.');
}

// Check SQLite3 extension
if (!extension_loaded('sqlite3')) {
    die('SQLite3 PHP extension is required.');
}

// Check GD extension
if (!extension_loaded('gd')) {
    die('GD PHP extension is required.');
}

// Create necessary directories
$directories = [
    __DIR__ . '/storage',
    __DIR__ . '/storage/db',
    __DIR__ . '/storage/uploads',
    __DIR__ . '/storage/uploads/templates',
    __DIR__ . '/storage/uploads/generated',
    __DIR__ . '/storage/logs',
    __DIR__ . '/admin/css',
    __DIR__ . '/admin/js',
    __DIR__ . '/admin/layout',
    __DIR__ . '/public/js',
    __DIR__ . '/public/css',
    __DIR__ . '/api',
    __DIR__ . '/core',
];

echo "Setting up Content Generation System...\n\n";

// Create directories
echo "Creating directories...\n";
foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "✓ Created: $dir\n";
        } else {
            echo "✗ Failed to create: $dir\n";
        }
    } else {
        echo "✓ Exists: $dir\n";
    }
}

// Initialize database
echo "\nInitializing database...\n";
require_once __DIR__ . '/config/config.php';

try {
    $db = Database::getInstance();
    echo "✓ Database initialized successfully\n";
} catch (Exception $e) {
    echo "✗ Database initialization failed: " . $e->getMessage() . "\n";
    exit(1);
}

// Create .htaccess if needed
if (!file_exists(__DIR__ . '/.htaccess')) {
    echo "\n⚠ .htaccess file not found. URL rewriting may not work.\n";
    echo "If using Apache, ensure mod_rewrite is enabled.\n";
}

// Check file permissions
echo "\nChecking permissions...\n";
$writableDirs = [
    __DIR__ . '/storage' => 'Storage directory',
    __DIR__ . '/storage/uploads' => 'Uploads directory',
    __DIR__ . '/storage/db' => 'Database directory',
];

foreach ($writableDirs as $dir => $name) {
    if (is_writable($dir)) {
        echo "✓ $name is writable\n";
    } else {
        echo "✗ $name is not writable. Run: chmod 755 $dir\n";
    }
}

// Summary
echo "\n" . str_repeat("=", 50) . "\n";
echo "Setup Complete!\n";
echo str_repeat("=", 50) . "\n\n";

echo "Next steps:\n";
echo "1. Start PHP server: php -S localhost:8000\n";
echo "2. Access admin panel: http://localhost:8000/admin/login\n";
echo "3. Default password: admin (change immediately!)\n";
echo "4. Access public: http://localhost:8000/\n\n";

echo "Important security steps:\n";
echo "- Change default admin password in config/constants.php\n";
echo "- Set up proper HTTPS in production\n";
echo "- Configure appropriate file permissions (755 for dirs, 644 for files)\n";
echo "- Use environment-specific config for production\n";
echo "- Enable SQL logging for debugging\n\n";

echo "Documentation: See README.md for detailed information.\n";
?>
