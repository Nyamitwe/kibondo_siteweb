<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
requireAdmin();

$adminPageTitle = 'Dashboard';

// Stats
$totalServices = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$activeServices = $pdo->query("SELECT COUNT(*) FROM services WHERE is_active = 1")->fetchColumn();
$totalArticles = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$publishedArticles = $pdo->query("SELECT COUNT(*) FROM articles WHERE is_published = 1")->fetchColumn();
$totalMessages = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$unreadMessages = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0")->fetchColumn();
$totalViews = $pdo->query("SELECT COALESCE(SUM(views), 0) FROM articles")->fetchColumn();

// Recent messages
$recentMessages = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Recent articles
$recentArticles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $adminPageTitle ?> | Admin Kibondo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>

<div class="admin-wrapper">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="admin-main">
        <!-- Top Bar -->
        <div class="admin-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="topbar-title">
                    <h2>Dashboard</h2>
                    <p>Vue d'ensemble de votre site</p>
                </div>
            </div>
            <div class="topbar-right">
                <a href="<?= BASE_URL ?>/" target="_blank" class="topbar-link">
                    <i class="fas fa-external-link-alt"></i> Voir le site
                </a>
                <div class="topbar-user">
                    <div class="topbar-avatar">
                        <?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?>
                    </div>
                    <span><?= sanitize($_SESSION['admin_name'] ?? 'Admin') ?></span>
                </div>
            </div>
        </div>

        <div class="admin-content">
            <?php
            $flash = getFlash();
            if ($flash):
            ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'info-circle' ?>"></i>
                <?= $flash['message'] ?>
            </div>
            <?php endif; ?>

            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $totalServices ?></h3>
                        <p>Services (<?= $activeServices ?> actifs)</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $totalArticles ?></h3>
                        <p>Articles (<?= $publishedArticles ?> publiés)</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $totalMessages ?></h3>
                        <p>Messages (<?= $unreadMessages ?> non lus)</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= number_format($totalViews) ?></h3>
                        <p>Vues totales</p>
                    </div>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                <!-- Recent Messages -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-envelope" style="color:#6c63ff;margin-right:8px;"></i> Messages Récents</h3>
                        <a href="<?= ADMIN_URL ?>/messages.php" class="btn-admin btn-admin-secondary" style="font-size:0.82rem;padding:6px 14px;">
                            Voir tout
                        </a>
                    </div>
                    <div class="admin-card-body" style="padding:16px;">
                        <?php if (empty($recentMessages)): ?>
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Aucun message</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recentMessages as $msg): ?>
                            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid #f7fafc;">
                                <div style="width:38px;height:38px;min-width:38px;border-radius:50%;background:<?= $msg['is_read'] ? '#f7fafc' : 'rgba(108,99,255,0.1)' ?>;display:flex;align-items:center;justify-content:center;color:<?= $msg['is_read'] ? '#a0aec0' : '#6c63ff' ?>;font-size:0.85rem;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-weight:600;font-size:0.88rem;color:#1a1a2e;"><?= sanitize($msg['name']) ?></div>
                                    <div style="font-size:0.82rem;color:#718096;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= sanitize($msg['subject']) ?></div>
                                </div>
                                <div style="font-size:0.75rem;color:#a0aec0;white-space:nowrap;"><?= timeAgo($msg['created_at']) ?></div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Articles -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-newspaper" style="color:#63b3ed;margin-right:8px;"></i> Articles Récents</h3>
                        <a href="<?= ADMIN_URL ?>/articles.php" class="btn-admin btn-admin-secondary" style="font-size:0.82rem;padding:6px 14px;">
                            Voir tout
                        </a>
                    </div>
                    <div class="admin-card-body" style="padding:16px;">
                        <?php if (empty($recentArticles)): ?>
                            <div class="empty-state">
                                <i class="fas fa-newspaper"></i>
                                <p>Aucun article</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recentArticles as $art): ?>
                            <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid #f7fafc;">
                                <div style="flex:1;min-width:0;">
                                    <div style="font-weight:600;font-size:0.88rem;color:#1a1a2e;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= sanitize($art['title']) ?></div>
                                    <div style="font-size:0.78rem;color:#a0aec0;"><?= timeAgo($art['created_at']) ?> · <?= $art['views'] ?> vues</div>
                                </div>
                                <span class="badge-status <?= $art['is_published'] ? 'badge-active' : 'badge-draft' ?>">
                                    <?= $art['is_published'] ? 'Publié' : 'Brouillon' ?>
                                </span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
