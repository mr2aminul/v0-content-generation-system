<?php
/**
 * ImageGenerator Class - Server-side image overlay rendering
 */

class ImageGenerator {
    private $template;
    private $templateImage;
    private $width;
    private $height;
    private $fields;
    private $values = [];

    public function __construct($templateId) {
        $this->template = new Template($templateId);
        if (!$this->template->exists()) {
            throw new Exception('Template not found');
        }

        $templateData = $this->template->getData();
        $this->width = $templateData['image_width'];
        $this->height = $templateData['image_height'];
        $this->fields = $this->template->getFields();

        // Load template image
        $imagePath = $templateData['image_path'];
        if (!file_exists($imagePath)) {
            throw new Exception('Template image not found');
        }

        $this->templateImage = $imagePath;
    }

    /**
     * Set field values
     */
    public function setValues($values) {
        $this->values = $values;
        return $this;
    }

    /**
     * Generate image with field values
     */
    public function generate() {
        try {
            // Create base image from template
            $image = $this->loadImage($this->templateImage);
            
            if (!$image) {
                return ['success' => false, 'error' => 'Failed to load template image'];
            }

            // Render each field
            foreach ($this->fields as $field) {
                $value = $this->values[$field['field_key']] ?? '';
                
                if (empty($value) && !$field['is_required']) {
                    continue;
                }

                // Validate field value
                $fieldModel = new Field($field['id']);
                $validation = $fieldModel->validateValue($value);
                
                if (!$validation['valid']) {
                    imagedestroy($image);
                    return ['success' => false, 'error' => $validation['error']];
                }

                // Render field on image
                $this->renderField($image, $field, $value);
            }

            // Save generated image
            $filename = 'generated_' . time() . '_' . uniqid() . '.png';
            $result = FileHandler::saveGeneratedImage($image, $filename);
            
            imagedestroy($image);

            if ($result['success']) {
                return ['success' => true, 'image_path' => $result['path'], 'filename' => $result['filename']];
            }

            return ['success' => false, 'error' => 'Failed to save generated image'];

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Load image from file
     */
    private function loadImage($filepath) {
        $mimeType = FileHandler::getMimeType($filepath);

        switch ($mimeType) {
            case 'image/jpeg':
                return imagecreatefromjpeg($filepath);
            case 'image/png':
                return imagecreatefrompng($filepath);
            case 'image/webp':
                return imagecreatefromwebp($filepath);
            default:
                return null;
        }
    }

    /**
     * Render field text on image
     */
    private function renderField(&$image, $field, $value) {
        // Allocate colors
        $textColor = $this->allocateColor($image, $field['color']);
        $shadowColor = $field['text_shadow'] !== 'none' ? $this->allocateColor($image, $field['text_shadow_color']) : null;

        // Get field positioning and styling
        $x = (int)$field['position_x'];
        $y = (int)$field['position_y'];
        $width = (int)$field['width'];
        $height = (int)$field['height'];

        // Handle text alignment
        $textAlign = $field['text_align'];
        $maxWidth = $width - ($field['padding_left'] + $field['padding_right']);

        // Apply text transform
        $value = $this->applyTextTransform($value, $field['text_transform']);

        // Draw background if specified
        if ($field['background_color'] !== 'transparent') {
            $bgColor = $this->allocateColor($image, $field['background_color']);
            imagefilledrectangle(
                $image,
                $x,
                $y,
                $x + $width,
                $y + $height,
                $bgColor
            );
        }

        // Draw border if specified
        if ($field['border_width'] > 0) {
            $borderColor = $this->allocateColor($image, $field['border_color']);
            for ($i = 0; $i < $field['border_width']; $i++) {
                imagerectangle(
                    $image,
                    $x + $i,
                    $y + $i,
                    $x + $width - $i,
                    $y + $height - $i,
                    $borderColor
                );
            }
        }

        // Draw text with shadow
        if ($field['text_shadow'] !== 'none' && $shadowColor) {
            imagettftext(
                $image,
                (float)$field['font_size'],
                (float)$field['rotation'],
                $x + $field['text_shadow_offset_x'] + $field['padding_left'],
                $y + $field['text_shadow_offset_y'] + $field['padding_top'] + $field['font_size'],
                $shadowColor,
                $this->getFont($field['font_family']),
                $value
            );
        }

        // Draw main text
        imagettftext(
            $image,
            (float)$field['font_size'],
            (float)$field['rotation'],
            $x + $field['padding_left'],
            $y + $field['padding_top'] + $field['font_size'],
            $textColor,
            $this->getFont($field['font_family']),
            $value
        );
    }

    /**
     * Allocate color in image
     */
    private function allocateColor(&$image, $hexColor) {
        $rgb = hexToRgb($hexColor);
        return imagecolorallocate(
            $image,
            $rgb['r'],
            $rgb['g'],
            $rgb['b']
        );
    }

    /**
     * Get system font file path
     */
    private function getFont($fontFamily) {
        // System fonts locations (adapt to your system)
        $fontPaths = [
            'Arial' => '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            'Arial Bold' => '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
            'Times New Roman' => '/usr/share/fonts/truetype/dejavu/DejaVuSerif.ttf',
            'Courier' => '/usr/share/fonts/truetype/dejavu/DejaVuSansMono.ttf',
        ];

        $fontPath = $fontPaths[$fontFamily] ?? $fontPaths['Arial'];

        // Fallback for Windows
        if (!file_exists($fontPath) && PHP_OS_FAMILY === 'Windows') {
            $fontPath = 'C:\\Windows\\Fonts\\arial.ttf';
        }

        // Final fallback - use system default
        if (!file_exists($fontPath)) {
            // Use GD built-in font if TTF not available
            return 5; // Built-in font
        }

        return $fontPath;
    }

    /**
     * Apply text transformation
     */
    private function applyTextTransform($text, $transform) {
        switch ($transform) {
            case 'uppercase':
                return strtoupper($text);
            case 'lowercase':
                return strtolower($text);
            case 'capitalize':
                return ucwords(strtolower($text));
            default:
                return $text;
        }
    }

    /**
     * Get template data
     */
    public function getTemplate() {
        return $this->template;
    }

    /**
     * Get template ID
     */
    public function getTemplateId() {
        return $this->template->getId();
    }

    /**
     * Validate all fields
     */
    public function validateAll() {
        $errors = [];

        foreach ($this->fields as $field) {
            $value = $this->values[$field['field_key']] ?? '';
            
            $fieldModel = new Field($field['id']);
            $validation = $fieldModel->validateValue($value);

            if (!$validation['valid']) {
                $errors[$field['field_key']] = $validation['error'];
            }
        }

        return $errors;
    }

    /**
     * Get field list for template
     */
    public function getFields() {
        return $this->fields;
    }
}
?>
