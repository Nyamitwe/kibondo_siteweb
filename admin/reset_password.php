<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

if (isAdminLoggedIn()) {
    redirect(ADMIN_URL . '/index.php');
}

$token = trim($_GET['token'] ?? '');
$error = '';
$validToken = false;
$tokenEmail = '';

// Verify token
if (empty($token)) {
    $error = 'Token de réinitialisation manquant.';
} else {
    $stmt = $pdo->prepare("SELECT * FROM password_resets WHERE token = ?");
    $stmt->execute([$token]);
    $reset = $stmt->fetch();

    if ($reset && strtotime($reset['expires_at']) > time()) {
        $validToken = true;
        $tokenEmail = $reset['email'];
    } else {
        $error = 'Ce lien de réinitialisation est invalide ou a expiré. Veuillez en demander un nouveau.';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken) {
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if (empty($password) || strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif ($password !== $passwordConfirm) {
        $error = 'Les mots de passe ne correspondent pas.';
    } else {
        // Update password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, $tokenEmail]);

        // Delete all tokens for this email
        $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$tokenEmail]);

        // Clean up expired tokens
        $pdo->query("DELETE FROM password_resets WHERE expires_at < NOW()");

        setFlash('success', 'Votre mot de passe a été réinitialisé avec succès ! Connectez-vous avec votre nouveau mot de passe.');
        redirect(ADMIN_URL . '/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe | Kibondo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>

<div class="admin-login">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <i class="fas fa-lock-open"></i>
            </div>
            <h2>Nouveau mot de passe</h2>
            <p>Choisissez un mot de passe sécurisé</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if ($validToken): ?>
            <div style="background:rgba(108,99,255,0.06);border-radius:10px;padding:12px 16px;margin-bottom:24px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-user-circle" style="color:#6c63ff;font-size:1.2rem;"></i>
                <span style="font-size:0.88rem;color:#2d3748;font-weight:500;"><?= sanitize($tokenEmail) ?></span>
            </div>

            <form method="POST" action="" class="admin-form">
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Nouveau mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Minimum 6 caractères" required minlength="6" autofocus>
                </div>
                <div class="form-group">
                    <label for="password_confirm"><i class="fas fa-lock"></i> Confirmer le mot de passe</label>
                    <input type="password" id="password_confirm" name="password_confirm" class="form-control" placeholder="Retapez le mot de passe" required minlength="6">
                </div>
                <button type="submit" class="btn-admin btn-admin-primary" style="width:100%;justify-content:center;padding:14px;font-size:1rem;">
                    <i class="fas fa-save"></i> Enregistrer le mot de passe
                </button>
            </form>
        <?php else: ?>
            <div style="text-align:center;padding:20px 0;">
                <a href="<?= ADMIN_URL ?>/forgot_password.php" class="btn-admin btn-admin-primary" style="text-decoration:none;">
                    <i class="fas fa-redo"></i> Demander un nouveau lien
                </a>
            </div>
        <?php endif; ?>

        <div style="text-align:center;margin-top:24px;">
            <a href="<?= ADMIN_URL ?>/login.php" style="color:#718096;font-size:0.88rem;text-decoration:none;">
                <i class="fas fa-arrow-left"></i> Retour à la connexion
            </a>
        </div>
    </div>
</div>

</body>
</html>
