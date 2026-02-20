<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
requireAdmin();

$adminPageTitle = 'Articles';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories WHERE type = 'article' ORDER BY name ASC")->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $excerpt = sanitize($_POST['excerpt'] ?? '');
    $content = $_POST['content'] ?? '';
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    $slug = slugify($title);

    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        $upload = uploadImage($_FILES['image'], 'articles/');
        if ($upload['success']) {
            $image = $upload['filename'];
        }
    }

    if ($_POST['form_action'] === 'add') {
        $sql = "INSERT INTO articles (category_id, admin_id, title, slug, excerpt, content, image, is_published) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([$category_id, $_SESSION['admin_id'], $title, $slug, $excerpt, $content, $image, $is_published]);
        setFlash('success', 'Article ajouté avec succès !');
        redirect(ADMIN_URL . '/articles.php');
    } elseif ($_POST['form_action'] === 'edit') {
        $editId = (int)$_POST['id'];
        if ($image) {
            $oldImage = $pdo->prepare("SELECT image FROM articles WHERE id = ?");
            $oldImage->execute([$editId]);
            $old = $oldImage->fetchColumn();
            if ($old) deleteImage($old);

            $sql = "UPDATE articles SET category_id=?, title=?, slug=?, excerpt=?, content=?, image=?, is_published=? WHERE id=?";
            $pdo->prepare($sql)->execute([$category_id, $title, $slug, $excerpt, $content, $image, $is_published, $editId]);
        } else {
            $sql = "UPDATE articles SET category_id=?, title=?, slug=?, excerpt=?, content=?, is_published=? WHERE id=?";
            $pdo->prepare($sql)->execute([$category_id, $title, $slug, $excerpt, $content, $is_published, $editId]);
        }
        setFlash('success', 'Article modifié avec succès !');
        redirect(ADMIN_URL . '/articles.php');
    }
}

// Handle delete
if ($action === 'delete' && $id > 0) {
    $img = $pdo->prepare("SELECT image FROM articles WHERE id = ?");
    $img->execute([$id]);
    $imgFile = $img->fetchColumn();
    if ($imgFile) deleteImage($imgFile);

    $pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([$id]);
    setFlash('success', 'Article supprimé.');
    redirect(ADMIN_URL . '/articles.php');
}

// Fetch article for editing
$editArticle = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $editArticle = $stmt->fetch();
    if (!$editArticle) redirect(ADMIN_URL . '/articles.php');
}

// Fetch all articles
$articles = $pdo->query("SELECT a.*, c.name as category_name FROM articles a LEFT JOIN categories c ON a.category_id = c.id ORDER BY a.created_at DESC")->fetchAll();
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
                    <h2>Articles</h2>
                    <p>Gérer vos articles et publications</p>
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
                    <h3><i class="fas fa-<?= $action === 'add' ? 'plus' : 'edit' ?>" style="color:#6c63ff;margin-right:8px;"></i> <?= $action === 'add' ? 'Nouvel Article' : 'Modifier l\'Article' ?></h3>
                    <a href="<?= ADMIN_URL ?>/articles.php" class="btn-admin btn-admin-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="admin-card-body">
                    <form method="POST" enctype="multipart/form-data" class="admin-form">
                        <input type="hidden" name="form_action" value="<?= $action ?>">
                        <?php if ($editArticle): ?>
                            <input type="hidden" name="id" value="<?= $editArticle['id'] ?>">
                        <?php endif; ?>

                        <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Titre de l'Article *</label>
                                <input type="text" name="title" class="form-control" value="<?= sanitize($editArticle['title'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Catégorie</label>
                                <select name="category_id" class="form-control">
                                    <option value="">Sans catégorie</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($editArticle && $editArticle['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                        <?= sanitize($cat['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Résumé (Excerpt)</label>
                            <textarea name="excerpt" class="form-control" rows="2" placeholder="Court résumé de l'article..."><?= sanitize($editArticle['excerpt'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Contenu *</label>
                            <textarea name="content" class="form-control" rows="12" required placeholder="Contenu de l'article (HTML supporté)..."><?= $editArticle['content'] ?? '' ?></textarea>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*" data-preview="imagePreview">
                                <?php if ($editArticle && $editArticle['image']): ?>
                                    <img src="<?= UPLOAD_URL . sanitize($editArticle['image']) ?>" class="image-preview" id="imagePreview">
                                <?php else: ?>
                                    <img src="" class="image-preview" id="imagePreview" style="display:none;">
                                <?php endif; ?>
                            </div>
                            <div class="form-group" style="padding-top:28px;">
                                <div class="form-check">
                                    <input type="checkbox" name="is_published" id="is_published" <?= (!$editArticle || $editArticle['is_published']) ? 'checked' : '' ?>>
                                    <label for="is_published" style="margin:0;">Publier l'article</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-admin btn-admin-primary">
                                <i class="fas fa-save"></i> <?= $action === 'add' ? 'Publier' : 'Enregistrer' ?>
                            </button>
                            <a href="<?= ADMIN_URL ?>/articles.php" class="btn-admin btn-admin-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>

            <?php else: ?>
            <!-- Articles List -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="fas fa-newspaper" style="color:#6c63ff;margin-right:8px;"></i> Tous les Articles (<?= count($articles) ?>)</h3>
                    <a href="<?= ADMIN_URL ?>/articles.php?action=add" class="btn-admin btn-admin-primary">
                        <i class="fas fa-plus"></i> Nouvel Article
                    </a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Article</th>
                            <th>Catégorie</th>
                            <th>Statut</th>
                            <th>Vues</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($articles)): ?>
                        <tr>
                            <td colspan="6" class="text-center" style="padding:40px;">Aucun article ajouté.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($articles as $a): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <?php if ($a['image']): ?>
                                        <img src="<?= UPLOAD_URL . sanitize($a['image']) ?>" class="table-image">
                                    <?php else: ?>
                                        <div class="table-image-placeholder"><i class="fas fa-newspaper"></i></div>
                                    <?php endif; ?>
                                    <div style="font-weight:600;color:#1a1a2e;max-width:250px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                        <?= sanitize($a['title']) ?>
                                    </div>
                                </div>
                            </td>
                            <td><?= sanitize($a['category_name'] ?? '—') ?></td>
                            <td>
                                <span class="badge-status <?= $a['is_published'] ? 'badge-active' : 'badge-draft' ?>">
                                    <?= $a['is_published'] ? 'Publié' : 'Brouillon' ?>
                                </span>
                            </td>
                            <td><?= $a['views'] ?></td>
                            <td style="font-size:0.85rem;color:#718096;"><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="<?= BASE_URL ?>/article.php?slug=<?= urlencode($a['slug']) ?>" class="btn-action" target="_blank" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/articles.php?action=edit&id=<?= $a['id'] ?>" class="btn-action" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/articles.php?action=delete&id=<?= $a['id'] ?>" class="btn-action delete confirm-delete" title="Supprimer">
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
