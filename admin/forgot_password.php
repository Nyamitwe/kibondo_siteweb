<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/mailer.php';

if (isAdminLoggedIn()) {
    redirect(ADMIN_URL . '/index.php');
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Veuillez saisir une adresse email valide.';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id, username FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin) {
            // Delete old tokens for this email
            $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);

            // Also clean up all expired tokens
            $pdo->query("DELETE FROM password_resets WHERE expires_at < NOW()");

            // Generate secure token
            $token = bin2hex(random_bytes(32));
            $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Store token
            $stmt = $pdo->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
            $stmt->execute([$email, $token, $expiresAt]);

            // Build reset link
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'];
            $resetLink = $protocol . '://' . $host . BASE_URL . '/admin/reset_password.php?token=' . $token;

            // Send email via SMTP
            $siteName  = getSetting('site_name', 'Kibondo');
            $adminName = $admin['username'];
            $subject   = "Réinitialisation de votre mot de passe - $siteName";

            $emailContent = '
                <h2>🔑 Réinitialisation de mot de passe</h2>
                <p>Bonjour <strong>' . htmlspecialchars($adminName) . '</strong>,</p>
                <p>Vous avez demandé la réinitialisation de votre mot de passe sur <strong>' . htmlspecialchars($siteName) . '</strong>.</p>
                <p>Cliquez sur le bouton ci-dessous pour choisir un nouveau mot de passe :</p>

                <div style="text-align:center; margin: 30px 0;">
                    <a href="' . $resetLink . '" class="email-button">
                        🔑 Réinitialiser mon mot de passe
                    </a>
                </div>

                <div class="alert-box warning">
                    <strong>⏰ Attention :</strong> Ce lien expire dans <strong>1 heure</strong>.<br>
                    Si vous n\'avez pas demandé cette réinitialisation, ignorez simplement cet email.
                </div>

                <p style="font-size:12px; color:#999;">
                    Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :<br>
                    <span style="color:#1b5c6e; word-break:break-all;">' . htmlspecialchars($resetLink) . '</span>
                </p>';

            $mailSent = send_mail(
                [$email],
                $subject,
                $emailContent
            );

            if ($mailSent) {
                $success = true;
            } else {
                $error = 'Impossible d\'envoyer l\'email. Veuillez vérifier la configuration SMTP.';
            }
        } else {
            // Email introuvable dans la base de données
            $error = 'Aucun compte administrateur n\'est associé à cette adresse email.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié | Kibondo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>

<div class="admin-login">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <i class="fas fa-key"></i>
            </div>
            <h2>Mot de passe oublié</h2>
            <p>Saisissez votre email pour recevoir un lien de réinitialisation</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="text-align:center;padding:20px 0;">
                <div style="width:64px;height:64px;background:rgba(72,187,120,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                    <i class="fas fa-envelope-circle-check" style="font-size:1.6rem;color:#48bb78;"></i>
                </div>
                <h3 style="color:#1a1a2e;font-size:1.15rem;margin-bottom:10px;">Email envoyé !</h3>
                <p style="color:#718096;font-size:0.9rem;line-height:1.6;margin-bottom:8px;">
                    Si cette adresse est associée à un compte administrateur, 
                    un email contenant un lien de réinitialisation a été envoyé.
                </p>
                <p style="color:#a0aec0;font-size:0.82rem;">
                    <i class="fas fa-clock" style="margin-right:4px;"></i> Le lien expire dans 1 heure.
                </p>
                <p style="color:#a0aec0;font-size:0.82rem;margin-top:12px;">
                    <i class="fas fa-info-circle" style="margin-right:4px;"></i> 
                    Vérifiez votre boîte de réception et vos spams.
                </p>
            </div>
        <?php else: ?>
            <form method="POST" action="" class="admin-form">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="admin@kibondo.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required autofocus>
                </div>
                <button type="submit" class="btn-admin btn-admin-primary" style="width:100%;justify-content:center;padding:14px;font-size:1rem;">
                    <i class="fas fa-paper-plane"></i> Envoyer le lien
                </button>
            </form>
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
