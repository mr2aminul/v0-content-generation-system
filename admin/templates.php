<?php
/**
 * Templates Management
 */

$db = Database::getInstance();
$action = $_GET['action'] ?? 'list';

// Handle delete action
if ($action === 'delete' && isset($_GET['id'])) {
    if (isset($_POST['confirm'])) {
        $template = new Template($_GET['id']);
        $result = $template->delete();
        
        if ($result['success']) {
            redirect(ADMIN_URL . '/templates?message=deleted');
        }
    }
}

// Handle duplicate action
if ($action === 'duplicate' && isset($_GET['id'])) {
    $template = new Template($_GET['id']);
    $result = $template->duplicate();
    
    if ($result['success']) {
        redirect(ADMIN_URL . '/templates?message=duplicated');
    }
}

// Get templates with pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = ADMIN_ITEMS_PER_PAGE;
$offset = ($page - 1) * $perPage;

$categoryFilter = $_GET['category'] ?? null;

$whereClause = '';
$params = [];

if ($categoryFilter) {
    $whereClause = 'WHERE category_id = ?';
    $params = [$categoryFilter];
}

$total = $db->count('templates', $whereClause, $params);
$templates = $db->fetchAll(
    "SELECT * FROM templates $whereClause ORDER BY created_at DESC LIMIT ? OFFSET ?",
    array_merge($params, [$perPage, $offset])
);

$totalPages = ceil($total / $perPage);

