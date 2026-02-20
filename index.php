<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pageTitle = 'Accueil';

// Fetch featured services
$featuredServices = $pdo->query("SELECT s.*, c.name as category_name FROM services s LEFT JOIN categories c ON s.category_id = c.id WHERE s.is_featured = 1 AND s.is_active = 1 ORDER BY s.sort_order ASC LIMIT 4")->fetchAll();

// Fetch recent articles
$recentArticles = $pdo->query("SELECT a.*, c.name as category_name FROM articles a LEFT JOIN categories c ON a.category_id = c.id WHERE a.is_published = 1 ORDER BY a.created_at DESC LIMIT 3")->fetchAll();

// Stats
$totalServices = $pdo->query("SELECT COUNT(*) FROM services WHERE is_active = 1")->fetchColumn();
$totalArticles = $pdo->query("SELECT COUNT(*) FROM articles WHERE is_published = 1")->fetchColumn();

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-star"></i> Votre Partenaire Commercial #1
            </div>
            <h1>
                <?= sanitize($settings['hero_title'] ?? 'Solutions Commerciales Innovantes') ?>
            </h1>
            <p><?= sanitize($settings['hero_subtitle'] ?? 'Nous offrons des services de qualité supérieure pour propulser votre entreprise vers le succès.') ?></p>
            <div class="hero-buttons">
                <a href="<?= BASE_URL ?>/services.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-right"></i> Découvrir nos Services
                </a>
                <a href="<?= BASE_URL ?>/contact.php" class="btn btn-secondary btn-lg">
                    <i class="fas fa-phone"></i> Nous Contacter
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="number" data-count="150" data-suffix="+">0</span>
                    <span class="label">Clients Satisfaits</span>
                </div>
                <div class="hero-stat">
                    <span class="number" data-count="<?= $totalServices ?>" data-suffix="">0</span>
                    <span class="label">Services</span>
                </div>
                <div class="hero-stat">
                    <span class="number" data-count="5" data-suffix=" ans">0</span>
                    <span class="label">D'Expérience</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section section-gray" id="services">
    <div class="container">
        <div class="section-header fade-up">
            <span class="section-badge"><i class="fas fa-cogs"></i> Nos Services</span>
            <h2>Des Solutions Sur Mesure pour Votre Succès</h2>
            <p>Découvrez notre gamme complète de services conçus pour répondre à tous vos besoins commerciaux.</p>
        </div>

        <div class="services-grid">
            <?php foreach ($featuredServices as $index => $service): ?>
            <div class="service-card fade-up" style="animation-delay: <?= $index * 0.1 ?>s">
                <div class="service-icon">
                    <i class="fas <?= sanitize($service['icon']) ?>"></i>
                </div>
                <h3><?= sanitize($service['title']) ?></h3>
                <p><?= truncate($service['description'], 120) ?></p>
                <div class="service-price">
                    <span class="price-label"><?= sanitize($service['price_label'] ?? 'Prix') ?></span>
                    <span class="price-value"><?= formatPrice($service['price']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4 fade-up">
            <a href="<?= BASE_URL ?>/services.php" class="btn btn-outline">
                Voir Tous les Services <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- About Preview Section -->
<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image fade-up">
                <i class="fas fa-building"></i>
            </div>
            <div class="about-content fade-up">
                <span class="section-badge"><i class="fas fa-info-circle"></i> À Propos</span>
                <h2>Pourquoi Choisir <?= sanitize($siteName) ?> ?</h2>
                <p><?= truncate($settings['about_text'] ?? 'Nous sommes une entreprise commerciale de premier plan.', 250) ?></p>

                <div class="about-features">
                    <div class="about-feature">
                        <i class="fas fa-check"></i>
                        <span>Expertise Prouvée</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check"></i>
                        <span>Service Personnalisé</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check"></i>
                        <span>Prix Compétitifs</span>
                    </div>
                    <div class="about-feature">
                        <i class="fas fa-check"></i>
                        <span>Support 24/7</span>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="<?= BASE_URL ?>/about.php" class="btn btn-primary">
                        En Savoir Plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Articles -->
<?php if (!empty($recentArticles)): ?>
<section class="section section-gray" id="articles">
    <div class="container">
        <div class="section-header fade-up">
            <span class="section-badge"><i class="fas fa-newspaper"></i> Blog</span>
            <h2>Nos Derniers Articles</h2>
            <p>Restez informé des dernières tendances et actualités de notre entreprise.</p>
        </div>

        <div class="articles-grid">
            <?php foreach ($recentArticles as $index => $article): ?>
            <a href="<?= BASE_URL ?>/article.php?slug=<?= urlencode($article['slug']) ?>" class="article-card fade-up" style="animation-delay: <?= $index * 0.1 ?>s">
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

        <div class="text-center mt-4 fade-up">
            <a href="<?= BASE_URL ?>/articles.php" class="btn btn-outline">
                Voir Tous les Articles <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
