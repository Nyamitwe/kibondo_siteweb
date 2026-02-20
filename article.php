<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

// Get article by slug
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if (empty($slug)) {
    redirect(BASE_URL . '/articles.php');
}

$stmt = $pdo->prepare("SELECT a.*, c.name as category_name, ad.username as author_name FROM articles a LEFT JOIN categories c ON a.category_id = c.id LEFT JOIN admins ad ON a.admin_id = ad.id WHERE a.slug = ? AND a.is_published = 1");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    redirect(BASE_URL . '/articles.php');
}

// Increment views
$pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?")->execute([$article['id']]);

$pageTitle = $article['title'];

// Related articles
$relatedStmt = $pdo->prepare("SELECT a.*, c.name as category_name FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE a.is_published = 1 AND a.id != ? ORDER BY RAND() LIMIT 3");
$relatedStmt->execute([$article['id']]);
$relatedArticles = $relatedStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- Article Detail -->
<div class="article-detail">
    <div class="container">
        <!-- Header -->
        <div class="article-detail-header fade-up">
            <div class="breadcrumb" style="justify-content:center;margin-bottom:20px;">
                <a href="<?= BASE_URL ?>/">Accueil</a>
                <span class="separator" style="color:var(--text-light);">/</span>
                <a href="<?= BASE_URL ?>/articles.php" style="color:var(--text-secondary);">Articles</a>
                <span class="separator" style="color:var(--text-light);">/</span>
                <span class="current" style="color:var(--primary);"><?= sanitize($article['title']) ?></span>
            </div>
            <h1><?= sanitize($article['title']) ?></h1>
            <div class="article-detail-meta">
                <?php if ($article['category_name']): ?>
                    <span style="background:rgba(108,99,255,0.08);color:var(--primary);padding:4px 14px;border-radius:20px;font-weight:600;font-size:0.82rem;">
                        <?= sanitize($article['category_name']) ?>
                    </span>
                <?php endif; ?>
                <span><i class="far fa-calendar"></i> <?= date('d M Y', strtotime($article['created_at'])) ?></span>
                <span><i class="far fa-user"></i> <?= sanitize($article['author_name'] ?? 'Admin') ?></span>
                <span><i class="far fa-eye"></i> <?= $article['views'] + 1 ?> vues</span>
            </div>
        </div>

        <!-- Image -->
        <?php if ($article['image']): ?>
        <div class="article-detail-image fade-up">
            <img src="<?= UPLOAD_URL . sanitize($article['image']) ?>" alt="<?= sanitize($article['title']) ?>">
        </div>
        <?php endif; ?>

        <!-- Content -->
        <div class="article-content fade-up">
            <?= $article['content'] ?>
        </div>

        <!-- Share -->
        <div style="max-width:750px;margin:50px auto 0;padding-top:30px;border-top:1px solid var(--gray-200);display:flex;align-items:center;gap:16px;">
            <span style="font-weight:600;color:var(--dark);font-size:0.92rem;">Partager :</span>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" target="_blank" style="width:38px;height:38px;background:rgba(108,99,255,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--primary);">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" target="_blank" style="width:38px;height:38px;background:rgba(108,99,255,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--primary);">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="https://wa.me/?text=<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>" target="_blank" style="width:38px;height:38px;background:rgba(108,99,255,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--primary);">
                <i class="fab fa-whatsapp"></i>
            </a>
        </div>
    </div>
</div>

<!-- Related Articles -->
<?php if (!empty($relatedArticles)): ?>
<section class="section section-gray">
    <div class="container">
        <div class="section-header fade-up">
            <h2>Articles Similaires</h2>
        </div>
        <div class="articles-grid">
            <?php foreach ($relatedArticles as $ra): ?>
            <a href="<?= BASE_URL ?>/article.php?slug=<?= urlencode($ra['slug']) ?>" class="article-card fade-up">
                <div class="article-image-wrapper">
                    <?php if ($ra['image']): ?>
                        <img src="<?= UPLOAD_URL . sanitize($ra['image']) ?>" alt="<?= sanitize($ra['title']) ?>" class="article-image">
                    <?php else: ?>
                        <div class="article-image-placeholder">
                            <i class="fas fa-newspaper"></i>
                        </div>
                    <?php endif; ?>
                    <?php if ($ra['category_name']): ?>
                        <span class="article-category"><?= sanitize($ra['category_name']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="article-body">
                    <div class="article-meta">
                        <span><i class="far fa-calendar"></i> <?= date('d M Y', strtotime($ra['created_at'])) ?></span>
                    </div>
                    <h3><?= sanitize($ra['title']) ?></h3>
                    <p class="excerpt"><?= truncate($ra['excerpt'] ?? strip_tags($ra['content']), 100) ?></p>
                    <span class="read-more">Lire la suite <i class="fas fa-arrow-right"></i></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
