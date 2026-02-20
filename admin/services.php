<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
requireAdmin();

$adminPageTitle = 'Services';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories WHERE type = 'service' ORDER BY name ASC")->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $price = floatval($_POST['price'] ?? 0);
    $price_label = sanitize($_POST['price_label'] ?? '');
    $icon = sanitize($_POST['icon'] ?? 'fa-cogs');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    $slug = slugify($title);

    // Handle image upload
    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
        $upload = uploadImage($_FILES['image'], 'services/');
        if ($upload['success']) {
            $image = $upload['filename'];
        }
    }

    if ($_POST['form_action'] === 'add') {
        $sql = "INSERT INTO services (category_id, title, slug, description, price, price_label, image, icon, is_featured, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([$category_id, $title, $slug, $description, $price, $price_label, $image, $icon, $is_featured, $is_active, $sort_order]);
        setFlash('success', 'Service ajouté avec succès !');
        redirect(ADMIN_URL . '/services.php');
    } elseif ($_POST['form_action'] === 'edit') {
        $editId = (int)$_POST['id'];
        if ($image) {
            // Delete old image
            $oldImage = $pdo->prepare("SELECT image FROM services WHERE id = ?");
            $oldImage->execute([$editId]);
            $old = $oldImage->fetchColumn();
            if ($old) deleteImage($old);

            $sql = "UPDATE services SET category_id=?, title=?, slug=?, description=?, price=?, price_label=?, image=?, icon=?, is_featured=?, is_active=?, sort_order=? WHERE id=?";
            $pdo->prepare($sql)->execute([$category_id, $title, $slug, $description, $price, $price_label, $image, $icon, $is_featured, $is_active, $sort_order, $editId]);
        } else {
            $sql = "UPDATE services SET category_id=?, title=?, slug=?, description=?, price=?, price_label=?, icon=?, is_featured=?, is_active=?, sort_order=? WHERE id=?";
            $pdo->prepare($sql)->execute([$category_id, $title, $slug, $description, $price, $price_label, $icon, $is_featured, $is_active, $sort_order, $editId]);
        }
        setFlash('success', 'Service modifié avec succès !');
        redirect(ADMIN_URL . '/services.php');
    }
}

// Handle delete
if ($action === 'delete' && $id > 0) {
    $img = $pdo->prepare("SELECT image FROM services WHERE id = ?");
    $img->execute([$id]);
    $imgFile = $img->fetchColumn();
    if ($imgFile) deleteImage($imgFile);

    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
    setFlash('success', 'Service supprimé.');
    redirect(ADMIN_URL . '/services.php');
}

// Fetch service for editing
$editService = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $editService = $stmt->fetch();
    if (!$editService) redirect(ADMIN_URL . '/services.php');
}

