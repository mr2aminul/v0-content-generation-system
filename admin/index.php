<?php
/**
 * Admin Dashboard
 */

$db = Database::getInstance();

// Get statistics
$totalTemplates = $db->count('templates');
$totalCategories = $db->count('template_categories');
$totalGenerated = $db->count('generated_content');
$totalFields = $db->count('template_fields');

// Get recent templates
$recentTemplates = $db->fetchAll(
    "SELECT * FROM templates ORDER BY created_at DESC LIMIT 5"
);

// Get recent generations
$recentGenerations = $db->fetchAll(
    "SELECT g.*, t.name as template_name FROM generated_content g 
     LEFT JOIN templates t ON g.template_id = t.id 
     ORDER BY g.generated_at DESC LIMIT 5"
);

// Get storage info
$generatedSize = FileHandler::getDirectorySize(GENERATED_PATH);
$uploadSize = FileHandler::getDirectorySize(UPLOADS_PATH);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo pageTitle('Admin Dashboard'); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/admin/css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include 'layout/header.php'; ?>
        
        <div class="admin-content">
            <?php include 'layout/sidebar.php'; ?>
            
            <main class="admin-main">
                <div class="page-header">
                    <h1>Dashboard</h1>
                    <p>Welcome to your content generation system</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon templates">
                            <span>📋</span>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $totalTemplates; ?></div>
                            <div class="stat-label">Templates</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon categories">
                            <span>📂</span>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $totalCategories; ?></div>
                            <div class="stat-label">Categories</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon generated">
                            <span>✨</span>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $totalGenerated; ?></div>
                            <div class="stat-label">Generated</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon fields">
                            <span>🎯</span>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo $totalFields; ?></div>
                            <div class="stat-label">Fields Total</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-grid">
                    <div class="dashboard-section">
                        <div class="section-header">
                            <h2>Recent Templates</h2>
                            <a href="<?php echo ADMIN_URL; ?>/templates" class="link-btn">View All</a>
                        </div>
                        <div class="section-content">
                            <?php if (!empty($recentTemplates)): ?>
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Status</th>
                                            <th>Fields</th>
                                            <th>Created</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentTemplates as $template): ?>
                                            <?php $fieldCount = $db->count('template_fields', 'template_id = ?', [$template['id']]); ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($template['name']); ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge badge-<?php echo $template['is_active'] ? 'active' : 'inactive'; ?>">
                                                        <?php echo $template['is_active'] ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $fieldCount; ?></td>
                                                <td><?php echo formatDate($template['created_at'], 'M d, Y'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <div class="empty-state">
                                    <p>No templates yet. <a href="<?php echo ADMIN_URL; ?>/templates">Create one</a></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="dashboard-section">
                        <div class="section-header">
                            <h2>Recent Generations</h2>
                            <a href="#" class="link-btn">View All</a>
                        </div>
                        <div class="section-content">
                            <?php if (!empty($recentGenerations)): ?>
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Guest</th>
                                            <th>Template</th>
                                            <th>Generated</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentGenerations as $gen): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($gen['guest_name'] ?? 'Guest'); ?></td>
                                                <td><?php echo htmlspecialchars($gen['template_name'] ?? 'Unknown'); ?></td>
                                                <td><?php echo timeAgo($gen['generated_at']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <div class="empty-state">
                                    <p>No generated content yet.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="dashboard-grid">
                    <div class="dashboard-section">
                        <div class="section-header">
                            <h2>Quick Actions</h2>
                        </div>
                        <div class="section-content">
                            <div class="action-buttons">
                                <a href="<?php echo ADMIN_URL; ?>/templates" class="action-btn primary">
                                    <span>📋</span> Manage Templates
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>/templates?action=create" class="action-btn success">
                                    <span>➕</span> Create Template
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>/categories" class="action-btn">
                                    <span>📂</span> Manage Categories
                                </a>
                                <a href="#" class="action-btn">
                                    <span>📊</span> View Analytics
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-section">
                        <div class="section-header">
                            <h2>Storage</h2>
                        </div>
                        <div class="section-content">
                            <div class="storage-info">
                                <div class="storage-item">
                                    <div class="storage-label">Total Upload Storage</div>
                                    <div class="storage-value"><?php echo FileHandler::formatFileSize($uploadSize); ?></div>
                                </div>
                                <div class="storage-item">
                                    <div class="storage-label">Generated Images</div>
                                    <div class="storage-value"><?php echo FileHandler::formatFileSize($generatedSize); ?></div>
                                </div>
                                <button class="btn btn-small" onclick="cleanupOldImages()">Cleanup Old Files</button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="<?php echo BASE_URL; ?>/admin/js/common.js"></script>
    <script>
        function cleanupOldImages() {
            if (confirm('This will delete generated images older than 7 days. Continue?')) {
                // Make API call to cleanup
                console.log('Cleanup initiated');
            }
        }
    </script>
</body>
</html>
<?php exit; ?>
