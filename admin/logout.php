<?php
/**
 * Admin Logout Handler
 */

require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';

// Logout the user
$auth->logout();

// Redirect to login page with success message
header('Location: ' . SITE_URL . '/admin/login.php?logged_out=1');
exit();
?>

