<?php
/**
 * News CMS - Root Redirect
 * Redirects visitors from the root directory to the public home page
 */

require_once 'includes/config.php';

// Redirect to the public home page using absolute URL
header('Location: ' . SITE_URL . '/public/');
exit();
?>