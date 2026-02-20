<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pageTitle = 'Nos Services';

// Get filter category
$categoryFilter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories WHERE type = 'service' ORDER BY name ASC")->fetchAll();

// Fetch services
$sql = "SELECT s.*, c.name as category_name FROM services s LEFT JOIN categories c ON s.category_id = c.id WHERE s.is_active = 1";
$params = [];
if ($categoryFilter > 0) {
    $sql .= " AND s.category_id = ?";
    $params[] = $categoryFilter;
}
$sql .= " ORDER BY s.is_featured DESC, s.sort_order ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$services = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/">Accueil</a>
            <span class="separator">/</span>
            <span class="current">Services</span>
        </div>
        <h1>Nos Services & Tarifs</h1>
        <p>Des solutions professionnelles adaptées à vos besoins</p>
    </div>
</div>

<!-- Services -->
<section class="section">
    <div class="container">

        <!-- Category Filter -->
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:40px;justify-content:center;" class="fade-up">
            <a href="<?= BASE_URL ?>/services.php" class="btn btn-sm <?= $categoryFilter === 0 ? 'btn-primary' : 'btn-outline' ?>">
                Tout
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="<?= BASE_URL ?>/services.php?category=<?= $cat['id'] ?>" class="btn btn-sm <?= $categoryFilter === (int)$cat['id'] ? 'btn-primary' : 'btn-outline' ?>">
                <?= sanitize($cat['name']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($services)): ?>
            <div class="text-center" style="padding:60px 0;">
                <i class="fas fa-box-open" style="font-size:3rem;color:var(--text-light);margin-bottom:16px;display:block;"></i>
                <p style="color:var(--text-secondary);font-size:1.1rem;">Aucun service disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="services-grid">
                <?php foreach ($services as $index => $service): ?>
                <div class="service-card fade-up" style="animation-delay: <?= ($index % 3) * 0.1 ?>s">
                    <?php if ($service['is_featured']): ?>
                        <div style="position:absolute;top:16px;right:16px;background:var(--gradient-primary);color:#fff;padding:3px 12px;border-radius:20px;font-size:0.72rem;font-weight:700;">
                            <i class="fas fa-star"></i> Populaire
                        </div>
                    <?php endif; ?>
                    <div class="service-icon">
                        <i class="fas <?= sanitize($service['icon']) ?>"></i>
                    </div>
                    <h3><?= sanitize($service['title']) ?></h3>
                    <?php if ($service['category_name']): ?>
                        <div style="margin-bottom:10px;">
                            <span style="font-size:0.78rem;color:var(--primary);font-weight:600;background:rgba(108,99,255,0.08);padding:3px 10px;border-radius:20px;">
                                <?= sanitize($service['category_name']) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    <p><?= sanitize($service['description']) ?></p>
                    <div class="service-price">
                        <span class="price-label"><?= sanitize($service['price_label'] ?? 'Prix') ?></span>
                        <span class="price-value"><?= formatPrice($service['price']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
