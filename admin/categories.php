<?php
/**
 * Categories Management
 */

$db = Database::getInstance();

// Handle form submission (add new category)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['edit'])) {
    if (!Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }

    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';

    if (empty($name)) {
        $error = 'Category name is required';
    } else {
        // Check if name already exists
        $existing = $db->fetchOne("SELECT id FROM template_categories WHERE name = ?", [$name]);
        
        if ($existing) {
            $error = 'Category name already exists';
        } else {
            $id = $db->insert('template_categories', [
                'name' => $name,
                'description' => $description,
                'position' => $db->count('template_categories')
            ]);

            if ($id) {
                Security::logActivity('category_created', ['category_id' => $id, 'name' => $name]);
                redirect(ADMIN_URL . '/categories?message=created');
            } else {
                $error = 'Failed to create category';
            }
        }
    }
}

// Handle delete
if (isset($_POST['delete_id'])) {
    if (!Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die('CSRF token validation failed');
    }

    $catId = $_POST['delete_id'];
    
    // Move templates to uncategorized
    $db->update('templates', ['category_id' => null], 'category_id = ?', [$catId]);
    
    // Delete category
    $db->delete('template_categories', 'id = ?', [$catId]);
    
    Security::logActivity('category_deleted', ['category_id' => $catId]);
    redirect(ADMIN_URL . '/categories?message=deleted');
}

// Get all categories
$categories = $db->fetchAll("SELECT * FROM template_categories ORDER BY position ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo pageTitle('Categories'); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/admin/css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'layout/header.php'; ?>
        
        <div class="admin-content">
            <?php include 'layout/sidebar.php'; ?>
            
            <main class="admin-main">
                <div class="page-header">
                    <h1>Categories</h1>
                    <p>Organize your templates with categories</p>
                </div>

                <?php if (isset($_GET['message'])): ?>
                    <div class="alert alert-success">
                        <?php 
                            $msg = $_GET['message'];
                            echo match($msg) {
                                'created' => 'Category created successfully',
                                'deleted' => 'Category deleted successfully',
                                default => 'Operation completed'
                            };
                        ?>
                    </div>
                <?php endif; ?>

                <div class="categories-container">
                    <div class="form-card">
                        <h2>Add New Category</h2>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form method="POST" class="category-form">
                            <?php echo csrfToken(); ?>

                            <div class="form-group">
                                <label for="name">Category Name *</label>
                                <input type="text" id="name" name="name" required placeholder="e.g., Certificates, ID Cards">
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" placeholder="What is this category for?" rows="3"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Create Category</button>
                        </form>
                    </div>

                    <div class="categories-list">
                        <h2>Existing Categories</h2>

                        <?php if (!empty($categories)): ?>
                            <div class="category-cards">
                                <?php foreach ($categories as $category): ?>
                                    <?php $templateCount = $db->count('templates', 'category_id = ?', [$category['id']]); ?>
                                    <div class="category-card">
                                        <div class="category-info">
                                            <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                                            <p><?php echo htmlspecialchars($category['description'] ?? ''); ?></p>
                                            <div class="category-count">
                                                <?php echo $templateCount; ?> template<?php echo $templateCount !== 1 ? 's' : ''; ?>
                                            </div>
                                        </div>
                                        <div class="category-actions">
                                            <form method="POST" style="display: inline;">
                                                <?php echo csrfToken(); ?>
                                                <input type="hidden" name="delete_id" value="<?php echo $category['id']; ?>">
                                                <button type="submit" class="btn-delete" onclick="return confirm('Delete this category? Templates will be uncategorized.')">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <p>No categories yet. Create one above to organize your templates.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <style>
        .categories-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 1024px) {
            .categories-container {
                grid-template-columns: 1fr;
            }
        }

        .form-card, .categories-list {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-card h2, .categories-list h2 {
            margin-bottom: 1.5rem;
            font-size: 1.25rem;
        }

        .category-form .form-group {
            margin-bottom: 1.5rem;
        }

        .category-cards {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .category-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            background: #f7fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
        }

        .category-card:hover {
            border-color: #667eea;
            background: #f0f5ff;
        }

        .category-info h3 {
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .category-info p {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }

        .category-count {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: #e6f3ff;
            color: #2c5aa0;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .category-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-delete {
            padding: 0.5rem 1rem;
            background: #ffe3e3;
            color: #a61e4d;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .btn-delete:hover {
            background: #a61e4d;
            color: white;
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

        .btn-primary {
            background-color: #667eea;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: #764ba2;
        }
    </style>

    <script src="<?php echo BASE_URL; ?>/admin/js/common.js"></script>
</body>
</html>
<?php exit; ?>
