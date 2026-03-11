<?php
/**
 * Visual Field Editor - Advanced field positioning and styling
 * 
 * NOTE: This is Phase 3 implementation - Visual field editor with drag-drop
 * and advanced styling controls.
 */

$templateId = $_GET['template_id'] ?? null;

if (!$templateId) {
    redirect(ADMIN_URL . '/templates');
}

$template = new Template($templateId);
if (!$template->exists()) {
    die('Template not found');
}

$templateData = $template->getWithFields();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo pageTitle('Field Editor - ' . htmlspecialchars($templateData['name'])); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/admin/css/style.css">
    <style>
        .editor-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 2rem;
            height: calc(100vh - 180px);
        }

        .canvas-area {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: auto;
        }

        .template-canvas {
            position: relative;
            display: inline-block;
            max-width: 100%;
        }

        .template-canvas img {
            display: block;
            max-width: 100%;
            border-radius: 8px;
        }

        .field-overlay {
            position: absolute;
            border: 2px solid #667eea;
            background: rgba(102, 126, 234, 0.1);
            cursor: move;
            transition: all 0.2s;
        }

        .field-overlay:hover {
            background: rgba(102, 126, 234, 0.2);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
        }

        .field-overlay.selected {
            border-color: #764ba2;
            background: rgba(118, 75, 162, 0.15);
            box-shadow: 0 0 0 3px rgba(118, 75, 162, 0.3);
        }

        .properties-panel {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            max-height: calc(100vh - 180px);
        }

        .properties-header {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .property-group {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .property-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #2d3748;
            display: block;
            margin-bottom: 0.5rem;
        }

        .color-picker {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .color-input {
            width: 50px;
            height: 35px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            cursor: pointer;
        }

        .color-text {
            flex: 1;
            padding: 0.5rem;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-family: monospace;
            font-size: 0.85rem;
        }

        @media (max-width: 1200px) {
            .editor-container {
                grid-template-columns: 1fr;
            }
            .properties-panel {
                position: fixed;
                right: 2rem;
                width: 350px;
                max-height: 60vh;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <?php include 'layout/header.php'; ?>
        
        <div class="admin-content">
            <?php include 'layout/sidebar.php'; ?>
            
            <main class="admin-main">
                <div class="page-header">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h1>Field Editor</h1>
                            <p><?php echo htmlspecialchars($templateData['name']); ?></p>
                        </div>
                        <div style="display: flex; gap: 1rem;">
                            <button class="btn" onclick="addField()">+ Add Field</button>
                            <a href="<?php echo ADMIN_URL; ?>/templates" class="btn" style="background: #e2e8f0; color: #2d3748;">Done</a>
                        </div>
                    </div>
                </div>

                <div class="editor-container">
                    <!-- Canvas Area -->
                    <div class="canvas-area">
                        <div class="template-canvas" id="templateCanvas">
                            <img src="<?php echo htmlspecialchars($templateData['image_path']); ?>" alt="Template">
                            <?php foreach ($templateData['fields'] as $field): ?>
                                <div class="field-overlay" 
                                     data-field-id="<?php echo $field['id']; ?>"
                                     style="left: <?php echo $field['position_x']; ?>px; top: <?php echo $field['position_y']; ?>px; width: <?php echo $field['width']; ?>px; height: <?php echo $field['height']; ?>px;"
                                     onclick="selectField(<?php echo $field['id']; ?>)">
                                    <small style="padding: 4px; display: block;"><?php echo htmlspecialchars($field['field_name']); ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Properties Panel -->
                    <div class="properties-panel">
                        <div id="propertiesPanel">
                            <div class="properties-header">Properties</div>
                            <p style="color: #718096;">Select a field to edit its properties</p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="<?php echo BASE_URL; ?>/admin/js/common.js"></script>
    <script src="<?php echo BASE_URL; ?>/admin/js/field-editor.js"></script>

    <script>
        const templateId = <?php echo json_encode($templateId); ?>;
        const fields = <?php echo json_encode($templateData['fields']); ?>;

        function selectField(fieldId) {
            console.log('Selected field:', fieldId);
            // Load field properties into panel
            // This is Phase 3 implementation - will include full editor
        }

        function addField() {
            console.log('Add new field');
            // Open field creation dialog
        }

        // Initialize drag-drop
        document.addEventListener('DOMContentLoaded', () => {
            // Setup drag-drop for field positioning
            console.log('Field editor initialized');
        });
    </script>
</body>
</html>
<?php exit; ?>
