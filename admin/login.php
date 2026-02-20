<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

if (isAdminLoggedIn()) {
    redirect(ADMIN_URL . '/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']    = $admin['id'];
            $_SESSION['admin_name']  = $admin['username'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role']  = $admin['role'] ?? 'editor';

            // Charger les permissions de cet utilisateur
            $permStmt = $pdo->prepare("SELECT perm_key FROM permissions WHERE admin_id = ?");
            $permStmt->execute([$admin['id']]);
            $_SESSION['admin_permissions'] = $permStmt->fetchAll(PDO::FETCH_COLUMN);

            setFlash('success', 'Bienvenue, ' . $admin['username'] . ' !');
            redirect(ADMIN_URL . '/index.php');
        } else {
            $error = 'Email ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin | Kibondo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>

<div class="admin-login">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo">
                <i class="fas fa-bolt"></i>
            </div>
            <h2>Espace Admin</h2>
            <p>Connectez-vous pour gérer votre site</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="admin-form">
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="admin@kibondo.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="fas fa-sign-in-alt"></i> Se Connecter
            </button>
        </form>

        <div style="text-align:center;margin-top:20px;">
            <a href="<?= ADMIN_URL ?>/forgot_password.php" style="color:#6c63ff;font-size:0.88rem;font-weight:500;text-decoration:none;">
                <i class="fas fa-key" style="margin-right:4px;"></i> Mot de passe oublié ?
            </a>
        </div>

        <div style="text-align:center;margin-top:16px;">
            <a href="<?= BASE_URL ?>/" style="color:#718096;font-size:0.88rem;text-decoration:none;">
                <i class="fas fa-arrow-left"></i> Retour au site
            </a>
        </div>
    </div>
</div>

</body>
</html>
