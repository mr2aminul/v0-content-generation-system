# Quick Start Guide - Content Generation System

## 1-Minute Setup

### Start the Server
```bash
# Navigate to project directory
cd /path/to/project

# Start PHP server
php -S localhost:8000

# Run setup (one-time)
php setup.php
```

### Access the Application
- **Admin Panel**: http://localhost:8000/admin/login
- **Public Page**: http://localhost:8000/

**Default Admin Password**: `admin`

---

## First Time Use

### Step 1: Login to Admin Panel
1. Go to http://localhost:8000/admin/login
2. Enter password: `admin`
3. **Important**: Change this password immediately!

### Step 2: Create a Category (Optional)
1. Click "Categories" in left menu
2. Enter category name (e.g., "Certificates")
3. Click "Create Category"

### Step 3: Create a Template
1. Click "Templates" → "Create Template"
2. Give it a name (e.g., "Certificate of Achievement")
3. Upload a background image (JPG/PNG, max 5MB)
4. Set image dimensions (e.g., 1200x800)
5. Assign to category
6. Click "Create Template"

### Step 4: Add Fields to Template
1. Go back to Templates list
2. Click "Edit Fields" on your new template
3. Fields editor opens showing your template image
4. **Current limitation**: Drag-drop not yet enabled
   - Will need to manually configure field positions in next release
5. Add fields with these properties:
   - Field name (e.g., "Recipient Name")
   - Field type (Text, Email, Number, Date, etc.)
   - Position (X, Y coordinates on image)
   - Size (Width, Height)
   - Styling (Font, Color, Size, Shadow, etc.)

### Step 5: Test Generation
1. Go to public homepage: http://localhost:8000/
2. Browse templates or filter by category
3. Click "Generate" on your template
4. Fill in the form with test data
5. Click "Generate Content"
6. Preview appears on right side
7. Download as PNG or JPEG

---

## Key Features to Explore

### Admin Panel
- **Dashboard**: View statistics and recent activity
- **Templates**: Manage all templates (create, edit, delete, duplicate)
- **Categories**: Organize templates into groups
- **Field Editor**: Configure field positioning and styling

### Public Interface
- **Template Selection**: Browse all active templates
- **Category Filtering**: Filter templates by category
- **Guest Info**: Save your name, email, designation, company
- **Form Generation**: Dynamically generated forms per template
- **Preview & Download**: Preview before downloading

---

## Configuration

### Change Admin Password
Edit `/config/constants.php`:
```php
// Line ~18
define('ADMIN_PASSWORD_HASH', password_hash('your-new-password', PASSWORD_BCRYPT));
```

### Adjust Upload Limits
Edit `/config/constants.php`:
```php
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
```

### Customize Font Families
Edit `/config/constants.php`:
```php
define('FONT_FAMILIES', [
    'Arial' => 'Arial',
    'Your Font' => 'YourFont',
]);
```

---

## Common Tasks

### Upload a Template Image
1. Admin → Templates → Create Template
2. Click "Choose File"
3. Select image (JPG/PNG/WebP, max 5MB)
4. Image dimensions auto-detected
5. Click "Create Template"

### Configure a Field
1. Admin → Templates → Select Template → Edit Fields
2. Click field in editor
3. Properties panel appears on right
4. Modify:
   - Font family, size, weight, style
   - Text color, background color
   - Border, shadow, opacity, rotation
   - Validation rules
5. Changes auto-save

### Generate Content
1. Public homepage
2. Select template
3. Fill form (validation happens on submit)
4. Preview appears
5. Download in your preferred format

### Export Generated Image
1. After generating content
2. Click "Download PNG" or "Download JPEG"
3. Save to your computer

---

## File Structure Explained

