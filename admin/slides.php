<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
requireAdmin();

$adminPageTitle = 'Slides';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = sanitize($_POST['title'] ?? '');
    $subtitle  = sanitize($_POST['subtitle'] ?? '');
    $link      = sanitize($_POST['link'] ?? '');
    $link_text = sanitize($_POST['link_text'] ?? 'En savoir plus');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);

    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        $upload = uploadImage($_FILES['image'], 'slides/');
        if ($upload['success']) {
            $image = $upload['filename'];
        }
    }

    if ($_POST['form_action'] === 'add') {
        $sql = "INSERT INTO slides (title, subtitle, image, link, link_text, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([$title, $subtitle, $image, $link, $link_text, $is_active, $sort_order]);
        setFlash('success', 'Slide ajouté avec succès !');
        redirect(ADMIN_URL . '/slides.php');
    } elseif ($_POST['form_action'] === 'edit') {
        $editId = (int)$_POST['id'];
        if ($image) {
            $oldImg = $pdo->prepare("SELECT image FROM slides WHERE id = ?");
            $oldImg->execute([$editId]);
            $old = $oldImg->fetchColumn();
            if ($old) deleteImage($old);
            $sql = "UPDATE slides SET title=?, subtitle=?, image=?, link=?, link_text=?, is_active=?, sort_order=? WHERE id=?";
            $pdo->prepare($sql)->execute([$title, $subtitle, $image, $link, $link_text, $is_active, $sort_order, $editId]);
        } else {
            $sql = "UPDATE slides SET title=?, subtitle=?, link=?, link_text=?, is_active=?, sort_order=? WHERE id=?";
            $pdo->prepare($sql)->execute([$title, $subtitle, $link, $link_text, $is_active, $sort_order, $editId]);
        }
        setFlash('success', 'Slide modifié avec succès !');
        redirect(ADMIN_URL . '/slides.php');
    }
}

// Handle delete
if ($action === 'delete' && $id > 0) {
    $img = $pdo->prepare("SELECT image FROM slides WHERE id = ?");
    $img->execute([$id]);
    $imgFile = $img->fetchColumn();
    if ($imgFile) deleteImage($imgFile);
    $pdo->prepare("DELETE FROM slides WHERE id = ?")->execute([$id]);
    setFlash('success', 'Slide supprimé.');
    redirect(ADMIN_URL . '/slides.php');
}

// Fetch slide for editing
$editSlide = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM slides WHERE id = ?");
    $stmt->execute([$id]);
    $editSlide = $stmt->fetch();
    if (!$editSlide) redirect(ADMIN_URL . '/slides.php');
}

// Fetch all slides
$slides = $pdo->query("SELECT * FROM slides ORDER BY sort_order ASC, id DESC")->fetchAll();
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
                    <h2>Slides</h2>
                    <p>Gérer les bannières et slides de la page d'accueil</p>
                </div>
            </div>
            <div class="topbar-right">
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

            <?php if ($action === 'add' || $action === 'edit'): ?>
            <!-- Add/Edit Form -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="fas fa-<?= $action === 'add' ? 'plus' : 'edit' ?>" style="color:#6c63ff;margin-right:8px;"></i>
                        <?= $action === 'add' ? 'Nouveau Slide' : 'Modifier le Slide' ?></h3>
                    <a href="<?= ADMIN_URL ?>/slides.php" class="btn-admin btn-admin-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="admin-card-body">
                    <form method="POST" enctype="multipart/form-data" class="admin-form">
                        <input type="hidden" name="form_action" value="<?= $action ?>">
                        <?php if ($editSlide): ?>
                            <input type="hidden" name="id" value="<?= $editSlide['id'] ?>">
                        <?php endif; ?>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Titre principal *</label>
                                <input type="text" name="title" class="form-control" value="<?= sanitize($editSlide['title'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Sous-titre</label>
                                <input type="text" name="subtitle" class="form-control" value="<?= sanitize($editSlide['subtitle'] ?? '') ?>">
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Lien (URL)</label>
                                <input type="text" name="link" class="form-control" placeholder="/kibondo/services.php" value="<?= sanitize($editSlide['link'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>Texte du bouton</label>
                                <input type="text" name="link_text" class="form-control" placeholder="En savoir plus" value="<?= sanitize($editSlide['link_text'] ?? 'En savoir plus') ?>">
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Ordre d'affichage</label>
                                <input type="number" name="sort_order" class="form-control" value="<?= $editSlide['sort_order'] ?? 0 ?>">
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*" data-preview="slideImagePreview">
                                <?php if ($editSlide && $editSlide['image']): ?>
                                    <img src="<?= UPLOAD_URL . sanitize($editSlide['image']) ?>" class="image-preview" id="slideImagePreview">
                                <?php else: ?>
                                    <img src="" class="image-preview" id="slideImagePreview" style="display:none;">
                                <?php endif; ?>
                            </div>
                            <div class="form-group" style="padding-top:28px;">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" id="is_active" <?= (!$editSlide || $editSlide['is_active']) ? 'checked' : '' ?>>
                                    <label for="is_active" style="margin:0;">Actif</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-admin btn-admin-primary">
                                <i class="fas fa-save"></i> <?= $action === 'add' ? 'Ajouter' : 'Enregistrer' ?>
                            </button>
                            <a href="<?= ADMIN_URL ?>/slides.php" class="btn-admin btn-admin-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>

            <?php else: ?>
            <!-- Slides List -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="fas fa-images" style="color:#6c63ff;margin-right:8px;"></i> Tous les Slides (<?= count($slides) ?>)</h3>
                    <a href="<?= ADMIN_URL ?>/slides.php?action=add" class="btn-admin btn-admin-primary">
                        <i class="fas fa-plus"></i> Nouveau Slide
                    </a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Slide</th>
                            <th>Sous-titre</th>
                            <th>Statut</th>
                            <th>Ordre</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($slides)): ?>
                        <tr>
                            <td colspan="5" class="text-center" style="padding:40px;">Aucun slide ajouté.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($slides as $s): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <?php if ($s['image']): ?>
                                        <img src="<?= UPLOAD_URL . sanitize($s['image']) ?>" class="table-image">
                                    <?php else: ?>
                                        <div class="table-image-placeholder"><i class="fas fa-image"></i></div>
                                    <?php endif; ?>
                                    <strong><?= sanitize($s['title']) ?></strong>
                                </div>
                            </td>
                            <td><?= sanitize($s['subtitle'] ?? '—') ?></td>
                            <td>
                                <span class="badge-status <?= $s['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $s['is_active'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td><?= $s['sort_order'] ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="<?= ADMIN_URL ?>/slides.php?action=edit&id=<?= $s['id'] ?>" class="btn-action" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/slides.php?action=delete&id=<?= $s['id'] ?>" class="btn-action delete confirm-delete" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
