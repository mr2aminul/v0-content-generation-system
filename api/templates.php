<?php
/**
 * Templates API
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/helpers.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            // List templates
            $templates = Template::getAll();
            jsonResponse(['success' => true, 'data' => $templates]);
            break;

        case 'POST':
            // Create template
            if (empty($_SESSION['admin_id'])) {
                jsonResponse(['success' => false, 'error' => 'Unauthorized'], 401);
            }

            $data = json_decode(file_get_contents('php://input'), true);
            $template = new Template();
            $result = $template->create($data);
            
            jsonResponse($result, $result['success'] ? 201 : 400);
            break;

        default:
            jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
}
?>