// Get categories for filter
$categories = $db->fetchAll("SELECT * FROM template_categories ORDER BY name ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo pageTitle('Templates'); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/admin/css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'layout/header.php'; ?>
        
        <div class="admin-content">
            <?php include 'layout/sidebar.php'; ?>
            
            <main class="admin-main">
                <div class="page-header">
                    <h1>Templates</h1>
                    <p>Manage your content templates</p>
                </div>

                <?php if (isset($_GET['message'])): ?>
                    <div class="alert alert-success">
                        <?php 
                            $msg = $_GET['message'];
                            echo match($msg) {
                                'created' => 'Template created successfully',
                                'updated' => 'Template updated successfully',
                                'deleted' => 'Template deleted successfully',
                                'duplicated' => 'Template duplicated successfully',
                                default => 'Operation completed'
                            };
                        ?>
                    </div>
                <?php endif; ?>

                <?php if ($action === 'create'): ?>
                    <!-- Create Template Form -->
                    <div class="form-card">
                        <div class="form-header">
                            <h2>Create New Template</h2>
                            <a href="<?php echo ADMIN_URL; ?>/templates" class="btn-back">← Back</a>
                        </div>

                        <form method="POST" enctype="multipart/form-data" class="template-form">
                            <?php echo csrfToken(); ?>

                            <div class="form-group">
                                <label for="name">Template Name *</label>
                                <input type="text" id="name" name="name" required placeholder="e.g., Certificate Template">
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" placeholder="Describe what this template is for"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="category_id">Category</label>
                                <select id="category_id" name="category_id">
                                    <option value="">-- No Category --</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>">
                                            <?php echo htmlspecialchars($cat['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="image">Template Image *</label>
                                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" required>
                                <small>Supported: JPG, PNG, WebP (Max 5MB)</small>
                            </div>

                            <div class="form-group">
                                <label>Image Dimensions</label>
                                <div class="form-row">
                                    <div class="form-col">
                                        <label for="width">Width (px)</label>
                                        <input type="number" id="width" name="image_width" value="1200" min="100">
                                    </div>
                                    <div class="form-col">
                                        <label for="height">Height (px)</label>
                                        <input type="number" id="height" name="image_height" value="800" min="100">
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Create Template</button>
                                <a href="<?php echo ADMIN_URL; ?>/templates" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>

                    <?php 
                    // Handle form submission
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        if (!Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                            die('CSRF token validation failed');
                        }

                        // Upload image
                        if (!isset($_FILES['image'])) {
                            die('No image uploaded');
                        }

                        $uploadResult = FileHandler::uploadTemplateImage($_FILES['image']);
                        if (!$uploadResult['success']) {
                            echo '<div class="alert alert-error">' . htmlspecialchars($uploadResult['error']) . '</div>';
                        } else {
                            // Create template
                            $template = new Template();
                            $result = $template->create([
                                'name' => $_POST['name'],
                                'description' => $_POST['description'] ?? null,
                                'category_id' => !empty($_POST['category_id']) ? $_POST['category_id'] : null,
                                'image_path' => $uploadResult['path'],
                                'image_width' => $_POST['image_width'] ?? 1200,
                                'image_height' => $_POST['image_height'] ?? 800
                            ]);

                            if ($result['success']) {
                                redirect(ADMIN_URL . '/templates?message=created&id=' . $result['id']);
                            } else {
                                echo '<div class="alert alert-error">' . htmlspecialchars($result['error']) . '</div>';
                                FileHandler::deleteTemplateImage($uploadResult['path']);
                            }
                        }
                    }
                    ?>

                <?php elseif ($action === 'delete' && isset($_GET['id'])): ?>
                    <!-- Delete Confirmation -->
                    <?php 
                    $template = new Template($_GET['id']);
                    if (!$template->exists()) {
                        echo '<div class="alert alert-error">Template not found</div>';
                    } else {
                        $data = $template->getData();
                    ?>
                    <div class="confirmation-card">
                        <h2>Delete Template?</h2>
                        <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($data['name']); ?></strong>?</p>
                        <p class="warning">This action cannot be undone.</p>

                        <form method="POST" class="form-actions">
                            <input type="hidden" name="confirm" value="1">
                            <button type="submit" class="btn btn-danger">Delete Permanently</button>
                            <a href="<?php echo ADMIN_URL; ?>/templates" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                    <?php } ?>

                <?php else: ?>
                    <!-- Templates List -->
                    <div class="toolbar">
                        <div class="toolbar-left">
                            <a href="<?php echo ADMIN_URL; ?>/templates?action=create" class="btn btn-success">+ Create Template</a>
                        </div>
                        <div class="toolbar-right">
                            <select class="filter-select" onchange="location.href='<?php echo ADMIN_URL; ?>/templates' + (this.value ? '?category=' + this.value : '')">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $categoryFilter == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <?php if (!empty($templates)): ?>
                        <div class="templates-grid">
                            <?php foreach ($templates as $template): ?>
                                <?php $fieldCount = $db->count('template_fields', 'template_id = ?', [$template['id']]); ?>
                                <div class="template-card">
                                    <div class="template-image">
                                        <img src="<?php echo htmlspecialchars($template['image_path']); ?>" alt="<?php echo htmlspecialchars($template['name']); ?>">
                                    </div>
                                    <div class="template-content">
                                        <h3><?php echo htmlspecialchars($template['name']); ?></h3>
                                        <p class="template-desc"><?php echo truncateString(htmlspecialchars($template['description'] ?? ''), 80); ?></p>
                                        <div class="template-meta">
                                            <span class="badge badge-<?php echo $template['is_active'] ? 'active' : 'inactive'; ?>">
                                                <?php echo $template['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                            <span class="fields-count"><?php echo $fieldCount; ?> Fields</span>
                                        </div>
                                    </div>
                                    <div class="template-actions">
                                        <a href="<?php echo ADMIN_URL; ?>/fields-editor?template_id=<?php echo $template['id']; ?>" class="action-link edit">Edit Fields</a>
                                        <a href="<?php echo ADMIN_URL; ?>/templates?action=duplicate&id=<?php echo $template['id']; ?>" class="action-link duplicate">Duplicate</a>
                                        <a href="<?php echo ADMIN_URL; ?>/templates?action=delete&id=<?php echo $template['id']; ?>" class="action-link delete">Delete</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                            <div class="pagination">
                                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                    <a href="<?php echo ADMIN_URL; ?>/templates?page=<?php echo $i; ?>" 
                                       class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <p>No templates yet. <a href="<?php echo ADMIN_URL; ?>/templates?action=create">Create your first template</a></p>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </main>
        </div>
    </div>

    <style>
        .form-card, .confirmation-card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin-bottom: 2rem;
        }

        .form-header, .confirmation-card h2 {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .btn-back {
            color: #667eea;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-col {
            display: flex;
            flex-direction: column;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-primary {
            background-color: #667eea;
        }

        .btn-secondary {
            background-color: #cbd5e0;
            color: #2d3748;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: white;
            padding: 1rem;
            border-radius: 8px;
        }

        .filter-select {
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
        }

        .templates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .template-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s;
        }

        .template-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .template-image {
            height: 200px;
            overflow: hidden;
            background: #f7fafc;
        }

        .template-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .template-content {
            padding: 1.25rem;
        }

        .template-content h3 {
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .template-desc {
            color: #718096;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }

        .template-meta {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .fields-count {
            font-size: 0.8rem;
            padding: 0.25rem 0.75rem;
            background: #e6f3ff;
            color: #2c5aa0;
            border-radius: 20px;
        }

        .template-actions {
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 0.5rem;
        }

        .action-link {
            flex: 1;
            padding: 0.5rem;
            text-align: center;
            text-decoration: none;
            font-size: 0.85rem;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .action-link.edit {
            background: #e6f3ff;
            color: #2c5aa0;
        }

        .action-link.edit:hover {
            background: #2c5aa0;
            color: white;
        }

        .action-link.duplicate {
            background: #f0e6ff;
            color: #6b46c1;
        }

        .action-link.duplicate:hover {
            background: #6b46c1;
            color: white;
        }

        .action-link.delete {
            background: #ffe6e6;
            color: #a61e4d;
        }

        .action-link.delete:hover {
            background: #a61e4d;
            color: white;
        }

        .confirmation-card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
        }

        .confirmation-card p {
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .warning {
            color: #d69e2e;
            font-weight: 600;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .page-link {
            padding: 0.5rem 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            text-decoration: none;
            color: #667eea;
            transition: all 0.3s;
        }

        .page-link:hover {
            background: #f7fafc;
        }

        .page-link.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: #c3fae8;
            color: #087f5b;
            border-left: 4px solid #087f5b;
        }

        .alert-error {
            background: #ffe3e3;
            color: #a61e4d;
            border-left: 4px solid #a61e4d;
        }
    </style>

    <script src="<?php echo BASE_URL; ?>/admin/js/common.js"></script>
</body>
</html>
<?php exit; ?>
