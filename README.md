# News CMS - Content Management System

A modern, responsive News Content Management System built with PHP and MySQL. This CMS provides a complete solution for managing and publishing news articles with a clean, professional interface for both administrators and visitors.

## 🛠️ Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5.1.3
- **Icons**: Bootstrap Icons
- **Security**: PDO, password_hash(), CSRF protection
- **Server**: Apache/Nginx compatible

## 📋 Project Overview

The News CMS is a complete content management solution designed for news websites, blogs, and content publishers. It features a secure admin panel for content management and a responsive public interface for readers.

### Key Components:
- **Admin Panel**: Secure dashboard for content management
- **Public Website**: Responsive frontend for article display
- **Database**: Structured MySQL database for content storage
- **File Management**: Image upload and management system

## ✨ Key Features

### 🔐 Security Features
- **Secure Authentication**: Password hashing with bcrypt
- **SQL Injection Protection**: PDO prepared statements
- **XSS Prevention**: Input sanitization and output encoding
- **CSRF Protection**: Token-based form security
- **Session Management**: Secure session handling with timeouts
- **File Upload Security**: Type and size validation

### 📝 Content Management
- **Article CRUD**: Create, Read, Update, Delete articles
- **Rich Content**: Support for titles, summaries, and full content
- **Image Upload**: Featured image management
- **Draft System**: Save articles as drafts before publishing
- **Status Management**: Publish/unpublish articles
- **Author Attribution**: Track article authors

### 🎨 User Interface
- **Responsive Design**: Mobile-first approach
- **Modern UI**: Clean, professional Bootstrap design
- **Admin Dashboard**: Statistics and quick actions
- **Pagination**: Efficient article browsing
- **SEO Friendly**: Meta tags and Open Graph support

### 📊 Admin Features
- **Dashboard**: Overview of articles and statistics
- **Article Management**: Full CRUD operations
- **User Management**: Admin user system
- **File Management**: Image upload and organization
- **Search & Filter**: Find articles quickly

## 👥 User Roles

### 🔑 Administrator
- **Full Access**: Complete control over the system
- **Content Management**: Create, edit, delete articles
- **User Management**: Manage admin accounts
- **System Settings**: Configure site parameters
- **File Management**: Upload and manage images

### 👤 Public User (Visitor)
- **Read Access**: Browse and read published articles
- **Search**: Find articles by content
- **Share**: Share articles via social media
- **Responsive View**: Access on any device

## 📁 Project Structure

```
news-cms/
├── 📂 admin/                    # Admin panel
│   ├── index.php               # Dashboard
│   ├── login.php               # Authentication
│   ├── add_news.php            # Create articles
│   ├── edit_news.php           # Edit articles
│   ├── manage_news.php         # Article management
│   ├── delete_news.php         # Delete handler
│   └── logout.php              # Logout handler
├── 📂 public/                   # Public website
│   ├── index.php               # Homepage
│   └── article.php             # Article view
├── 📂 includes/                 # Core files
│   ├── config.php              # Configuration
│   ├── database.php            # Database class
│   ├── auth.php                # Authentication
│   ├── functions.php           # Utilities
│   ├── admin_header.php        # Admin header
│   ├── admin_sidebar.php       # Admin sidebar
│   └── admin_footer.php        # Admin footer
├── 📂 assets/                   # Static assets
│   ├── css/                    # Stylesheets
│   │   ├── public.css          # Public styles
│   │   └── admin.css           # Admin styles
│   └── uploads/                # User uploads
├── 📂 sql/                      # Database
│   └── setup.sql               # Database schema
├── index.php                   # Root redirect
└── README.md                   # Documentation
```

## 🚀 Setup Instructions

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- PHP extensions: PDO, PDO_MySQL, GD

### Step 1: Download & Extract
```bash
# Clone or download the project
git clone https://github.com/soikot-shahriaar/news-cms.git
cd news-cms
```

