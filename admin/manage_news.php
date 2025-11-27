<?php
/**
 * Manage News Articles Page
 */

require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Require login
$auth->requireLogin();

// Get current user
$current_user = $auth->getCurrentUser();

// Handle status filter
$status_filter = $_GET['status'] ?? '';
$search_query = $_GET['search'] ?? '';

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$items_per_page = ARTICLES_PER_PAGE;
$offset = ($page - 1) * $items_per_page;

// Build WHERE clause
$where_conditions = [];
$params = [];

if ($status_filter && in_array($status_filter, ['draft', 'published'])) {
    $where_conditions[] = "na.status = ?";
    $params[] = $status_filter;
}

if ($search_query) {
    $where_conditions[] = "(na.title LIKE ? OR na.content LIKE ? OR na.summary LIKE ?)";
    $search_param = '%' . $search_query . '%';
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$where_clause = $where_conditions ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM news_articles na " . $where_clause;
$total_articles = $database->single($count_sql, $params)['total'];

// Get articles
$sql = "SELECT na.*, a.username as author_name 
        FROM news_articles na 
        JOIN admins a ON na.author_id = a.id 
        $where_clause
        ORDER BY na.created_at DESC 
        LIMIT $items_per_page OFFSET $offset";

$articles = $database->resultSet($sql, $params);

// Build pagination URL
$base_url = 'manage_news.php?1=1';
if ($status_filter) $base_url .= '&status=' . urlencode($status_filter);
if ($search_query) $base_url .= '&search=' . urlencode($search_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Articles - <?php echo SITE_NAME; ?></title>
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
                    <h1 class="h2">Manage Articles</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <a href="add_news.php" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle"></i> Add New Article
                            </a>
                        </div>
                    </div>
                </div>

                <?php displayFlashMessage(); ?>

                <!-- Filters and Search -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-4">
                                <label for="status" class="form-label">Filter by Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">All Articles</option>
                                    <option value="published" <?php echo $status_filter === 'published' ? 'selected' : ''; ?>>
                                        Published
                                    </option>
                                    <option value="draft" <?php echo $status_filter === 'draft' ? 'selected' : ''; ?>>
                                        Draft
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="search" class="form-label">Search Articles</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="<?php echo htmlspecialchars($search_query); ?>" 
                                       placeholder="Search by title, content, or summary...">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="bi bi-search"></i> Search
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Articles List -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            Articles 
                            <?php if ($status_filter): ?>
                                (<?php echo ucfirst($status_filter); ?>)
                            <?php endif; ?>
                            <span class="badge bg-secondary"><?php echo $total_articles; ?></span>
                        </h6>
                        <?php if ($search_query || $status_filter): ?>
                            <a href="manage_news.php" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear Filters
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php if ($articles): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Author</th>
                                            <th>Status</th>
                                            <th>Created</th>
                                            <th>Updated</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($articles as $article): ?>
                                            <tr>
                                                <td>
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($article['title']); ?></strong>
                                                        <?php if ($article['image_path']): ?>
                                                            <i class="bi bi-image text-muted ms-1" title="Has featured image"></i>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($article['summary']): ?>
                                                        <small class="text-muted">
                                                            <?php echo htmlspecialchars(truncateText($article['summary'], 80)); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($article['author_name']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $article['status'] === 'published' ? 'success' : 'warning'; ?>">
                                                        <?php echo ucfirst($article['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small><?php echo formatDate($article['created_at']); ?></small>
                                                </td>
                                                <td>
                                                    <small><?php echo formatDate($article['updated_at']); ?></small>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="edit_news.php?id=<?php echo $article['id']; ?>" 
                                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <?php if ($article['status'] === 'published'): ?>
                                                            <a href="../public/article.php?id=<?php echo $article['id']; ?>" 
                                                               class="btn btn-sm btn-outline-info" title="View" target="_blank">
                                                                <i class="bi bi-eye"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                title="Delete" onclick="confirmDelete(<?php echo $article['id']; ?>, '<?php echo addslashes($article['title']); ?>')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <?php echo paginate($total_articles, $items_per_page, $page, $base_url); ?>

                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="bi bi-file-text text-muted" style="font-size: 3rem;"></i>
                                <h5 class="mt-3 text-muted">
                                    <?php if ($search_query || $status_filter): ?>
                                        No articles found matching your criteria
                                    <?php else: ?>
                                        No articles yet
                                    <?php endif; ?>
                                </h5>
                                <p class="text-muted">
                                    <?php if ($search_query || $status_filter): ?>
                                        Try adjusting your search or filter criteria.
                                    <?php else: ?>
                                        Start by creating your first news article.
                                    <?php endif; ?>
                                </p>
                                <?php if (!$search_query && !$status_filter): ?>
                                    <a href="add_news.php" class="btn btn-primary">
                                        <i class="bi bi-plus-circle"></i> Create Article
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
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
        function confirmDelete(articleId, articleTitle) {
            document.getElementById('deleteArticleTitle').textContent = articleTitle;
            document.getElementById('confirmDeleteBtn').href = 'delete_news.php?id=' + articleId;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>

<?php include '../includes/admin_footer.php'; ?>