// Fetch all services
$services = $pdo->query("SELECT s.*, c.name as category_name FROM services s LEFT JOIN categories c ON s.category_id = c.id ORDER BY s.sort_order ASC, s.created_at DESC")->fetchAll();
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
                    <h2>Services</h2>
                    <p>Gérer vos services et tarifs</p>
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
                    <h3><i class="fas fa-<?= $action === 'add' ? 'plus' : 'edit' ?>" style="color:#6c63ff;margin-right:8px;"></i> <?= $action === 'add' ? 'Nouveau Service' : 'Modifier le Service' ?></h3>
                    <a href="<?= ADMIN_URL ?>/services.php" class="btn-admin btn-admin-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="admin-card-body">
                    <form method="POST" enctype="multipart/form-data" class="admin-form">
                        <input type="hidden" name="form_action" value="<?= $action ?>">
                        <?php if ($editService): ?>
                            <input type="hidden" name="id" value="<?= $editService['id'] ?>">
                        <?php endif; ?>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Titre du Service *</label>
                                <input type="text" name="title" class="form-control" value="<?= sanitize($editService['title'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Catégorie</label>
                                <select name="category_id" class="form-control">
                                    <option value="">Sans catégorie</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($editService && $editService['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                        <?= sanitize($cat['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" rows="4" required><?= sanitize($editService['description'] ?? '') ?></textarea>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Prix (BIF)</label>
                                <input type="number" name="price" class="form-control" value="<?= $editService['price'] ?? 0 ?>" step="0.01">
                            </div>
                            <div class="form-group">
                                <label>Label Prix</label>
                                <input type="text" name="price_label" class="form-control" placeholder="Ex: À partir de" value="<?= sanitize($editService['price_label'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>Icône Font Awesome</label>
                                <input type="text" name="icon" class="form-control" placeholder="fa-cogs" value="<?= sanitize($editService['icon'] ?? 'fa-cogs') ?>">
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Ordre d'affichage</label>
                                <input type="number" name="sort_order" class="form-control" value="<?= $editService['sort_order'] ?? 0 ?>">
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image" class="form-control" accept="image/*" data-preview="imagePreview">
                                <?php if ($editService && $editService['image']): ?>
                                    <img src="<?= UPLOAD_URL . sanitize($editService['image']) ?>" class="image-preview" id="imagePreview">
                                <?php else: ?>
                                    <img src="" class="image-preview" id="imagePreview" style="display:none;">
                                <?php endif; ?>
                            </div>
                            <div class="form-group" style="padding-top:28px;">
                                <div class="form-check">
                                    <input type="checkbox" name="is_featured" id="is_featured" <?= ($editService && $editService['is_featured']) ? 'checked' : '' ?>>
                                    <label for="is_featured" style="margin:0;">En vedette</label>
                                </div>
                                <div class="form-check" style="margin-top:12px;">
                                    <input type="checkbox" name="is_active" id="is_active" <?= (!$editService || $editService['is_active']) ? 'checked' : '' ?>>
                                    <label for="is_active" style="margin:0;">Actif</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-admin btn-admin-primary">
                                <i class="fas fa-save"></i> <?= $action === 'add' ? 'Ajouter' : 'Enregistrer' ?>
                            </button>
                            <a href="<?= ADMIN_URL ?>/services.php" class="btn-admin btn-admin-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>

            <?php else: ?>
            <!-- Services List -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="fas fa-cogs" style="color:#6c63ff;margin-right:8px;"></i> Tous les Services (<?= count($services) ?>)</h3>
                    <a href="<?= ADMIN_URL ?>/services.php?action=add" class="btn-admin btn-admin-primary">
                        <i class="fas fa-plus"></i> Nouveau Service
                    </a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Statut</th>
                            <th>Ordre</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($services)): ?>
                        <tr>
                            <td colspan="6" class="text-center" style="padding:40px;">Aucun service ajouté.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($services as $s): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <div class="table-image-placeholder" style="width:42px;height:42px;min-width:42px;border-radius:10px;background:rgba(108,99,255,0.08);display:flex;align-items:center;justify-content:center;color:#6c63ff;font-size:1rem;">
                                        <i class="fas <?= sanitize($s['icon']) ?>"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:600;color:#1a1a2e;"><?= sanitize($s['title']) ?></div>
                                        <?php if ($s['is_featured']): ?>
                                            <span style="font-size:0.72rem;color:#f6ad55;"><i class="fas fa-star"></i> En vedette</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><?= sanitize($s['category_name'] ?? '—') ?></td>
                            <td style="font-weight:700;color:#6c63ff;"><?= formatPrice($s['price']) ?></td>
                            <td>
                                <span class="badge-status <?= $s['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $s['is_active'] ? 'Actif' : 'Inactif' ?>
                                </span>
                            </td>
                            <td><?= $s['sort_order'] ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="<?= ADMIN_URL ?>/services.php?action=edit&id=<?= $s['id'] ?>" class="btn-action" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/services.php?action=delete&id=<?= $s['id'] ?>" class="btn-action delete confirm-delete" title="Supprimer">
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
