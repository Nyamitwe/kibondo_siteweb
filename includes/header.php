<?php
$settings = getAllSettings();
$siteName = $settings['site_name'] ?? 'Kibondo';

// Determine current page for active nav link
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= sanitize($settings['site_description'] ?? 'Votre partenaire commercial de confiance') ?>">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' . sanitize($siteName) : sanitize($siteName) ?></title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- Navigation -->
<nav class="navbar" id="navbar">
    <div class="container">
        <a href="<?= BASE_URL ?>/" class="navbar-brand">
            <span class="brand-icon"><i class="fas fa-bolt"></i></span>
            <?= sanitize($siteName) ?>
        </a>

        <div class="nav-links" id="navLinks">
            <a href="<?= BASE_URL ?>/" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Accueil</a>
            <a href="<?= BASE_URL ?>/services.php" class="<?= $currentPage === 'services' ? 'active' : '' ?>">Services</a>
            <a href="<?= BASE_URL ?>/articles.php" class="<?= $currentPage === 'articles' || $currentPage === 'article' ? 'active' : '' ?>">Articles</a>
            <a href="<?= BASE_URL ?>/about.php" class="<?= $currentPage === 'about' ? 'active' : '' ?>">À Propos</a>
            <a href="<?= BASE_URL ?>/contact.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?> btn-nav">
                <i class="fas fa-envelope"></i> Contact
            </a>
        </div>

        <div class="nav-toggle" id="navToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>
<div class="nav-overlay" id="navOverlay"></div>

<?php
// Flash messages
$flash = getFlash();
if ($flash):
?>
<div style="position:fixed;top:90px;right:20px;z-index:9999;max-width:400px;">
    <div class="alert alert-<?= $flash['type'] ?>">
        <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'exclamation-circle' : 'info-circle') ?>"></i>
        <?= $flash['message'] ?>
    </div>
</div>
<?php endif; ?>
