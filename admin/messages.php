<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
requireAdmin();

$adminPageTitle = 'Messages';

// Mark as read
if (isset($_GET['read']) && (int)$_GET['read'] > 0) {
    $pdo->prepare("UPDATE contacts SET is_read = 1 WHERE id = ?")->execute([(int)$_GET['read']]);
    redirect(ADMIN_URL . '/messages.php');
}

// Delete message
if (isset($_GET['delete']) && (int)$_GET['delete'] > 0) {
    $pdo->prepare("DELETE FROM contacts WHERE id = ?")->execute([(int)$_GET['delete']]);
    setFlash('success', 'Message supprimé.');
    redirect(ADMIN_URL . '/messages.php');
}

// Mark all as read
if (isset($_GET['readall'])) {
    $pdo->query("UPDATE contacts SET is_read = 1");
    setFlash('success', 'Tous les messages marqués comme lus.');
    redirect(ADMIN_URL . '/messages.php');
}

// Fetch messages
$messages = $pdo->query("SELECT * FROM contacts ORDER BY is_read ASC, created_at DESC")->fetchAll();
$unreadCount = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0")->fetchColumn();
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
        <div class="admin-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <div class="topbar-title">
                    <h2>Messages</h2>
                    <p><?= $unreadCount ?> message(s) non lu(s)</p>
                </div>
            </div>
            <div class="topbar-right">
                <?php if ($unreadCount > 0): ?>
                <a href="<?= ADMIN_URL ?>/messages.php?readall=1" class="btn-admin btn-admin-secondary" style="font-size:0.85rem;">
                    <i class="fas fa-check-double"></i> Tout marquer lu
                </a>
                <?php endif; ?>
                <div class="topbar-user">
                    <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
                    <span><?= sanitize($_SESSION['admin_name'] ?? 'Admin') ?></span>
                </div>
            </div>
        </div>

        <div class="admin-content">
            <?php $flash = getFlash(); if ($flash): ?>
            <div class="alert alert-<?= $flash['type'] ?>">
                <i class="fas fa-check-circle"></i> <?= $flash['message'] ?>
            </div>
            <?php endif; ?>

            <?php if (empty($messages)): ?>
                <div class="admin-card">
                    <div class="admin-card-body">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Aucun message reçu pour le moment.</p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                <div class="message-card <?= !$msg['is_read'] ? 'unread' : '' ?>">
                    <div class="message-header">
                        <div class="message-sender">
                            <h4>
                                <?= sanitize($msg['name']) ?>
                                <?php if (!$msg['is_read']): ?>
                                    <span class="badge-status badge-unread" style="margin-left:8px;">Nouveau</span>
                                <?php endif; ?>
                            </h4>
                            <p>
                                <i class="fas fa-envelope" style="margin-right:4px;"></i> <?= sanitize($msg['email']) ?>
                                <?php if ($msg['phone']): ?>
                                    &nbsp;·&nbsp; <i class="fas fa-phone" style="margin-right:4px;"></i> <?= sanitize($msg['phone']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span class="message-date">
                                <i class="far fa-clock"></i> <?= timeAgo($msg['created_at']) ?>
                            </span>
                            <div class="action-btns">
                                <?php if (!$msg['is_read']): ?>
                                <a href="<?= ADMIN_URL ?>/messages.php?read=<?= $msg['id'] ?>" class="btn-action" title="Marquer comme lu">
                                    <i class="fas fa-check"></i>
                                </a>
                                <?php endif; ?>
                                <a href="<?= ADMIN_URL ?>/messages.php?delete=<?= $msg['id'] ?>" class="btn-action delete confirm-delete" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="message-subject"><?= sanitize($msg['subject']) ?></div>
                    <div class="message-body"><?= nl2br(sanitize($msg['message'])) ?></div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>
</div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
