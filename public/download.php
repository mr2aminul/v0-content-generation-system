<?php
/**
 * Download Generated Image
 */

$imagePath = $_GET['image_path'] ?? null;
$format = $_GET['format'] ?? 'png';

if (!$imagePath) {
    http_response_code(400);
    die('Image path not provided');
}

// Security: validate path is within generated directory
$realPath = realpath($imagePath);
$allowedPath = realpath(GENERATED_PATH);

if ($realPath === false || strpos($realPath, $allowedPath) !== 0) {
    http_response_code(403);
    die('Access denied');
}

if (!file_exists($imagePath)) {
    http_response_code(404);
    die('Image not found');
}

// Load image
$sourceImage = null;
$mimeType = FileHandler::getMimeType($imagePath);

switch ($mimeType) {
    case 'image/jpeg':
        $sourceImage = imagecreatefromjpeg($imagePath);
        break;
    case 'image/png':
        $sourceImage = imagecreatefrompng($imagePath);
        break;
    case 'image/webp':
        $sourceImage = imagecreatefromwebp($imagePath);
        break;
    default:
        http_response_code(400);
        die('Unsupported image format');
}

if (!$sourceImage) {
    http_response_code(500);
    die('Failed to load image');
}

// Get original filename
$originalFilename = basename($imagePath);

// Determine output format and filename
$outputFilename = pathinfo($originalFilename, PATHINFO_FILENAME);

switch (strtolower($format)) {
    case 'jpg':
    case 'jpeg':
        header('Content-Type: image/jpeg');
        header('Content-Disposition: attachment; filename="' . $outputFilename . '.jpg"');
        imagejpeg($sourceImage, null, IMAGE_QUALITY);
        break;
    case 'png':
    default:
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="' . $outputFilename . '.png"');
        imagepng($sourceImage);
        break;
}

imagedestroy($sourceImage);
exit;
?>