### Step 2: Database Setup
```sql
-- Create database
CREATE DATABASE news_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Import schema
mysql -u root -p news_cms < sql/setup.sql
```

### Step 3: Configuration
Edit `includes/config.php`:
```php
// Database settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'news_cms');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// Site settings
define('SITE_NAME', 'Your News Site');
define('SITE_URL', 'http://your-domain.com');
define('ADMIN_EMAIL', 'admin@your-domain.com');
```

### Step 4: File Permissions
```bash
# Set upload directory permissions
chmod 755 assets/uploads/

# Set general permissions
find . -type f -name "*.php" -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
```

### Step 5: Web Server Configuration
#### Apache (.htaccess)
```apache
# Security headers
Header always set X-Frame-Options DENY
Header always set X-Content-Type-Options nosniff

# Hide sensitive files
<Files "*.md">
    Order allow,deny
    Deny from all
</Files>
```

#### Nginx
```nginx
# Security headers
add_header X-Frame-Options DENY;
add_header X-Content-Type-Options nosniff;

# Hide sensitive files
location ~* \.(md|sql)$ {
    deny all;
}
```

## 📖 Usage

### Admin Access
1. Navigate to: `http://your-domain.com/admin/`
2. Login with default credentials:
   - **Username**: `admin`
   - **Password**: `admin123`
   - ⚠️ **Change these immediately after first login**

### Managing Content
1. **Create Articles**: Admin → Add Article
2. **Edit Articles**: Admin → Manage Articles → Edit
3. **Publish Articles**: Set status to "Published"
4. **Upload Images**: Use the file upload feature

### Public Access
- **Homepage**: `http://your-domain.com/` (redirects to public)
- **Articles**: `http://your-domain.com/public/article.php?id=X`

## 🎯 Intended Use

### Perfect For:
- **News Websites**: Local and national news sites
- **Blog Platforms**: Personal and corporate blogs
- **Content Publishers**: Article-based content sites
- **Educational Sites**: News and updates for institutions
- **Corporate News**: Company news and announcements

### Use Cases:
- **Small to Medium News Sites**: Complete content management
- **Blog Networks**: Multi-author content platforms
- **Corporate Communications**: Internal and external news
- **Educational Institutions**: Campus news and updates
- **Non-Profit Organizations**: News and announcements

### Scalability:
- **Content Growth**: Handles thousands of articles
- **User Management**: Multiple admin accounts
- **Performance**: Optimized for fast loading
- **Mobile Ready**: Responsive design for all devices

## 🔧 Customization

### Design Customization
- **Colors**: Edit CSS files in `assets/css/`
- **Layout**: Modify PHP templates
- **Branding**: Update site name and logo

### Feature Extensions
- **Categories**: Add article categorization
- **Comments**: Implement user comments
- **Search**: Add advanced search functionality
- **Social Media**: Enhanced sharing features

### Configuration Options
- **Pagination**: Adjust articles per page
- **File Uploads**: Modify size and type limits
- **Session Timeout**: Configure security settings
- **Site Information**: Update contact details

## 🛡️ Security Features

### Production Security
- **HTTPS**: Enable SSL/TLS encryption
- **Environment Variables**: Secure configuration
- **Error Reporting**: Disable in production
- **Regular Updates**: Keep dependencies current

### Built-in Protection
- **Password Security**: bcrypt hashing
- **SQL Injection**: PDO prepared statements
- **XSS Prevention**: Input/output sanitization
- **CSRF Protection**: Form token validation
- **File Upload Security**: Type and size validation

## 🔍 Troubleshooting

### Common Issues
1. **Database Connection**: Check credentials in config.php
2. **File Uploads**: Verify upload directory permissions
3. **Login Problems**: Clear browser cookies and sessions
4. **Permission Errors**: Set proper file permissions

### Debug Mode
Enable debug mode in `includes/config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

**Developed by RiverTheme**