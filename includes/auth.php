<?php
/**
 * Authentication Functions
 * Handles login, logout, session management, and security
 */

require_once 'config.php';
require_once 'database.php';

class Auth {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    /**
     * Authenticate user login
     */
    public function login($username, $password) {
        // Sanitize input
        $username = trim($username);
        
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Username and password are required.'];
        }

        try {
            // Get user from database
            $sql = "SELECT id, username, email, password_hash FROM admins WHERE username = ? OR email = ?";
            $user = $this->db->single($sql, [$username, $username]);

            if ($user && password_verify($password, $user['password_hash'])) {
                // Update last login
                $updateSql = "UPDATE admins SET last_login = NOW() WHERE id = ?";
                $this->db->query($updateSql, [$user['id']]);

                // Set session variables
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_email'] = $user['email'];
                $_SESSION['login_time'] = time();

                return ['success' => true, 'message' => 'Login successful.'];
            } else {
                return ['success' => false, 'message' => 'Invalid username or password.'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Login failed. Please try again.'];
        }
    }

    /**
     * Logout user
     */
    public function logout() {
        // Unset all session variables
        $_SESSION = array();

        // Destroy the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Destroy the session
        session_destroy();
        
        return true;
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            return false;
        }

        // Check session timeout
        if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time']) > SESSION_TIMEOUT) {
            $this->logout();
            return false;
        }

        return true;
    }

    /**
     * Require login (redirect if not logged in)
     */
    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: ' . SITE_URL . '/admin/login.php');
            exit();
        }
    }

    /**
     * Get current admin user info
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return false;
        }

        return [
            'id' => $_SESSION['admin_id'],
            'username' => $_SESSION['admin_username'],
            'email' => $_SESSION['admin_email']
        ];
    }

    /**
     * Verify CSRF token
     */
    public function verifyCsrfToken($token) {
        return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }

    /**
     * Generate CSRF token
     */
    public function getCsrfToken() {
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    /**
     * Hash password
     */
    public function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Sanitize input
     */
    public function sanitizeInput($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate email
     */
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    /**
     * Generate secure random token
     */
    public function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
}

// Create global auth instance
$auth = new Auth($database);
?>

