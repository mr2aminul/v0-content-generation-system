<?php
/**
 * Public Generate Page - Form and Generation
 */

$templateId = $_GET['template_id'] ?? null;

if (!$templateId) {
    redirect(PUBLIC_URL);
}

$template = new Template($templateId);
if (!$template->exists()) {
    die('Template not found');
}

$templateData = $template->getWithFields();
$fields = $templateData['fields'];

if (empty($fields)) {
    die('Template has no fields configured');
}

$formSubmitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$formValues = [];
$formErrors = [];
$generatedImagePath = null;

// Process form submission
if ($formSubmitted) {
    // Collect form values
    foreach ($fields as $field) {
        $key = $field['field_key'];
        $formValues[$key] = $_POST[$key] ?? '';
    }

    // Validate and generate
    try {
        $generator = new ImageGenerator($templateId);
        $generator->setValues($formValues);

        // Validate all fields
        $errors = $generator->validateAll();

        if (empty($errors)) {
            // Generate image
            $result = $generator->generate();

            if ($result['success']) {
                $generatedImagePath = $result['image_path'];

                // Log generation
                $db = Database::getInstance();
                $db->insert('generated_content', [
                    'template_id' => $templateId,
                    'guest_name' => $_COOKIE['guest_name'] ?? '',
                    'guest_email' => $_COOKIE['guest_email'] ?? '',
                    'guest_designation' => $_COOKIE['guest_designation'] ?? '',
                    'guest_company' => $_COOKIE['guest_company'] ?? '',
                    'additional_fields' => json_encode($formValues),
                    'image_path' => $generatedImagePath,
                    'ip_address' => Security::getClientIp()
                ]);
            } else {
                $formErrors['general'] = $result['error'];
            }
        } else {
            $formErrors = $errors;
        }
    } catch (Exception $e) {
        $formErrors['general'] = $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo pageTitle('Generate - ' . htmlspecialchars($templateData['name'])); ?></title>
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

        .generate-container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .page-header h1 {
            font-size: 2rem;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Form Section */
        .form-section {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }

        .form-section h2 {
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            color: #2d3748;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2d3748;
            font-size: 0.9rem;
        }

        .required {
            color: #f56565;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        input[type="date"],
        textarea,
        select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 1rem;
            font-family: inherit;
            transition: border-color 0.3s;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-error {
            color: #f56565;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #667eea;
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            background: #764ba2;
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #2d3748;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
        }

        /* Preview Section */
        .preview-section {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            text-align: center;
        }

        .preview-section h2 {
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            color: #2d3748;
        }

        .preview-placeholder {
            background: #f7fafc;
            border: 2px dashed #cbd5e0;
            border-radius: 8px;
            padding: 3rem;
            color: #718096;
            margin-bottom: 1.5rem;
        }

        .preview-image {
            max-width: 100%;
            max-height: 600px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            margin-bottom: 1.5rem;
        }

        .download-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn-download {
            padding: 0.75rem 1.5rem;
            background: #48bb78;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-download:hover {
            background: #38a169;
        }

        .btn-generate-another {
            padding: 0.75rem 1.5rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-generate-another:hover {
            background: #764ba2;
        }

        /* Alert Styles */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }

        .alert-error {
            background: #ffe3e3;
            color: #a61e4d;
            border-left: 4px solid #a61e4d;
        }

        .alert-success {
            background: #c3fae8;
            color: #087f5b;
            border-left: 4px solid #087f5b;
        }

        /* Help Text */
        .help-text {
            font-size: 0.85rem;
            color: #718096;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="generate-container">
        <div class="page-header">
            <a href="<?php echo PUBLIC_URL; ?>">← Back to Templates</a>
            <h1><?php echo htmlspecialchars($templateData['name']); ?></h1>
            <p><?php echo htmlspecialchars($templateData['description'] ?? ''); ?></p>
        </div>

        <div class="content-grid">
            <!-- Form Section -->
            <div class="form-section">
                <h2>Enter Your Information</h2>

                <?php if (isset($formErrors['general'])): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($formErrors['general']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="generateForm">
                    <?php foreach ($fields as $field): ?>
                        <div class="form-group">
                            <label for="<?php echo htmlspecialchars($field['field_key']); ?>">
                                <?php echo htmlspecialchars($field['field_name']); ?>
                                <?php if ($field['is_required']): ?>
                                    <span class="required">*</span>
                                <?php endif; ?>
                            </label>

                            <?php if ($field['field_type'] === 'textarea'): ?>
                                <textarea 
                                    id="<?php echo htmlspecialchars($field['field_key']); ?>"
                                    name="<?php echo htmlspecialchars($field['field_key']); ?>"
                                    placeholder="<?php echo htmlspecialchars($field['placeholder'] ?? ''); ?>"
                                    <?php echo $field['is_required'] ? 'required' : ''; ?>
                                ><?php echo htmlspecialchars($formValues[$field['field_key']] ?? ''); ?></textarea>
                            <?php elseif ($field['field_type'] === 'select'): ?>
                                <select 
                                    id="<?php echo htmlspecialchars($field['field_key']); ?>"
                                    name="<?php echo htmlspecialchars($field['field_key']); ?>"
                                    <?php echo $field['is_required'] ? 'required' : ''; ?>
                                >
                                    <option value="">-- Select --</option>
                                    <!-- Add option values from field config -->
                                </select>
                            <?php else: ?>
                                <input 
                                    type="<?php echo htmlspecialchars($field['field_type']); ?>"
                                    id="<?php echo htmlspecialchars($field['field_key']); ?>"
                                    name="<?php echo htmlspecialchars($field['field_key']); ?>"
                                    placeholder="<?php echo htmlspecialchars($field['placeholder'] ?? ''); ?>"
                                    value="<?php echo htmlspecialchars($formValues[$field['field_key']] ?? ''); ?>"
                                    <?php echo $field['is_required'] ? 'required' : ''; ?>
                                    <?php if ($field['max_length']): ?>
                                        maxlength="<?php echo $field['max_length']; ?>"
                                    <?php endif; ?>
                                >
                            <?php endif; ?>

                            <?php if (isset($formErrors[$field['field_key']])): ?>
                                <div class="form-error">
                                    <?php echo htmlspecialchars($formErrors[$field['field_key']]); ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($field['validation_message']): ?>
                                <div class="help-text">
                                    <?php echo htmlspecialchars($field['validation_message']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Generate Content</button>
                        <a href="<?php echo PUBLIC_URL; ?>" class="btn btn-secondary">Back</a>
                    </div>
                </form>
            </div>

            <!-- Preview Section -->
            <div class="preview-section">
                <h2>Preview</h2>

                <?php if ($generatedImagePath): ?>
                    <div class="alert alert-success">
                        Content generated successfully!
                    </div>

                    <img src="<?php echo htmlspecialchars($generatedImagePath); ?>" alt="Generated Image" class="preview-image">

                    <div class="download-options">
                        <a href="<?php echo PUBLIC_URL; ?>/download?image_path=<?php echo urlencode($generatedImagePath); ?>&format=png" class="btn-download">
                            Download PNG
                        </a>
                        <a href="<?php echo PUBLIC_URL; ?>/download?image_path=<?php echo urlencode($generatedImagePath); ?>&format=jpg" class="btn-download">
                            Download JPEG
                        </a>
                    </div>

                    <button type="button" class="btn-generate-another" onclick="location.href='<?php echo PUBLIC_URL; ?>/generate?template_id=<?php echo $templateId; ?>'">
                        Generate Another
                    </button>
                <?php else: ?>
                    <div class="preview-placeholder">
                        <p>Fill in your information and click "Generate Content" to see your result here</p>
                    </div>
                    <div style="color: #718096; font-size: 0.9rem;">
                        <p>Your generated content will appear here with all your custom information overlaid on the template image.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="<?php echo BASE_URL; ?>/public/js/common.js"></script>
</body>
</html>
<?php exit; ?>
