<?php
/**
 * FileHandler Class - File upload and management
 */

class FileHandler {
    /**
     * Handle template image upload
     */
    public static function uploadTemplateImage($file) {
        // Validate file
        $validation = Security::validateFileUpload($file, ALLOWED_IMAGE_TYPES);
        if (!$validation['success']) {
            return ['success' => false, 'error' => $validation['error']];
        }

        // Create secure filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = Security::secureFilename(pathinfo($file['name'], PATHINFO_FILENAME)) . '_' . time() . '.' . $ext;

        // Create upload directory
        $uploadDir = Security::createUploadDir('templates');
        $uploadPath = $uploadDir . '/' . $filename;

        // Get image dimensions
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            return ['success' => false, 'error' => 'Invalid image file'];
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            return ['success' => false, 'error' => 'Failed to save image'];
        }

        // Set proper permissions
        chmod($uploadPath, 0644);

        return [
            'success' => true,
            'path' => $uploadPath,
            'filename' => $filename,
            'width' => $width,
            'height' => $height,
            'mimeType' => $validation['mimeType']
        ];
    }

    /**
     * Delete template image
     */
    public static function deleteTemplateImage($imagePath) {
        if (!empty($imagePath) && file_exists($imagePath) && strpos($imagePath, TEMPLATES_PATH) === 0) {
            return unlink($imagePath);
        }
        return false;
    }

    /**
     * Save generated image
     */
    public static function saveGeneratedImage($imageData, $filename = null) {
        if (empty($filename)) {
            $filename = 'generated_' . time() . '_' . uniqid() . '.png';
        }

        // Create directory if not exists
        if (!is_dir(GENERATED_PATH)) {
            mkdir(GENERATED_PATH, 0755, true);
        }

        $filepath = GENERATED_PATH . '/' . $filename;

        if (imagepng($imageData, $filepath, 9)) {
            chmod($filepath, 0644);
            return ['success' => true, 'path' => $filepath, 'filename' => $filename];
        }

        return ['success' => false, 'error' => 'Failed to save generated image'];
    }

    /**
     * Delete generated image
     */
    public static function deleteGeneratedImage($imagePath) {
        if (!empty($imagePath) && file_exists($imagePath) && strpos($imagePath, GENERATED_PATH) === 0) {
            return unlink($imagePath);
        }
        return false;
    }

    /**
     * Cleanup old generated images
     */
    public static function cleanupOldImages($days = 7) {
        $cutoffTime = time() - ($days * 86400);
        $count = 0;

        if (!is_dir(GENERATED_PATH)) {
            return ['success' => true, 'deleted' => 0];
        }

        $files = scandir(GENERATED_PATH);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;

            $filepath = GENERATED_PATH . '/' . $file;

            if (is_file($filepath) && filemtime($filepath) < $cutoffTime) {
                if (unlink($filepath)) {
                    $count++;
                }
            }
        }

        return ['success' => true, 'deleted' => $count];
    }

    /**
     * Create ZIP of generated images
     */
    public static function createZipDownload($imagePaths, $zipFilename = null) {
        if (empty($imagePaths)) {
            return ['success' => false, 'error' => 'No images to download'];
        }

        if (empty($zipFilename)) {
            $zipFilename = 'generated_' . time() . '.zip';
        }

        $zipPath = GENERATED_PATH . '/' . $zipFilename;

        // Create ZIP file
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
            return ['success' => false, 'error' => 'Failed to create ZIP file'];
        }

        // Add images to ZIP
        foreach ($imagePaths as $imagePath) {
            if (file_exists($imagePath) && strpos($imagePath, GENERATED_PATH) === 0) {
                $basename = basename($imagePath);
                $zip->addFile($imagePath, $basename);
            }
        }

        if (!$zip->close()) {
            return ['success' => false, 'error' => 'Failed to finalize ZIP file'];
        }

        chmod($zipPath, 0644);

        return [
            'success' => true,
            'path' => $zipPath,
            'filename' => $zipFilename,
            'size' => filesize($zipPath)
        ];
    }

    /**
     * Get directory size
     */
    public static function getDirectorySize($directory) {
        if (!is_dir($directory)) {
            return 0;
        }

        $size = 0;
        $files = scandir($directory);

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;

            $filepath = $directory . '/' . $file;

            if (is_file($filepath)) {
                $size += filesize($filepath);
            } elseif (is_dir($filepath)) {
                $size += self::getDirectorySize($filepath);
            }
        }

        return $size;
    }

    /**
     * Format file size
     */
    public static function formatFileSize($bytes) {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Get MIME type
     */
    public static function getMimeType($filepath) {
        if (!file_exists($filepath)) {
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filepath);
        finfo_close($finfo);

        return $mimeType;
    }
}
?>
