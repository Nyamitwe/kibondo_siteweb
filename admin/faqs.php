<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
requireAdmin();

$adminPageTitle = 'FAQ';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question   = sanitize($_POST['question'] ?? '');
    $answer     = $_POST['answer'] ?? '';  // Autorise le HTML dans la réponse
    $category   = sanitize($_POST['category'] ?? '');
    $is_active  = isset($_POST['is_active']) ? 1 : 0;
    $sort_order = (int)($_POST['sort_order'] ?? 0);

    if ($_POST['form_action'] === 'add') {
        $sql = "INSERT INTO faqs (question, answer, category, is_active, sort_order) VALUES (?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([$question, $answer, $category, $is_active, $sort_order]);
        setFlash('success', 'Question ajoutée avec succès !');
        redirect(ADMIN_URL . '/faqs.php');
    } elseif ($_POST['form_action'] === 'edit') {
        $editId = (int)$_POST['id'];
        $sql = "UPDATE faqs SET question=?, answer=?, category=?, is_active=?, sort_order=? WHERE id=?";
        $pdo->prepare($sql)->execute([$question, $answer, $category, $is_active, $sort_order, $editId]);
        setFlash('success', 'Question modifiée avec succès !');
        redirect(ADMIN_URL . '/faqs.php');
    }
}

// Handle delete
if ($action === 'delete' && $id > 0) {
    $pdo->prepare("DELETE FROM faqs WHERE id = ?")->execute([$id]);
    setFlash('success', 'Question supprimée.');
    redirect(ADMIN_URL . '/faqs.php');
}

// Fetch faq for editing
$editFaq = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM faqs WHERE id = ?");
    $stmt->execute([$id]);
    $editFaq = $stmt->fetch();
    if (!$editFaq) redirect(ADMIN_URL . '/faqs.php');
}

// Fetch all faqs
$faqs = $pdo->query("SELECT * FROM faqs ORDER BY sort_order ASC, id ASC")->fetchAll();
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
                    <h2>FAQ</h2>
                    <p>Gérer les questions fréquemment posées</p>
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
                        <?= $action === 'add' ? 'Nouvelle Question' : 'Modifier la Question' ?></h3>
                    <a href="<?= ADMIN_URL ?>/faqs.php" class="btn-admin btn-admin-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="admin-card-body">
                    <form method="POST" class="admin-form">
                        <input type="hidden" name="form_action" value="<?= $action ?>">
                        <?php if ($editFaq): ?>
                            <input type="hidden" name="id" value="<?= $editFaq['id'] ?>">
                        <?php endif; ?>

                        <div class="form-group">
                            <label>Question *</label>
                            <input type="text" name="question" class="form-control" value="<?= sanitize($editFaq['question'] ?? '') ?>" required placeholder="Ex: Comment nous contacter ?">
                        </div>

                        <div class="form-group">
                            <label>Réponse *</label>
                            <textarea name="answer" class="form-control" rows="5" required placeholder="Réponse détaillée..."><?= htmlspecialchars($editFaq['answer'] ?? '') ?></textarea>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Catégorie (optionnel)</label>
                                <input type="text" name="category" class="form-control" placeholder="Ex: Général" value="<?= sanitize($editFaq['category'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>Ordre d'affichage</label>
                                <input type="number" name="sort_order" class="form-control" value="<?= $editFaq['sort_order'] ?? 0 ?>">
                            </div>
                            <div class="form-group" style="padding-top:28px;">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" id="is_active" <?= (!$editFaq || $editFaq['is_active']) ? 'checked' : '' ?>>
                                    <label for="is_active" style="margin:0;">Visible sur le site</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-admin btn-admin-primary">
                                <i class="fas fa-save"></i> <?= $action === 'add' ? 'Ajouter' : 'Enregistrer' ?>
                            </button>
                            <a href="<?= ADMIN_URL ?>/faqs.php" class="btn-admin btn-admin-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>

            <?php else: ?>
            <!-- FAQ List -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="fas fa-question-circle" style="color:#6c63ff;margin-right:8px;"></i> Toutes les Questions (<?= count($faqs) ?>)</h3>
                    <a href="<?= ADMIN_URL ?>/faqs.php?action=add" class="btn-admin btn-admin-primary">
                        <i class="fas fa-plus"></i> Nouvelle Question
                    </a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Question</th>
                            <th>Catégorie</th>
                            <th>Statut</th>
                            <th>Ordre</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($faqs)): ?>
                        <tr>
                            <td colspan="5" class="text-center" style="padding:40px;">Aucune question ajoutée.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($faqs as $f): ?>
                        <tr>
                            <td style="max-width:400px;">
                                <div style="font-weight:600;color:#1a1a2e;"><?= sanitize($f['question']) ?></div>
                                <div style="font-size:0.82rem;color:#a0aec0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:380px;"><?= truncate(strip_tags($f['answer']), 80) ?></div>
                            </td>
                            <td><?= $f['category'] ? sanitize($f['category']) : '—' ?></td>
                            <td>
                                <span class="badge-status <?= $f['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $f['is_active'] ? 'Visible' : 'Masqué' ?>
                                </span>
                            </td>
                            <td><?= $f['sort_order'] ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="<?= ADMIN_URL ?>/faqs.php?action=edit&id=<?= $f['id'] ?>" class="btn-action" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= ADMIN_URL ?>/faqs.php?action=delete&id=<?= $f['id'] ?>" class="btn-action delete confirm-delete" title="Supprimer">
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
