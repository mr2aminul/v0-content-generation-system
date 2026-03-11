<?php
/**
 * Field Model - Field management and validation
 */

class Field {
    private $db;
    private $id;
    private $data = [];

    public function __construct($id = null) {
        $this->db = Database::getInstance();
        if ($id) {
            $this->load($id);
        }
    }

    /**
     * Load field by ID
     */
    public function load($id) {
        $field = $this->db->fetchOne(
            "SELECT * FROM template_fields WHERE id = ?",
            [$id]
        );

        if ($field) {
            $this->id = $id;
            $this->data = $field;
            return true;
        }
        return false;
    }

    /**
     * Create new field
     */
    public function create($data) {
        // Validate required fields
        if (empty($data['template_id']) || empty($data['field_name']) || empty($data['field_type'])) {
            return ['success' => false, 'error' => 'Template ID, field name, and type required'];
        }

        // Validate field type
        if (!array_key_exists($data['field_type'], FIELD_TYPES)) {
            return ['success' => false, 'error' => 'Invalid field type'];
        }

        // Generate field key if not provided
        if (empty($data['field_key'])) {
            $data['field_key'] = preg_replace('/[^a-zA-Z0-9_]/', '_', strtolower($data['field_name']));
        }

        // Check if field key is unique for this template
        $existing = $this->db->fetchOne(
            "SELECT id FROM template_fields WHERE template_id = ? AND field_key = ?",
            [$data['template_id'], $data['field_key']]
        );

        if ($existing) {
            return ['success' => false, 'error' => 'Field key already exists for this template'];
        }

        // Prepare insert data
        $insertData = [
            'template_id' => $data['template_id'],
            'field_name' => $data['field_name'],
            'field_type' => $data['field_type'],
            'field_key' => $data['field_key'],
            'placeholder' => $data['placeholder'] ?? null,
            'is_required' => isset($data['is_required']) ? ($data['is_required'] ? 1 : 0) : 1,
            'position_x' => $data['position_x'] ?? 0,
            'position_y' => $data['position_y'] ?? 0,
            'width' => $data['width'] ?? 300,
            'height' => $data['height'] ?? 50,
            'font_family' => $data['font_family'] ?? 'Arial',
            'font_size' => $data['font_size'] ?? 24,
            'font_weight' => $data['font_weight'] ?? 'normal',
            'font_style' => $data['font_style'] ?? 'normal',
            'text_align' => $data['text_align'] ?? 'left',
            'color' => $data['color'] ?? '#000000',
            'background_color' => $data['background_color'] ?? 'transparent',
            'border_width' => $data['border_width'] ?? 0,
            'border_color' => $data['border_color'] ?? '#000000',
            'border_style' => $data['border_style'] ?? 'solid',
            'opacity' => $data['opacity'] ?? 1.0,
            'rotation' => $data['rotation'] ?? 0,
            'text_shadow' => $data['text_shadow'] ?? 'none',
            'text_shadow_blur' => $data['text_shadow_blur'] ?? 0,
            'text_shadow_offset_x' => $data['text_shadow_offset_x'] ?? 0,
            'text_shadow_offset_y' => $data['text_shadow_offset_y'] ?? 0,
            'text_shadow_color' => $data['text_shadow_color'] ?? '#000000',
            'padding_top' => $data['padding_top'] ?? 5,
            'padding_right' => $data['padding_right'] ?? 5,
            'padding_bottom' => $data['padding_bottom'] ?? 5,
            'padding_left' => $data['padding_left'] ?? 5,
            'letter_spacing' => $data['letter_spacing'] ?? 0,
            'line_height' => $data['line_height'] ?? 1.2,
            'text_transform' => $data['text_transform'] ?? 'none',
            'validation_pattern' => $data['validation_pattern'] ?? null,
            'validation_message' => $data['validation_message'] ?? null,
            'max_length' => $data['max_length'] ?? null,
            'min_length' => $data['min_length'] ?? null,
            'max_value' => $data['max_value'] ?? null,
            'min_value' => $data['min_value'] ?? null,
            'is_active' => 1
        ];

        $id = $this->db->insert('template_fields', $insertData);

        if ($id) {
            $this->id = $id;
            $this->load($id);
            Security::logActivity('field_created', ['field_id' => $id, 'name' => $data['field_name']]);
            return ['success' => true, 'id' => $id];
        }

        return ['success' => false, 'error' => 'Failed to create field'];
    }

