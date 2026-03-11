<?php
/**
 * Template Fields API
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/helpers.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            // Get fields for template
            $templateId = $_GET['template_id'] ?? null;
            if (!$templateId) {
                jsonResponse(['success' => false, 'error' => 'Template ID required'], 400);
            }

            $db = Database::getInstance();
            $fields = $db->fetchAll(
                "SELECT * FROM template_fields WHERE template_id = ? AND is_active = 1 ORDER BY position_x, position_y",
                [$templateId]
            );

            jsonResponse(['success' => true, 'data' => $fields]);
            break;

        case 'POST':
            // Create field
            if (empty($_SESSION['admin_id'])) {
                jsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
            }

            $data = json_decode(file_get_contents('php://input'), true);
            $field = new Field();
            $result = $field->create($data);
            
            jsonResponse($result, $result['success'] ? 201 : 400);
            break;

        case 'PUT':
            // Update field
            if (empty($_SESSION['admin_id'])) {
                jsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
            }

            $data = json_decode(file_get_contents('php://input'), true);
            $fieldId = $_GET['id'] ?? null;

            if (!$fieldId) {
                jsonResponse(['success' => false, 'error' => 'Field ID required'], 400);
            }

            $field = new Field($fieldId);
            if (!$field->exists()) {
                jsonResponse(['success' => false, 'error' => 'Field not found'], 404);
            }

            $result = $field->update($data);
            jsonResponse($result, $result['success'] ? 200 : 400);
            break;

        case 'DELETE':
            // Delete field
            if (empty($_SESSION['admin_id'])) {
                jsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
            }

            $fieldId = $_GET['id'] ?? null;
            if (!$fieldId) {
                jsonResponse(['success' => false, 'error' => 'Field ID required'], 400);
            }

            $field = new Field($fieldId);
            if (!$field->exists()) {
                jsonResponse(['success' => false, 'error' => 'Field not found'], 404);
            }

            $result = $field->delete();
            jsonResponse($result, $result['success'] ? 200 : 400);
            break;

        default:
            jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
?>
