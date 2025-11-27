<?php
/**
 * Delete News Article Handler
 */

require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require login
$auth->requireLogin();

// Get article ID
$article_id = intval($_GET['id'] ?? 0);

if (!$article_id) {
    redirectWithMessage('manage_news.php', 'Invalid article ID.', 'danger');
}

// Get article data
$article = $database->single("SELECT * FROM news_articles WHERE id = ?", [$article_id]);

if (!$article) {
    redirectWithMessage('manage_news.php', 'Article not found.', 'danger');
}

try {
    // Delete associated image if exists
    if ($article['image_path']) {
        deleteImage($article['image_path']);
    }

    // Delete article from database
    $sql = "DELETE FROM news_articles WHERE id = ?";
    
    if ($database->query($sql, [$article_id])) {
        redirectWithMessage('manage_news.php', 'Article "' . $article['title'] . '" deleted successfully.', 'success');
    } else {
        redirectWithMessage('manage_news.php', 'Failed to delete article. Please try again.', 'danger');
    }
} catch (Exception $e) {
    redirectWithMessage('manage_news.php', 'Database error. Please try again.', 'danger');
}
?>

