# Content Generation System - Enterprise Edition

A professional-grade, template-based content generation platform built with PHP and SQLite. Create beautiful templates with visual field editors and generate custom images with user-provided content.

## 🚀 Features

### Admin Panel
- **Dashboard**: Overview of templates, categories, and generation statistics
- **Template Management**: Create, edit, duplicate, and delete templates
- **Category System**: Organize templates into categories for better management
- **Visual Field Editor**: Drag-and-drop field positioning with real-time preview
- **Advanced Styling**: Full control over fonts, colors, shadows, opacity, rotation, and more
- **Field Validation**: Built-in and custom validation rules
- **Secure Authentication**: Password-protected admin access

### Guest Interface
- **Template Selection**: Browse and filter templates by category
- **Dynamic Form Generation**: Automatically generated forms based on template fields
- **Guest Information Persistence**: Save guest info for 30 days
- **Single & Bulk Generation**: Generate one or multiple images in sequence
- **Download Management**: Download as PNG/JPEG or ZIP archive

### Core System
- **Database**: SQLite3 with proper indexing and optimization
- **Image Processing**: PHP GD Library for fast image overlay rendering
- **Security**: CSRF protection, input sanitization, rate limiting
- **Audit Logging**: Track all admin actions and generations
- **Performance**: Optimized queries, caching, and batch processing

---

## 🔧 Quick Start

### Installation

1. **Ensure PHP 8.0+ is installed** with SQLite3 support
2. **No additional dependencies required** - pure PHP with SQLite
3. **Create necessary directories** (handled automatically):
   - `/storage/db` - Database files
   - `/storage/uploads` - Template images and generated content

### Configuration

Edit `/config/constants.php` to customize:

```php
// Change default admin password
define('ADMIN_PASSWORD_HASH', password_hash('your-password', PASSWORD_BCRYPT));

// Set file upload limits
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB

// Configure session timeout
define('ADMIN_SESSION_TIMEOUT', 7200); // 2 hours
```

### Running the Application

1. **Start PHP server**:
   ```bash
   php -S localhost:8000
   ```

2. **Access the application**:
   - Public: `http://localhost:8000/`
   - Admin: `http://localhost:8000/admin/login`
   - Default password: `admin` (change immediately in production!)

---

## 📋 Usage

### Admin Workflow

1. **Create Category** (Optional)
   - Go to `Admin → Categories`
   - Add category name and description
   - Organize templates by type

2. **Create Template**
   - Go to `Admin → Templates → Create Template`
   - Upload template background image
   - Set image dimensions (width × height)
   - Assign to category

3. **Add Fields** (Via Field Editor)
   - Select template to edit fields
   - Use visual editor to position fields on image
   - Configure field properties:
     - Text input type (text, email, number, date, etc.)
     - Styling (font, color, size, alignment)
     - Validation rules
     - Effects (shadow, opacity, rotation)

### Guest Workflow

1. **Select Template**
   - Browse templates on homepage
   - Filter by category
   - Click "Generate"

2. **Fill Form**
   - Enter required information
   - Information is validated before generation

3. **Generate & Download**
   - View generated image preview
   - Download as PNG or JPEG
   - Option to generate another immediately

---

## 🗄️ Database Schema

### Core Tables

- **templates**: Template definitions with image references
- **template_categories**: Category organization
- **template_fields**: Field configurations with styling and validation
- **generated_content**: Log of generated images with guest info
- **field_validation_rules**: Validation rule definitions
- **batch_generation_logs**: Track batch generation operations

### Accessing Database

SQLite database is stored at `/storage/db/app.db`. Use any SQLite browser to inspect/manage data.

---

## 🎨 Admin Panel Features

### Template Management
- **Create**: Upload image, configure dimensions
- **Edit**: Update template metadata
- **Duplicate**: Clone template with all fields
- **Delete**: Remove template with confirmation

### Field Editor (Advanced)
- **Positioning**: Drag fields precisely on image
- **Typography**: 
  - Font family selection
  - Size, weight, style adjustments
  - Letter spacing, line height control
  - Text transformation (uppercase, lowercase, capitalize)

- **Colors & Effects**:
  - Text color picker
  - Background color/transparency
  - Text shadow (blur, offset, color)
  - Border (width, style, color)
  - Opacity slider
  - Rotation control

- **Validation**:
  - Required/optional toggle
  - Email, numeric, URL validation
  - Min/max length constraints
  - Custom regex patterns
  - Error messages

### Dashboard
- Statistics cards (templates, categories, generations)
- Recent templates list
- Recent generations log
- Quick action buttons
- Storage usage information

---

## 🔐 Security Features

### Authentication & Authorization
- Password-protected admin panel
- Session-based access control
- Automatic session timeout
- Activity logging

### Data Protection
- Input sanitization
- SQL injection prevention (prepared statements)
- XSS protection (output escaping)
- CSRF token validation
- File upload validation
- Rate limiting

### File Security
- Secure filename generation
- Upload directory isolation
- MIME type validation
- File permissions (644)

---

## 🚀 Advanced Features

### Image Generation
- Real-time preview during field configuration
- Batch image generation with session tracking
- Image caching for performance
- Auto-cleanup of old files (configurable)

### Validation System
- Server-side validation
- Custom validation rules
- Error message customization
- Type-specific validation (email, phone, number, etc.)

### Logging & Analytics
- Admin action audit trail
- Generation activity log
- IP tracking
- Performance metrics

