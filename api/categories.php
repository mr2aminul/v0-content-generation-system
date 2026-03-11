<?php
/**
 * Categories API
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/helpers.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = Database::getInstance();

    switch ($method) {
        case 'GET':
            // List categories
            $categories = $db->fetchAll("SELECT * FROM template_categories ORDER BY position ASC");
            jsonResponse(['success' => true, 'data' => $categories]);
            break;

        case 'POST':
            // Create category
            if (empty($_SESSION['admin_id'])) {
                jsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
            }

            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['name'])) {
                jsonResponse(['success' => false, 'error' => 'Name required'], 400);
            }

            $id = $db->insert('template_categories', [
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'position' => $db->count('template_categories')
            ]);

            if ($id) {
                jsonResponse(['success' => true, 'id' => $id], 201);
            } else {
                jsonResponse(['success' => false, 'error' => 'Failed to create'], 400);
            }
            break;

        default:
            jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
?>
