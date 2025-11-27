<?php
/**
 * News CMS Configuration File
 * Contains database connection settings and site configuration
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'news_cms');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_NAME', 'News CMS');

/**
 * Get base URL dynamically (without port)
 */
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Remove port from host if present (especially port 8080)
    $host = preg_replace('/:\d+$/', '', $host);
    
    // Get the script path
    $script_name = $_SERVER['SCRIPT_NAME'] ?? '';
    $script_dir = dirname($script_name);
    
    // Normalize path separators
    $script_dir = str_replace('\\', '/', $script_dir);
    
    // Remove leading slash and split into parts
    $path_parts = array_filter(explode('/', trim($script_dir, '/')));
    $path_parts = array_values($path_parts);
    
    // If we're in public/ or admin/, the project dir is the parent
    if (!empty($path_parts)) {
        $last_part = end($path_parts);
        if ($last_part === 'public' || $last_part === 'admin') {
            array_pop($path_parts);
        }
    }
    
    // Build project directory path
    $project_dir = !empty($path_parts) ? '/' . implode('/', $path_parts) : '';
    
    return $protocol . '://' . $host . $project_dir;
}

// Set SITE_URL dynamically
define('SITE_URL', getBaseUrl());
define('ADMIN_EMAIL', 'admin@newscms.com');

// File Upload Configuration
define('UPLOAD_DIR', '../assets/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// Security Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination Configuration
define('ARTICLES_PER_PAGE', 10);

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate CSRF token if not exists
if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
    $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
}
?>

