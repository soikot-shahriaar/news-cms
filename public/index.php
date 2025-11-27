<?php
/**
 * Public Homepage - News List
 */

require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$items_per_page = ARTICLES_PER_PAGE;
$offset = ($page - 1) * $items_per_page;

// Get total count of published articles
$total_articles = $database->single("SELECT COUNT(*) as total FROM news_articles WHERE status = 'published'")['total'];

// Get published articles
$sql = "SELECT na.*, a.username as author_name 
        FROM news_articles na 
        JOIN admins a ON na.author_id = a.id 
        WHERE na.status = 'published'
        ORDER BY na.published_at DESC 
        LIMIT $items_per_page OFFSET $offset";

$articles = $database->resultSet($sql);

// Build pagination URL
$base_url = 'index.php?1=1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Latest News</title>
    <meta name="description" content="Stay updated with the latest news and articles from <?php echo SITE_NAME; ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/public.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            margin-bottom: 50px;
        }
        .article-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .article-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .article-meta {
            color: #6c757d;
            font-size: 0.9rem;
        }
        .read-more-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            transition: transform 0.2s;
        }
        .read-more-btn:hover {
            transform: translateY(-2px);
            color: white;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
            margin-top: 80px;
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
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Stay Informed with Latest News</h1>
                    <p class="lead mb-4">
                        Discover the most important stories, breaking news, and in-depth analysis 
                        from our team of dedicated journalists and contributors.
                    </p>
                    <?php if ($articles): ?>
                        <a href="#articles" class="btn btn-light btn-lg">
                            <i class="bi bi-arrow-down"></i> Read Latest Articles
                        </a>
                    <?php endif; ?>
                </div>
                <div class="col-lg-4 text-center">
                    <i class="bi bi-newspaper" style="font-size: 8rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Articles Section -->
    <section id="articles" class="container">
        <?php if ($articles): ?>
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="text-center mb-5">Latest Articles</h2>
                </div>
            </div>

            <div class="row">
                <?php foreach ($articles as $index => $article): ?>
                    <div class="col-lg-<?php echo $index === 0 ? '12' : '6'; ?> col-md-6 mb-4">
                        <div class="card article-card h-100">
                            <?php if ($article['image_path']): ?>
                                <img src="../<?php echo htmlspecialchars($article['image_path']); ?>" 
                                     class="card-img-top article-image" 
                                     alt="<?php echo htmlspecialchars($article['title']); ?>">
                            <?php endif; ?>
                            
                            <div class="card-body d-flex flex-column">
                                <div class="article-meta mb-2">
                                    <i class="bi bi-calendar"></i> <?php echo formatDate($article['published_at']); ?>
                                    <span class="mx-2">•</span>
                                    <i class="bi bi-person"></i> <?php echo htmlspecialchars($article['author_name']); ?>
                                </div>
                                
                                <h<?php echo $index === 0 ? '3' : '5'; ?> class="card-title">
                                    <a href="article.php?id=<?php echo $article['id']; ?>" 
                                       class="text-decoration-none text-dark">
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </a>
                                </h<?php echo $index === 0 ? '3' : '5'; ?>>
                                
                                <p class="card-text flex-grow-1">
                                    <?php 
                                    $excerpt_length = $index === 0 ? 300 : 150;
                                    echo htmlspecialchars($article['summary'] ?: generateExcerpt($article['content'], $excerpt_length)); 
                                    ?>
                                </p>
                                
                                <div class="mt-auto">
                                    <a href="article.php?id=<?php echo $article['id']; ?>" 
                                       class="btn read-more-btn">
                                        Read More <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($index === 0): ?>
                        </div><div class="row">
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <div class="row">
                <div class="col-12">
                    <?php echo paginate($total_articles, $items_per_page, $page, $base_url); ?>
                </div>
            </div>

        <?php else: ?>
            <!-- No Articles -->
            <div class="row">
                <div class="col-12 text-center py-5">
                    <i class="bi bi-file-text text-muted" style="font-size: 4rem;"></i>
                    <h3 class="mt-4 text-muted">No Articles Yet</h3>
                    <p class="text-muted">Check back soon for the latest news and updates.</p>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="bi bi-newspaper"></i> <?php echo SITE_NAME; ?></h5>
                    <p class="text-light">
                        Your trusted source for the latest news, insights, and stories 
                        that matter most to you and your community.
                    </p>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="#about" class="text-light text-decoration-none">About Us</a></li>
                        <li><a href="#contact" class="text-light text-decoration-none">Contact</a></li>
                        <li><a href="../admin/login.php" class="text-light text-decoration-none">Admin Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Contact Info</h5>
                    <p class="text-light mb-1">
                        <i class="bi bi-envelope"></i> <?php echo ADMIN_EMAIL; ?>
                    </p>
                    <p class="text-light">
                        <i class="bi bi-globe"></i> <?php echo SITE_URL; ?>
                    </p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center my-2">
                <div>
                    <span class="text-light">© <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. </span>
                    <span class="text-light">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-semibold text-decoration-none text-light" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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

