<?php
$currentAdminPage = basename($_SERVER['PHP_SELF'], '.php');

// Count unread messages
$unreadMessages = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0")->fetchColumn();
$isSuperAdmin   = ($_SESSION['admin_role'] ?? '') === 'superadmin';
?>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <span class="brand-icon"><i class="fas fa-bolt"></i></span>
            <div>
                Kibondo
                <small>Panel Admin</small>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-nav-label">Principal</div>
        <a href="<?= ADMIN_URL ?>/index.php" class="<?= $currentAdminPage === 'index' ? 'active' : '' ?>">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        <div class="sidebar-nav-label">Contenu</div>
        <?php if ($isSuperAdmin || hasPermission('services')): ?>
        <a href="<?= ADMIN_URL ?>/services.php" class="<?= $currentAdminPage === 'services' ? 'active' : '' ?>">
            <i class="fas fa-cogs"></i> Services
        </a>
        <?php endif; ?>
        <?php if ($isSuperAdmin || hasPermission('articles')): ?>
        <a href="<?= ADMIN_URL ?>/articles.php" class="<?= $currentAdminPage === 'articles' ? 'active' : '' ?>">
            <i class="fas fa-newspaper"></i> Articles
        </a>
        <?php endif; ?>
        <?php if ($isSuperAdmin || hasPermission('slides')): ?>
        <a href="<?= ADMIN_URL ?>/slides.php" class="<?= $currentAdminPage === 'slides' ? 'active' : '' ?>">
            <i class="fas fa-images"></i> Slides
        </a>
        <?php endif; ?>

        <div class="sidebar-nav-label">Communication</div>
        <?php if ($isSuperAdmin || hasPermission('messages')): ?>
        <a href="<?= ADMIN_URL ?>/messages.php" class="<?= $currentAdminPage === 'messages' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Messages
            <?php if ($unreadMessages > 0): ?>
                <span class="badge"><?= $unreadMessages ?></span>
            <?php endif; ?>
        </a>
        <?php endif; ?>
        <?php if ($isSuperAdmin || hasPermission('faqs')): ?>
        <a href="<?= ADMIN_URL ?>/faqs.php" class="<?= $currentAdminPage === 'faqs' ? 'active' : '' ?>">
            <i class="fas fa-question-circle"></i> FAQ
        </a>
        <?php endif; ?>

        <div class="sidebar-nav-label">Configuration</div>
        <?php if ($isSuperAdmin || hasPermission('settings')): ?>
        <a href="<?= ADMIN_URL ?>/settings.php" class="<?= $currentAdminPage === 'settings' ? 'active' : '' ?>">
            <i class="fas fa-sliders-h"></i> Paramètres
        </a>
        <?php endif; ?>
        <?php if ($isSuperAdmin): ?>
        <a href="<?= ADMIN_URL ?>/users.php" class="<?= $currentAdminPage === 'users' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Utilisateurs
        </a>
        <?php endif; ?>

        <div style="padding:16px 24px;margin-top:20px;border-top:1px solid rgba(255,255,255,0.06);">
            <a href="<?= BASE_URL ?>/" target="_blank" style="color:rgba(255,255,255,0.4);font-size:0.85rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-external-link-alt"></i> Voir le site
            </a>
        </div>
        <div style="padding:0 24px 16px;">
            <a href="<?= ADMIN_URL ?>/logout.php" style="color:rgba(229,62,62,0.7);font-size:0.85rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </nav>
</aside>