    /**
     * Update field
     */
    public function update($data) {
        if (!$this->id) {
            return ['success' => false, 'error' => 'Field not loaded'];
        }

        $updateData = [];

        // Update allowed fields
        $allowedFields = [
            'field_name', 'field_type', 'placeholder', 'is_required',
            'position_x', 'position_y', 'width', 'height',
            'font_family', 'font_size', 'font_weight', 'font_style', 'text_align',
            'color', 'background_color', 'border_width', 'border_color', 'border_style',
            'opacity', 'rotation', 'text_shadow', 'text_shadow_blur',
            'text_shadow_offset_x', 'text_shadow_offset_y', 'text_shadow_color',
            'padding_top', 'padding_right', 'padding_bottom', 'padding_left',
            'letter_spacing', 'line_height', 'text_transform',
            'validation_pattern', 'validation_message', 'max_length', 'min_length',
            'max_value', 'min_value', 'is_active'
        ];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                if ($field === 'is_required' || $field === 'is_active') {
                    $updateData[$field] = $data[$field] ? 1 : 0;
                } else {
                    $updateData[$field] = $data[$field];
                }
            }
        }

        if (empty($updateData)) {
            return ['success' => false, 'error' => 'No data to update'];
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');

        $result = $this->db->update('template_fields', $updateData, 'id = ?', [$this->id]);

        if ($result) {
            $this->load($this->id);
            Security::logActivity('field_updated', ['field_id' => $this->id]);
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to update field'];
    }

    /**
     * Delete field
     */
    public function delete() {
        if (!$this->id) {
            return ['success' => false, 'error' => 'Field not loaded'];
        }

        $result = $this->db->delete('template_fields', 'id = ?', [$this->id]);

        if ($result) {
            Security::logActivity('field_deleted', ['field_id' => $this->id]);
            $this->id = null;
            $this->data = [];
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to delete field'];
    }

    /**
     * Validate field value
     */
    public function validateValue($value) {
        // Check required
        if ($this->data['is_required'] && empty($value)) {
            return ['valid' => false, 'error' => 'This field is required'];
        }

        if (empty($value)) {
            return ['valid' => true];
        }

        $fieldType = $this->data['field_type'];

        // Type-specific validation
        switch ($fieldType) {
            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    return ['valid' => false, 'error' => 'Invalid email address'];
                }
                break;

            case 'number':
                if (!is_numeric($value)) {
                    return ['valid' => false, 'error' => 'Must be a number'];
                }

                if (!empty($this->data['min_value']) && $value < $this->data['min_value']) {
                    return ['valid' => false, 'error' => 'Value too small'];
                }

                if (!empty($this->data['max_value']) && $value > $this->data['max_value']) {
                    return ['valid' => false, 'error' => 'Value too large'];
                }
                break;

            case 'date':
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                    return ['valid' => false, 'error' => 'Invalid date format'];
                }
                break;

            case 'phone':
                if (!preg_match('/^[\d\s\-\+\(\)]+$/', $value) || strlen(preg_replace('/\D/', '', $value)) < 7) {
                    return ['valid' => false, 'error' => 'Invalid phone number'];
                }
                break;

            case 'text':
            case 'textarea':
                if (!empty($this->data['min_length']) && strlen($value) < $this->data['min_length']) {
                    return ['valid' => false, 'error' => 'Text too short'];
                }

                if (!empty($this->data['max_length']) && strlen($value) > $this->data['max_length']) {
                    return ['valid' => false, 'error' => 'Text too long'];
                }
                break;
        }

        // Pattern validation
        if (!empty($this->data['validation_pattern'])) {
            if (!preg_match($this->data['validation_pattern'], $value)) {
                return ['valid' => false, 'error' => $this->data['validation_message'] ?? 'Invalid format'];
            }
        }

        return ['valid' => true];
    }

    /**
     * Get field property
     */
    public function get($property) {
        return $this->data[$property] ?? null;
    }

    /**
     * Get all field data
     */
    public function getData() {
        return $this->data;
    }

    /**
     * Get field ID
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Check if field exists
     */
    public function exists() {
        return !empty($this->id);
    }

    /**
     * Get field validation rules
     */
    public function getValidationRules() {
        if (!$this->id) {
            return [];
        }

        return $this->db->fetchAll(
            "SELECT * FROM field_validation_rules WHERE field_id = ?",
            [$this->id]
        );
    }

    /**
     * Add validation rule
     */
    public function addValidationRule($ruleType, $ruleValue = null, $errorMessage = null) {
        if (!$this->id) {
            return ['success' => false, 'error' => 'Field not loaded'];
        }

        $id = $this->db->insert('field_validation_rules', [
            'field_id' => $this->id,
            'rule_type' => $ruleType,
            'rule_value' => $ruleValue,
            'error_message' => $errorMessage
        ]);

        return $id ? ['success' => true, 'id' => $id] : ['success' => false];
    }
}
?>
