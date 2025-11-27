<?php
/**
 * Edit News Article Page
 */

require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require login
$auth->requireLogin();

// Get current user
$current_user = $auth->getCurrentUser();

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

$error_message = '';
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_article'])) {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $summary = trim($_POST['summary'] ?? '');
        $status = $_POST['status'] ?? 'draft';
        $csrf_token = $_POST['csrf_token'] ?? '';

        // Verify CSRF token
        if (!$auth->verifyCsrfToken($csrf_token)) {
            $error_message = 'Invalid request. Please try again.';
        } else {
            // Validate input
            if (empty($title)) {
                $error_message = 'Title is required.';
            } elseif (empty($content)) {
                $error_message = 'Content is required.';
            } else {
                // Handle image upload
                $image_path = $article['image_path']; // Keep existing image by default
                
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $upload_result = handleImageUpload($_FILES['image']);
                    if ($upload_result['success']) {
                        // Delete old image if exists
                        if ($article['image_path']) {
                            deleteImage($article['image_path']);
                        }
                        $image_path = $upload_result['path'];
                    } else {
                        $error_message = $upload_result['message'];
                    }
                } elseif (isset($_POST['remove_image']) && $_POST['remove_image'] === '1') {
                    // Remove existing image
                    if ($article['image_path']) {
                        deleteImage($article['image_path']);
                    }
                    $image_path = null;
                }

                if (empty($error_message)) {
                    try {
                        // Update article
                        $sql = "UPDATE news_articles 
                                SET title = ?, content = ?, summary = ?, image_path = ?, status = ?, published_at = ?
                                WHERE id = ?";
                        
                        // Set published_at if status changed to published
                        $published_at = $article['published_at'];
                        if ($status === 'published' && $article['status'] !== 'published') {
                            $published_at = date('Y-m-d H:i:s');
                        } elseif ($status === 'draft') {
                            $published_at = null;
                        }
                        
                        $params = [
                            $title,
                            $content,
                            $summary,
                            $image_path,
                            $status,
                            $published_at,
                            $article_id
                        ];

                        if ($database->query($sql, $params)) {
                            // Update article data for display
                            $article = $database->single("SELECT * FROM news_articles WHERE id = ?", [$article_id]);
                            $success_message = 'Article updated successfully!';
                        } else {
                            $error_message = 'Failed to update article. Please try again.';
                        }
                    } catch (Exception $e) {
                        $error_message = 'Database error. Please try again.';
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Article - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/admin_header.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <?php include '../includes/admin_sidebar.php'; ?>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Edit Article</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="manage_news.php" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Articles
                            </a>
                            <?php if ($article['status'] === 'published'): ?>
                                <a href="../public/article.php?id=<?php echo $article['id']; ?>" 
                                   class="btn btn-sm btn-outline-info" target="_blank">
                                    <i class="bi bi-eye"></i> View Article
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="csrf_token" value="<?php echo $auth->getCsrfToken(); ?>">
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Article Title *</label>
                                        <input type="text" class="form-control" id="title" name="title" 
                                               value="<?php echo htmlspecialchars($article['title']); ?>" 
                                               required maxlength="255">
                                    </div>

                                    <div class="mb-3">
                                        <label for="summary" class="form-label">Summary</label>
                                        <textarea class="form-control" id="summary" name="summary" rows="3" 
                                                  placeholder="Brief description of the article (optional)"><?php echo htmlspecialchars($article['summary']); ?></textarea>
                                        <div class="form-text">This will be displayed in article listings.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="content" class="form-label">Article Content *</label>
                                        <textarea class="form-control" id="content" name="content" rows="15" 
                                                  required placeholder="Write your article content here..."><?php echo htmlspecialchars($article['content']); ?></textarea>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">Article Settings</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status">
                                                    <option value="draft" <?php echo $article['status'] === 'draft' ? 'selected' : ''; ?>>
                                                        Draft
                                                    </option>
                                                    <option value="published" <?php echo $article['status'] === 'published' ? 'selected' : ''; ?>>
                                                        Published
                                                    </option>
                                                </select>
                                                <div class="form-text">Drafts are not visible to the public.</div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Featured Image</label>
                                                
                                                <?php if ($article['image_path']): ?>
                                                    <div class="mb-2">
                                                        <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" 
                                                             alt="Current image" class="img-thumbnail" style="max-width: 200px;">
                                                        <div class="form-check mt-2">
                                                            <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                                            <label class="form-check-label" for="remove_image">
                                                                Remove current image
                                                            </label>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <input type="file" class="form-control" id="image" name="image" 
                                                       accept="image/*">
                                                <div class="form-text">
                                                    Supported formats: JPG, PNG, GIF<br>
                                                    Max size: <?php echo (MAX_FILE_SIZE / 1024 / 1024); ?>MB
                                                    <?php if ($article['image_path']): ?>
                                                        <br>Leave empty to keep current image
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Article Info</label>
                                                <div class="small text-muted">
                                                    <div><strong>Created:</strong> <?php echo formatDateTime($article['created_at']); ?></div>
                                                    <div><strong>Updated:</strong> <?php echo formatDateTime($article['updated_at']); ?></div>
                                                    <?php if ($article['published_at']): ?>
                                                        <div><strong>Published:</strong> <?php echo formatDateTime($article['published_at']); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-grid gap-2 mt-3">
                                        <button type="submit" name="update_article" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Update Article
                                        </button>
                                        <a href="manage_news.php" class="btn btn-outline-secondary">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="confirmDelete(<?php echo $article['id']; ?>, '<?php echo addslashes($article['title']); ?>')">
                                            <i class="bi bi-trash"></i> Delete Article
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this article?</p>
                    <p><strong id="deleteArticleTitle"></strong></p>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete Article</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-resize textarea
        document.getElementById('content').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });

        function confirmDelete(articleId, articleTitle) {
            document.getElementById('deleteArticleTitle').textContent = articleTitle;
            document.getElementById('confirmDeleteBtn').href = 'delete_news.php?id=' + articleId;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>

<?php include '../includes/admin_footer.php'; ?>