### Data Management
- Template versioning
- Field ordering and positioning
- Batch operations
- Data export capabilities

---

## 📁 Project Structure

```
/
├── /admin                    # Admin panel
│   ├── index.php            # Dashboard
│   ├── templates.php        # Template management
│   ├── categories.php       # Category management
│   ├── fields-editor.php    # Visual field editor
│   ├── login.php            # Admin login
│   ├── logout.php           # Logout handler
│   ├── layout/              # Layout templates
│   ├── css/                 # Admin styles
│   └── js/                  # Admin scripts
│
├── /public                   # Guest interface
│   ├── index.php            # Template selection
│   ├── generate.php         # Form & generation
│   └── download.php         # Download handler
│
├── /api                      # API endpoints
│   ├── templates.php        # Template API
│   ├── fields.php           # Field API
│   ├── generate-image.php   # Image generation
│   └── categories.php       # Category API
│
├── /core                     # Core system
│   ├── Database.php         # Database abstraction
│   ├── Template.php         # Template model
│   ├── Field.php            # Field model
│   ├── ImageGenerator.php   # Image processing
│   ├── FileHandler.php      # File operations
│   ├── Security.php         # Security utilities
│   ├── helpers.php          # Helper functions
│   └── Constants.php        # Constants
│
├── /config                   # Configuration
│   ├── config.php           # Main config
│   ├── database.php         # Database config
│   └── constants.php        # App constants
│
├── /storage                  # File storage
│   ├── /db                  # SQLite database
│   ├── /uploads             # Uploaded files
│   │   ├── /templates       # Template images
│   │   └── /generated       # Generated images
│   └── /logs                # Log files
│
├── index.php                # Main entry point / router
├── .htaccess                # URL rewriting
└── README.md                # This file
```

---

## 🛠️ API Endpoints

### Template APIs
- `POST /api/templates` - Create template
- `GET /api/templates` - List templates
- `GET /api/templates/{id}` - Get template
- `PUT /api/templates/{id}` - Update template
- `DELETE /api/templates/{id}` - Delete template

### Field APIs
- `POST /api/fields` - Create field
- `PUT /api/fields/{id}` - Update field
- `DELETE /api/fields/{id}` - Delete field
- `GET /api/fields?template_id={id}` - Get template fields

### Generation APIs
- `POST /api/generate-image` - Generate image
- `GET /api/generate-image/{id}` - Get generated image

### Category APIs
- `POST /api/categories` - Create category
- `GET /api/categories` - List categories
- `PUT /api/categories/{id}` - Update category
- `DELETE /api/categories/{id}` - Delete category

---

## ⚙️ Configuration & Customization

### Environment Variables
```php
// In config/constants.php
APP_ENVIRONMENT = 'production' // or 'development'
APP_DEBUG = false              // Set to true for development
SESSION_TIMEOUT = 3600         // 1 hour
ADMIN_SESSION_TIMEOUT = 7200   // 2 hours
GENERATED_IMAGE_TTL = 86400    // 24 hours
```

### Customizing Fonts
Edit the `FONT_FAMILIES` constant in `/config/constants.php`:

```php
define('FONT_FAMILIES', [
    'Arial' => 'Arial',
    'Custom Font' => 'CustomFont',
    // Add more fonts...
]);
```

### Image Quality & Format
Modify `IMAGE_QUALITY` in `/config/constants.php` (0-100):
```php
define('IMAGE_QUALITY', 90); // 90% quality
```

---

## 🐛 Troubleshooting

### Database Issues
- Ensure `/storage/db` directory exists and is writable
- Check PHP SQLite3 extension is enabled: `php -m | grep -i sqlite`

### Image Upload Issues
- Verify `/storage/uploads/templates` directory exists
- Check file permissions (755 for directories, 644 for files)
- Ensure GD library is installed: `php -m | grep -i gd`

### Admin Login Issues
- Default password is `admin` (change in config)
- Check session cookies are enabled in browser
- Verify `/storage` directory is writable

### Generation Issues
- Check image file is valid and readable
- Ensure temporary directory is writable
- Verify GD library supports image format

---

## 📊 Performance Tips

1. **Database Optimization**
   - Regularly vacuum database: `VACUUM;`
   - Index frequently queried columns

2. **Image Processing**
   - Optimize template images (compress, right size)
   - Use JPEG for photos, PNG for graphics
   - Set appropriate quality level

3. **Caching**
   - Enable browser caching headers
   - Cache generated images (24 hours default)
   - Clean up old files regularly

4. **Scaling**
   - Consider queue system for batch operations
   - Implement Redis for session storage
   - Use CDN for static assets

---

## 🔄 Future Enhancements

- [ ] Multi-user admin system with roles
- [ ] Template versioning & rollback
- [ ] Advanced image filters (blur, brightness, contrast)
- [ ] Video template support
- [ ] Webhook integrations
- [ ] REST API with API keys
- [ ] Template marketplace
- [ ] Collaborative editing
- [ ] Real-time preview
- [ ] Custom fonts upload

---

## 📝 License

This project is proprietary software. All rights reserved.

---

## 💡 Support

For issues or questions, check the documentation or create detailed bug reports with:
- PHP version
- Steps to reproduce
- Error messages
- Database state (if applicable)

---

## 🎯 Next Steps

1. **Change admin password immediately**
2. **Configure field types** as needed
3. **Create categories** for organization
4. **Upload template images**
5. **Design fields** with visual editor
6. **Test generation** before going live

---

**Happy template creating! 🎉**
