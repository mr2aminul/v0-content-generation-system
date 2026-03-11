<?php
/**
 * Template Model - Template management and operations
 */

class Template {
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
     * Load template by ID
     */
    public function load($id) {
        $template = $this->db->fetchOne(
            "SELECT * FROM templates WHERE id = ?",
            [$id]
        );

        if ($template) {
            $this->id = $id;
            $this->data = $template;
            return true;
        }
        return false;
    }

    /**
     * Create new template
     */
    public function create($data) {
        // Validate required fields
        if (empty($data['name']) || empty($data['image_path'])) {
            return ['success' => false, 'error' => 'Name and image path required'];
        }

        // Check if template name already exists
        $existing = $this->db->fetchOne(
            "SELECT id FROM templates WHERE name = ?",
            [$data['name']]
        );

        if ($existing) {
            return ['success' => false, 'error' => 'Template name already exists'];
        }

        // Prepare data
        $insertData = [
            'category_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'image_path' => $data['image_path'],
            'image_width' => $data['image_width'] ?? 1200,
            'image_height' => $data['image_height'] ?? 800,
            'is_active' => 1
        ];

        $id = $this->db->insert('templates', $insertData);

        if ($id) {
            $this->id = $id;
            $this->load($id);
            Security::logActivity('template_created', ['template_id' => $id, 'name' => $data['name']]);
            return ['success' => true, 'id' => $id];
        }

        return ['success' => false, 'error' => 'Failed to create template'];
    }

    /**
     * Update template
     */
    public function update($data) {
        if (!$this->id) {
            return ['success' => false, 'error' => 'Template not loaded'];
        }

        $updateData = [];

        if (isset($data['name'])) {
            // Check if new name is unique
            $existing = $this->db->fetchOne(
                "SELECT id FROM templates WHERE name = ? AND id != ?",
                [$data['name'], $this->id]
            );

            if ($existing) {
                return ['success' => false, 'error' => 'Template name already exists'];
            }

            $updateData['name'] = $data['name'];
        }

        if (isset($data['description'])) {
            $updateData['description'] = $data['description'];
        }

        if (isset($data['category_id'])) {
            $updateData['category_id'] = $data['category_id'];
        }

        if (isset($data['is_active'])) {
            $updateData['is_active'] = $data['is_active'] ? 1 : 0;
        }

        if (isset($data['image_width'])) {
            $updateData['image_width'] = $data['image_width'];
        }

        if (isset($data['image_height'])) {
            $updateData['image_height'] = $data['image_height'];
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');

        if (empty($updateData)) {
            return ['success' => false, 'error' => 'No data to update'];
        }

        $result = $this->db->update('templates', $updateData, 'id = ?', [$this->id]);

        if ($result) {
            $this->load($this->id);
            Security::logActivity('template_updated', ['template_id' => $this->id]);
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to update template'];
    }

    /**
     * Delete template
     */
    public function delete() {
        if (!$this->id) {
            return ['success' => false, 'error' => 'Template not loaded'];
        }

        // Delete associated image
        if (!empty($this->data['image_path']) && file_exists($this->data['image_path'])) {
            unlink($this->data['image_path']);
        }

        // Delete template
        $result = $this->db->delete('templates', 'id = ?', [$this->id]);

        if ($result) {
            Security::logActivity('template_deleted', ['template_id' => $this->id]);
            $this->id = null;
            $this->data = [];
            return ['success' => true];
        }

        return ['success' => false, 'error' => 'Failed to delete template'];
    }

    /**
     * Get all templates
     */
    public static function getAll($categoryId = null, $active = true) {
        $db = Database::getInstance();

        $sql = "SELECT * FROM templates WHERE 1=1";
        $params = [];

        if ($active) {
            $sql .= " AND is_active = 1";
        }

        if ($categoryId) {
            $sql .= " AND category_id = ?";
            $params[] = $categoryId;
        }

        $sql .= " ORDER BY created_at DESC";

        return $db->fetchAll($sql, $params);
    }

    /**
     * Get template with fields
     */
    public function getWithFields() {
        if (!$this->id) {
            return null;
        }

        $template = $this->data;
        $template['fields'] = $this->getFields();

        return $template;
    }

    /**
     * Get template fields
     */
    public function getFields() {
        if (!$this->id) {
            return [];
        }

        return $this->db->fetchAll(
            "SELECT * FROM template_fields WHERE template_id = ? AND is_active = 1 ORDER BY position_x, position_y",
            [$this->id]
        );
    }

    /**
     * Get template by name
     */
    public static function getByName($name) {
        $db = Database::getInstance();
        $template = $db->fetchOne(
            "SELECT * FROM templates WHERE name = ? AND is_active = 1",
            [$name]
        );

        return $template;
    }

    /**
     * Get template property
     */
    public function get($property) {
        return $this->data[$property] ?? null;
    }

    /**
     * Get all template data
     */
    public function getData() {
        return $this->data;
    }

    /**
     * Get template ID
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Check if template exists
     */
    public function exists() {
        return !empty($this->id);
    }

    /**
     * Duplicate template
     */
    public function duplicate() {
        if (!$this->id) {
            return ['success' => false, 'error' => 'Template not loaded'];
        }

        // Get original image
        $originalImage = $this->data['image_path'];
        $newImagePath = preg_replace('/(\.\w+)$/', '_copy_' . time() . '$1', $originalImage);

        if (!copy($originalImage, $newImagePath)) {
            return ['success' => false, 'error' => 'Failed to copy template image'];
        }

        // Create new template
        $newTemplate = new Template();
        $result = $newTemplate->create([
            'name' => $this->data['name'] . ' (Copy)',
            'description' => $this->data['description'],
            'category_id' => $this->data['category_id'],
            'image_path' => $newImagePath,
            'image_width' => $this->data['image_width'],
            'image_height' => $this->data['image_height']
        ]);

        if (!$result['success']) {
            unlink($newImagePath);
            return $result;
        }

        $newTemplateId = $result['id'];

        // Copy all fields
        $fields = $this->getFields();
        foreach ($fields as $field) {
            $fieldModel = new Field();
            $fieldData = $field;
            $fieldData['template_id'] = $newTemplateId;
            unset($fieldData['id']);

            $fieldModel->create($fieldData);
        }

        Security::logActivity('template_duplicated', ['source_id' => $this->id, 'new_id' => $newTemplateId]);

        return ['success' => true, 'id' => $newTemplateId];
    }
}
?>