```
├── /admin              # Admin panel files
│   ├── index.php       # Dashboard
│   ├── templates.php   # Template management
│   ├── categories.php  # Category management
│   └── fields-editor.php  # Field configuration
│
├── /public             # Guest/public interface
│   ├── index.php       # Homepage
│   ├── generate.php    # Generation form
│   └── download.php    # Image download
│
├── /core               # System classes
│   ├── Database.php    # Database operations
│   ├── Template.php    # Template logic
│   ├── Field.php       # Field logic
│   └── ImageGenerator.php  # Image processing
│
├── /storage            # Runtime data
│   ├── /db             # SQLite database
│   └── /uploads        # User uploads & generated images
│
├── /config             # Configuration files
│   ├── config.php      # Main config
│   └── constants.php   # App constants
│
└── index.php           # Entry point (router)
```

---

## Troubleshooting

### Can't Login
- Check caps lock
- Default password is `admin` (no spaces)
- Password is case-sensitive

### Upload Fails
- Check file is JPG/PNG/WebP
- File size under 5MB
- Image is valid (not corrupted)

### Image Not Generated
- All required fields must be filled (marked with *)
- Email fields must be valid format
- Check browser console for errors

### Fields Editor Doesn't Load
- Wait 2-3 seconds for page to load
- Refresh browser
- Check template has valid image

---

## Workflow Example

### Complete Scenario: Create a Certificate

**1. Prepare**
- Create certificate background image (1200x800px, PNG/JPG)
- Plan field positions (name, date, company, signature)

**2. Admin Setup**
- Create "Certificates" category
- Create "Employee Certificate" template
- Upload certificate image
- Add fields:
  - "Employee Name" (Text)
  - "Award" (Text)
  - "Date" (Date)
  - "Manager Name" (Text)

**3. Configure Styling**
- Set large font for employee name (48px, bold)
- Set normal font for other fields (24px)
- Use gold color (#FFD700) for award
- Add shadow to employee name
- Center-align all text

**4. Test**
- Go to public homepage
- Select "Employee Certificate"
- Fill form with test data
- Generate and verify preview
- Download PNG

**5. Share**
- Template is now live
- Share public URL with users
- Users can generate their own certificates

---

## Tips & Tricks

### Best Template Image Sizes
- **Certificates**: 1200x800px
- **ID Cards**: 900x600px
- **Social Media**: 1200x628px
- **Posters**: 1080x1350px

### Recommended Fonts
- Professional: Arial, Times New Roman, Georgia
- Modern: Helvetica, Verdana, Trebuchet
- Monospace: Courier for codes

### Color Combinations
- **Professional**: Black text + white background
- **Modern**: Dark blue text + light gray background
- **Creative**: Dark color text + light accent background

### Field Positioning Tips
- Use X, Y coordinates (pixels from top-left)
- Allow padding around edges (50px minimum)
- Group related fields together
- Maintain visual hierarchy

---

## Getting Help

### Check Documentation
- **README.md** - Complete guide
- **IMPLEMENTATION_STATUS.md** - Feature list
- **This file** - Quick reference

### Browser Console
- Press F12 or right-click → Inspect
- Check Console tab for JavaScript errors
- Check Network tab for API issues

### Database
- SQLite database is at `/storage/db/app.db`
- Can be viewed with SQLite Browser
- Contains all templates, fields, and generation logs

---

## What's Next?

### Enhance Your Instance
1. Add more templates
2. Customize styling per template
3. Set up categories
4. Test all field types
5. Configure validation rules

### Explore Advanced Features
- **Batch Generation**: Generate multiple images in sequence
- **Analytics**: View generation statistics
- **API**: Build custom integrations
- **Import/Export**: Backup and share templates

### Production Deployment
1. Change admin password
2. Configure HTTPS
3. Set up database backups
4. Configure file cleanup
5. Monitor storage usage

---

## Need More?

- See **README.md** for detailed documentation
- See **IMPLEMENTATION_STATUS.md** for complete feature list
- Review code comments for implementation details
- Check `/config/constants.php` for configuration options

---

**You're all set! Start creating amazing content templates! 🚀**
