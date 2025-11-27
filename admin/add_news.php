<?php
/**
 * Add News Article Page
 */

require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require login
$auth->requireLogin();

// Get current user
$current_user = $auth->getCurrentUser();

$error_message = '';
$success_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_article'])) {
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
                $image_path = null;
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $upload_result = handleImageUpload($_FILES['image']);
                    if ($upload_result['success']) {
                        $image_path = $upload_result['path'];
                    } else {
                        $error_message = $upload_result['message'];
                    }
                }

                if (empty($error_message)) {
                    try {
                        // Insert article
                        $sql = "INSERT INTO news_articles (title, content, summary, image_path, author_id, status, published_at) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)";
                        
                        $published_at = ($status === 'published') ? date('Y-m-d H:i:s') : null;
                        
                        $params = [
                            $title,
                            $content,
                            $summary,
                            $image_path,
                            $current_user['id'],
                            $status,
                            $published_at
                        ];

                        if ($database->query($sql, $params)) {
                            $success_message = 'Article ' . ($status === 'published' ? 'published' : 'saved as draft') . ' successfully!';
                            // Clear form data
                            $_POST = [];
                        } else {
                            $error_message = 'Failed to save article. Please try again.';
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
    <title>Add New Article - <?php echo SITE_NAME; ?></title>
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
                    <h1 class="h2">Add New Article</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="manage_news.php" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Articles
                            </a>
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
                        <a href="manage_news.php" class="alert-link">View all articles</a>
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
                                               value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" 
                                               required maxlength="255">
                                    </div>

                                    <div class="mb-3">
                                        <label for="summary" class="form-label">Summary</label>
                                        <textarea class="form-control" id="summary" name="summary" rows="3" 
                                                  placeholder="Brief description of the article (optional)"><?php echo htmlspecialchars($_POST['summary'] ?? ''); ?></textarea>
                                        <div class="form-text">This will be displayed in article listings.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="content" class="form-label">Article Content *</label>
                                        <textarea class="form-control" id="content" name="content" rows="15" 
                                                  required placeholder="Write your article content here..."><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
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
                                                    <option value="draft" <?php echo ($_POST['status'] ?? 'draft') === 'draft' ? 'selected' : ''; ?>>
                                                        Draft
                                                    </option>
                                                    <option value="published" <?php echo ($_POST['status'] ?? '') === 'published' ? 'selected' : ''; ?>>
                                                        Published
                                                    </option>
                                                </select>
                                                <div class="form-text">Drafts are not visible to the public.</div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="image" class="form-label">Featured Image</label>
                                                <input type="file" class="form-control" id="image" name="image" 
                                                       accept="image/*">
                                                <div class="form-text">
                                                    Supported formats: JPG, PNG, GIF<br>
                                                    Max size: <?php echo (MAX_FILE_SIZE / 1024 / 1024); ?>MB
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Author</label>
                                                <div class="form-control-plaintext">
                                                    <?php echo htmlspecialchars($current_user['username']); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-grid gap-2 mt-3">
                                        <button type="submit" name="add_article" class="btn btn-primary">
                                            <i class="bi bi-save"></i> Save Article
                                        </button>
                                        <a href="manage_news.php" class="btn btn-outline-secondary">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Auto-resize textarea
        document.getElementById('content').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });

        // Character counter for title
        document.getElementById('title').addEventListener('input', function() {
            const maxLength = 255;
            const currentLength = this.value.length;
            const remaining = maxLength - currentLength;
            
            // You can add a character counter here if needed
        });
    </script>

<?php include '../includes/admin_footer.php'; ?>

