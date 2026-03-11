<?php
/**
 * Public Interface - Template Selection & Generation
 */

$db = Database::getInstance();

// Get all active templates with categories
$templates = $db->fetchAll(
    "SELECT * FROM templates WHERE is_active = 1 ORDER BY created_at DESC"
);

// Get categories
$categories = $db->fetchAll(
    "SELECT * FROM template_categories ORDER BY position ASC"
);

// Get guest info from session/cookies
$guestName = $_COOKIE['guest_name'] ?? '';
$guestEmail = $_COOKIE['guest_email'] ?? '';
$guestDesignation = $_COOKIE['guest_designation'] ?? '';
$guestCompany = $_COOKIE['guest_company'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo pageTitle('Generate Content'); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .public-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .public-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .public-header h1 {
            font-size: 2.5rem;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .public-header p {
            color: #718096;
            font-size: 1.1rem;
        }

        /* Guest Info Panel */
        .guest-panel {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }

        .guest-panel h2 {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            color: #2d3748;
        }

        .guest-info-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d3748;
            font-size: 0.9rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            padding: 0.75rem;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .save-guest-info {
            padding: 0.75rem 1.5rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .save-guest-info:hover {
            background: #764ba2;
        }

        /* Category Tabs */
        .category-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .category-tab {
            padding: 0.75rem 1.5rem;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            color: #2d3748;
        }

        .category-tab:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .category-tab.active {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }

        /* Templates Grid */
        .templates-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .template-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            transition: all 0.3s;
            cursor: pointer;
        }

        .template-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .template-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .template-info {
            padding: 1.5rem;
        }

        .template-info h3 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }

        .template-info p {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .template-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .field-count {
            font-size: 0.85rem;
            color: #667eea;
            font-weight: 600;
        }

        .btn-select {
            padding: 0.75rem 1.5rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-select:hover {
            background: #764ba2;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 10px;
            color: #718096;
        }

        .empty-state p {
            font-size: 1.1rem;
        }

        /* Footer */
        .public-footer {
            text-align: center;
            color: #718096;
            padding-top: 2rem;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 768px) {
            .public-header h1 {
                font-size: 1.75rem;
            }

            .templates-grid {
                grid-template-columns: 1fr;
            }

            .guest-info-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="public-container">
        <div class="public-header">
            <h1><?php echo APP_NAME; ?></h1>
            <p>Generate custom content from our templates</p>
        </div>

        <!-- Guest Info Panel -->
        <div class="guest-panel">
            <h2>Your Information</h2>
            <form class="guest-info-form" id="guestInfoForm">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Your name" value="<?php echo htmlspecialchars($guestName); ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="your@email.com" value="<?php echo htmlspecialchars($guestEmail); ?>">
                </div>
                <div class="form-group">
                    <label for="designation">Designation</label>
                    <input type="text" id="designation" name="designation" placeholder="Your position" value="<?php echo htmlspecialchars($guestDesignation); ?>">
                </div>
                <div class="form-group">
                    <label for="company">Company</label>
                    <input type="text" id="company" name="company" placeholder="Your company" value="<?php echo htmlspecialchars($guestCompany); ?>">
                </div>
                <button type="button" class="save-guest-info" onclick="saveGuestInfo()">Save Information</button>
            </form>
        </div>

        <!-- Category Filters -->
        <?php if (!empty($categories)): ?>
            <div class="category-tabs">
                <button class="category-tab active" onclick="filterByCategory(0)">All</button>
                <?php foreach ($categories as $category): ?>
                    <button class="category-tab" onclick="filterByCategory(<?php echo $category['id']; ?>)">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Templates Grid -->
        <div class="templates-grid" id="templatesGrid">
            <?php if (!empty($templates)): ?>
                <?php foreach ($templates as $template): ?>
                    <?php 
                    $fieldCount = $db->count('template_fields', 'template_id = ? AND is_active = 1', [$template['id']]);
                    $hiddenClass = 'hidden';
                    if ($template['category_id'] === null || $template['category_id'] === '0') {
                        // Will be shown for "All"
                    }
                    ?>
                    <div class="template-card" data-category="<?php echo $template['category_id'] ?? 0; ?>">
                        <img src="<?php echo htmlspecialchars($template['image_path']); ?>" alt="<?php echo htmlspecialchars($template['name']); ?>" class="template-image">
                        <div class="template-info">
                            <h3><?php echo htmlspecialchars($template['name']); ?></h3>
                            <p><?php echo truncateString(htmlspecialchars($template['description'] ?? ''), 80); ?></p>
                            <div class="template-footer">
                                <span class="field-count"><?php echo $fieldCount; ?> Fields</span>
                                <a href="<?php echo PUBLIC_URL; ?>/generate?template_id=<?php echo $template['id']; ?>" class="btn-select">Generate</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>No templates available yet. Please check back soon!</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="public-footer">
            <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
        </div>
    </div>

    <script>
        // Save guest info to cookies
        function saveGuestInfo() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const designation = document.getElementById('designation').value;
            const company = document.getElementById('company').value;

            // Set cookies (30 days expiry)
            const expiryDate = new Date();
            expiryDate.setTime(expiryDate.getTime() + (30 * 24 * 60 * 60 * 1000));
            const expires = "expires=" + expiryDate.toUTCString();

            document.cookie = "guest_name=" + encodeURIComponent(name) + ";path=/;" + expires;
            document.cookie = "guest_email=" + encodeURIComponent(email) + ";path=/;" + expires;
            document.cookie = "guest_designation=" + encodeURIComponent(designation) + ";path=/;" + expires;
            document.cookie = "guest_company=" + encodeURIComponent(company) + ";path=/;" + expires;

            alert('Information saved!');
        }

        // Filter templates by category
        function filterByCategory(categoryId) {
            const cards = document.querySelectorAll('.template-card');
            
            cards.forEach(card => {
                const cardCategory = parseInt(card.getAttribute('data-category')) || 0;
                
                if (categoryId === 0) {
                    card.style.display = 'block';
                } else {
                    card.style.display = cardCategory === categoryId ? 'block' : 'none';
                }
            });

            // Update active tab
            document.querySelectorAll('.category-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
<?php exit; ?>
