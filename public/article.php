<?php
/**
 * Individual Article View Page
 */

require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

// Get article ID
$article_id = intval($_GET['id'] ?? 0);

if (!$article_id) {
    header('Location: ' . SITE_URL . '/public/index.php');
    exit();
}

// Get article data
$article = $database->single("
    SELECT na.*, a.username as author_name, a.email as author_email
    FROM news_articles na 
    JOIN admins a ON na.author_id = a.id 
    WHERE na.id = ? AND na.status = 'published'
", [$article_id]);

if (!$article) {
    header('Location: ' . SITE_URL . '/public/index.php');
    exit();
}

// Get related articles (same author or recent)
$related_articles = $database->resultSet("
    SELECT na.*, a.username as author_name
    FROM news_articles na 
    JOIN admins a ON na.author_id = a.id 
    WHERE na.id != ? AND na.status = 'published'
    ORDER BY na.published_at DESC 
    LIMIT 3
", [$article_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['title']); ?> - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($article['summary'] ?: generateExcerpt($article['content'], 160)); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($article['author_name']); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo SITE_URL; ?>/public/article.php?id=<?php echo $article['id']; ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($article['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($article['summary'] ?: generateExcerpt($article['content'], 160)); ?>">
    <?php if ($article['image_path']): ?>
        <meta property="og:image" content="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($article['image_path']); ?>">
    <?php endif; ?>
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo SITE_URL; ?>/public/article.php?id=<?php echo $article['id']; ?>">
    <meta property="twitter:title" content="<?php echo htmlspecialchars($article['title']); ?>">
    <meta property="twitter:description" content="<?php echo htmlspecialchars($article['summary'] ?: generateExcerpt($article['content'], 160)); ?>">
    <?php if ($article['image_path']): ?>
        <meta property="twitter:image" content="<?php echo SITE_URL; ?>/<?php echo htmlspecialchars($article['image_path']); ?>">
    <?php endif; ?>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/public.css" rel="stylesheet">
    <style>
        .article-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
        }
        .article-meta {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
        }
        .article-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #333;
        }
        .article-content p {
            margin-bottom: 1.5rem;
        }
        .article-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 30px 0;
        }
        .related-article-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .related-article-card:hover {
            transform: translateY(-3px);
        }
        .back-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            transition: transform 0.2s;
        }
        .back-btn:hover {
            transform: translateY(-2px);
            color: white;
        }
        .share-buttons .btn {
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-newspaper text-primary"></i> <?php echo SITE_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/login.php">
                            <i class="bi bi-person-circle"></i> Admin Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Article Header -->
    <section class="article-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-5 fw-bold mb-4"><?php echo htmlspecialchars($article['title']); ?></h1>
                    
                    <div class="article-meta mb-4">
                        <i class="bi bi-calendar"></i> Published on <?php echo formatDate($article['published_at'], 'F j, Y'); ?>
                        <span class="mx-3">•</span>
                        <i class="bi bi-person"></i> By <?php echo htmlspecialchars($article['author_name']); ?>
                        <?php if ($article['updated_at'] !== $article['created_at']): ?>
                            <span class="mx-3">•</span>
                            <i class="bi bi-pencil"></i> Updated <?php echo formatDate($article['updated_at'], 'F j, Y'); ?>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($article['summary']): ?>
                        <p class="lead"><?php echo htmlspecialchars($article['summary']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Article Content -->
    <article class="container my-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Back Button -->
                <div class="mb-4">
                    <a href="index.php" class="btn back-btn">
                        <i class="bi bi-arrow-left"></i> Back to Articles
                    </a>
                </div>

                <!-- Featured Image -->
                <?php if ($article['image_path']): ?>
                    <div class="text-center">
                        <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($article['title']); ?>" 
                             class="article-image">
                    </div>
                <?php endif; ?>

                <!-- Article Content -->
                <div class="article-content">
                    <?php echo nl2br_safe($article['content']); ?>
                </div>

                <!-- Share Buttons -->
                <div class="mt-5 pt-4 border-top">
                    <h5 class="mb-3">Share this article</h5>
                    <div class="share-buttons">
                        <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($article['title']); ?>&url=<?php echo urlencode(SITE_URL . '/public/article.php?id=' . $article['id']); ?>" 
                           target="_blank" class="btn btn-outline-primary">
                            <i class="bi bi-twitter"></i> Twitter
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/public/article.php?id=' . $article['id']); ?>" 
                           target="_blank" class="btn btn-outline-primary">
                            <i class="bi bi-facebook"></i> Facebook
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(SITE_URL . '/public/article.php?id=' . $article['id']); ?>" 
                           target="_blank" class="btn btn-outline-primary">
                            <i class="bi bi-linkedin"></i> LinkedIn
                        </a>
                        <button type="button" class="btn btn-outline-secondary" onclick="copyToClipboard()">
                            <i class="bi bi-link-45deg"></i> Copy Link
                        </button>
                    </div>
                </div>

                <!-- Author Info -->
                <div class="mt-5 pt-4 border-top">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                             style="width: 60px; height: 60px;">
                            <i class="bi bi-person-fill text-white fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-1"><?php echo htmlspecialchars($article['author_name']); ?></h6>
                            <p class="text-muted mb-0">Author</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <!-- Related Articles -->
    <?php if ($related_articles): ?>
        <section class="bg-light py-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center mb-5">
                        <h3>Related Articles</h3>
                        <p class="text-muted">You might also be interested in these stories</p>
                    </div>
                </div>
                <div class="row">
                    <?php foreach ($related_articles as $related): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card related-article-card h-100">
                                <?php if ($related['image_path']): ?>
                                    <img src="../<?php echo htmlspecialchars($related['image_path']); ?>" 
                                         class="card-img-top" style="height: 200px; object-fit: cover;" 
                                         alt="<?php echo htmlspecialchars($related['title']); ?>">
                                <?php endif; ?>
                                
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">
                                        <a href="article.php?id=<?php echo $related['id']; ?>" 
                                           class="text-decoration-none text-dark">
                                            <?php echo htmlspecialchars($related['title']); ?>
                                        </a>
                                    </h6>
                                    
                                    <p class="card-text flex-grow-1 text-muted small">
                                        <?php echo htmlspecialchars(generateExcerpt($related['content'], 100)); ?>
                                    </p>
                                    
                                    <div class="mt-auto">
                                        <small class="text-muted">
                                            <i class="bi bi-calendar"></i> <?php echo formatDate($related['published_at']); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <a href="index.php" class="text-white text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Back to Home
                    </a>
                </div>
            </div>
            <div class="text-center my-2">
                <div>
                    <span>© <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. </span>
                    <span class="text-white">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-semibold text-decoration-none text-white" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyToClipboard() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(function() {
                // Show success message
                const btn = event.target.closest('button');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check"></i> Copied!';
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-success');
                
                setTimeout(function() {
                    btn.innerHTML = originalText;
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-outline-secondary');
                }, 2000);
            });
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>

