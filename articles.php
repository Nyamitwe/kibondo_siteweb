<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pageTitle = 'Articles';

// Pagination
$perPage = 6;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Category filter
$categoryFilter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories WHERE type = 'article' ORDER BY name ASC")->fetchAll();

// Count total
$countSql = "SELECT COUNT(*) FROM articles WHERE is_published = 1";
$countParams = [];
if ($categoryFilter > 0) {
    $countSql .= " AND category_id = ?";
    $countParams[] = $categoryFilter;
}
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($countParams);
$totalArticles = $countStmt->fetchColumn();
$totalPages = ceil($totalArticles / $perPage);

// Fetch articles
$sql = "SELECT a.*, c.name as category_name FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE a.is_published = 1";
$params = [];
if ($categoryFilter > 0) {
    $sql .= " AND a.category_id = ?";
    $params[] = $categoryFilter;
}
$sql .= " ORDER BY a.created_at DESC LIMIT $perPage OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/">Accueil</a>
            <span class="separator">/</span>
            <span class="current">Articles</span>
        </div>
        <h1>Nos Articles & Actualités</h1>
        <p>Restez informé des dernières tendances et nouveautés</p>
    </div>
</div>

<!-- Articles -->
<section class="section">
    <div class="container">

        <!-- Category Filter -->
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:40px;justify-content:center;" class="fade-up">
            <a href="<?= BASE_URL ?>/articles.php" class="btn btn-sm <?= $categoryFilter === 0 ? 'btn-primary' : 'btn-outline' ?>">
                Tout
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="<?= BASE_URL ?>/articles.php?category=<?= $cat['id'] ?>" class="btn btn-sm <?= $categoryFilter === (int)$cat['id'] ? 'btn-primary' : 'btn-outline' ?>">
                <?= sanitize($cat['name']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($articles)): ?>
            <div class="text-center" style="padding:60px 0;">
                <i class="fas fa-newspaper" style="font-size:3rem;color:var(--text-light);margin-bottom:16px;display:block;"></i>
                <p style="color:var(--text-secondary);font-size:1.1rem;">Aucun article disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="articles-grid">
                <?php foreach ($articles as $index => $article): ?>
                <a href="<?= BASE_URL ?>/article.php?slug=<?= urlencode($article['slug']) ?>" class="article-card fade-up" style="animation-delay: <?= ($index % 3) * 0.1 ?>s">
                    <div class="article-image-wrapper">
                        <?php if ($article['image']): ?>
                            <img src="<?= UPLOAD_URL . sanitize($article['image']) ?>" alt="<?= sanitize($article['title']) ?>" class="article-image">
                        <?php else: ?>
                            <div class="article-image-placeholder">
                                <i class="fas fa-newspaper"></i>
                            </div>
                        <?php endif; ?>
                        <?php if ($article['category_name']): ?>
                            <span class="article-category"><?= sanitize($article['category_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="article-body">
                        <div class="article-meta">
                            <span><i class="far fa-calendar"></i> <?= date('d M Y', strtotime($article['created_at'])) ?></span>
                            <span><i class="far fa-eye"></i> <?= $article['views'] ?> vues</span>
                        </div>
                        <h3><?= sanitize($article['title']) ?></h3>
                        <p class="excerpt"><?= truncate($article['excerpt'] ?? strip_tags($article['content']), 120) ?></p>
                        <span class="read-more">Lire la suite <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="<?= BASE_URL ?>/articles.php?page=<?= $page - 1 ?><?= $categoryFilter ? '&category=' . $categoryFilter : '' ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === $page): ?>
                        <span class="active"><?= $i ?></span>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/articles.php?page=<?= $i ?><?= $categoryFilter ? '&category=' . $categoryFilter : '' ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= BASE_URL ?>/articles.php?page=<?= $page + 1 ?><?= $categoryFilter ? '&category=' . $categoryFilter : '' ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
