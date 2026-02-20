<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
requireAdmin();

$adminPageTitle = 'Paramètres';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Changement de mot de passe ---
    if (isset($_POST['change_password'])) {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Récupérer l'admin connecté
        $adminStmt = $pdo->prepare("SELECT password FROM admins WHERE id = ?");
        $adminStmt->execute([$_SESSION['admin_id']]);
        $adminData = $adminStmt->fetch();

        if (!password_verify($currentPassword, $adminData['password'])) {
            setFlash('danger', 'Mot de passe actuel incorrect.');
        } elseif (strlen($newPassword) < 6) {
            setFlash('danger', 'Le nouveau mot de passe doit contenir au moins 6 caractères.');
        } elseif ($newPassword !== $confirmPassword) {
            setFlash('danger', 'Les nouveaux mots de passe ne correspondent pas.');
        } else {
            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?")
                ->execute([$hashed, $_SESSION['admin_id']]);
            setFlash('success', 'Mot de passe modifié avec succès !');
        }
        redirect(ADMIN_URL . '/settings.php');
    }

    // --- Mise à jour des paramètres du site ---
    $settingsToUpdate = [
        'site_name', 'site_description', 'site_email', 'site_phone',
        'site_address', 'site_facebook', 'site_twitter', 'site_instagram',
        'site_linkedin', 'site_whatsapp', 'hero_title', 'hero_subtitle', 'about_text'
    ];

    $stmt = $pdo->prepare(
        "INSERT INTO settings (setting_key, setting_value)
         VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)"
    );

    foreach ($settingsToUpdate as $key) {
        $value = $_POST[$key] ?? '';
        $stmt->execute([$key, $value]);
    }

    setFlash('success', 'Paramètres enregistrés avec succès !');
    redirect(ADMIN_URL . '/settings.php');
}

// Load current settings
$settings = getAllSettings();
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
                    <h2>Paramètres</h2>
                    <p>Configuration de votre site</p>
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

            <form method="POST" class="admin-form">
                <!-- Informations Générales -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-info-circle" style="color:#6c63ff;margin-right:8px;"></i> Informations Générales</h3>
                    </div>
                    <div class="admin-card-body">
                        <div class="settings-grid">
                            <div class="form-group">
                                <label>Nom du Site</label>
                                <input type="text" name="site_name" class="form-control" value="<?= sanitize($settings['site_name'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="site_email" class="form-control" value="<?= sanitize($settings['site_email'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>Téléphone</label>
                                <input type="text" name="site_phone" class="form-control" value="<?= sanitize($settings['site_phone'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>Adresse</label>
                                <input type="text" name="site_address" class="form-control" value="<?= sanitize($settings['site_address'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Description du Site</label>
                            <textarea name="site_description" class="form-control" rows="2"><?= sanitize($settings['site_description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Hero Section -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-star" style="color:#f6ad55;margin-right:8px;"></i> Section Hero (Accueil)</h3>
                    </div>
                    <div class="admin-card-body">
                        <div class="form-group">
                            <label>Titre Hero</label>
                            <input type="text" name="hero_title" class="form-control" value="<?= sanitize($settings['hero_title'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Sous-titre Hero</label>
                            <textarea name="hero_subtitle" class="form-control" rows="2"><?= sanitize($settings['hero_subtitle'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- About -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-building" style="color:#48bb78;margin-right:8px;"></i> Section À Propos</h3>
                    </div>
                    <div class="admin-card-body">
                        <div class="form-group">
                            <label>Texte À Propos</label>
                            <textarea name="about_text" class="form-control" rows="4"><?= sanitize($settings['about_text'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Réseaux Sociaux -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h3><i class="fas fa-share-alt" style="color:#63b3ed;margin-right:8px;"></i> Réseaux Sociaux</h3>
                    </div>
                    <div class="admin-card-body">
                        <div class="settings-grid">
                            <div class="form-group">
                                <label><i class="fab fa-facebook" style="color:#1877f2;margin-right:6px;"></i> Facebook</label>
                                <input type="text" name="site_facebook" class="form-control" value="<?= sanitize($settings['site_facebook'] ?? '') ?>" placeholder="https://facebook.com/...">
                            </div>
                            <div class="form-group">
                                <label><i class="fab fa-twitter" style="color:#1da1f2;margin-right:6px;"></i> Twitter</label>
                                <input type="text" name="site_twitter" class="form-control" value="<?= sanitize($settings['site_twitter'] ?? '') ?>" placeholder="https://twitter.com/...">
                            </div>
                            <div class="form-group">
                                <label><i class="fab fa-instagram" style="color:#e4405f;margin-right:6px;"></i> Instagram</label>
                                <input type="text" name="site_instagram" class="form-control" value="<?= sanitize($settings['site_instagram'] ?? '') ?>" placeholder="https://instagram.com/...">
                            </div>
                            <div class="form-group">
                                <label><i class="fab fa-linkedin" style="color:#0077b5;margin-right:6px;"></i> LinkedIn</label>
                                <input type="text" name="site_linkedin" class="form-control" value="<?= sanitize($settings['site_linkedin'] ?? '') ?>" placeholder="https://linkedin.com/...">
                            </div>
                            <div class="form-group">
                                <label><i class="fab fa-whatsapp" style="color:#25d366;margin-right:6px;"></i> WhatsApp</label>
                                <input type="text" name="site_whatsapp" class="form-control" value="<?= sanitize($settings['site_whatsapp'] ?? '') ?>" placeholder="+257...">
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn-admin btn-admin-primary btn-lg">
                        <i class="fas fa-save"></i> Enregistrer les Paramètres
                    </button>
                </div>
            </form>

            <!-- Changer le mot de passe -->
            <div class="admin-card" style="margin-top:24px;">
                <div class="admin-card-header">
                    <h3><i class="fas fa-lock" style="color:#e53e3e;margin-right:8px;"></i> Sécurité — Changer le mot de passe</h3>
                </div>
                <div class="admin-card-body">
                    <form method="POST" class="admin-form">
                        <input type="hidden" name="change_password" value="1">
                        <div class="settings-grid">
                            <div class="form-group">
                                <label><i class="fas fa-key"></i> Mot de passe actuel</label>
                                <input type="password" name="current_password" class="form-control" placeholder="Votre mot de passe actuel" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-lock"></i> Nouveau mot de passe</label>
                                <input type="password" name="new_password" class="form-control" placeholder="Minimum 6 caractères" required minlength="6">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-lock"></i> Confirmer le mot de passe</label>
                                <input type="password" name="confirm_password" class="form-control" placeholder="Retapez le nouveau mot de passe" required minlength="6">
                            </div>
                        </div>
                        <div style="display:flex;justify-content:flex-end;margin-top:8px;">
                            <button type="submit" class="btn-admin btn-admin-primary">
                                <i class="fas fa-save"></i> Changer le mot de passe
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
