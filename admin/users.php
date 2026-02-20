<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
requireAdmin();

// Seuls les superadmins peuvent accéder à cette page
if (($_SESSION['admin_role'] ?? '') !== 'superadmin') {
    setFlash('danger', 'Accès refusé. Cette page est réservée aux superadmins.');
    redirect(ADMIN_URL . '/index.php');
}

$adminPageTitle = 'Utilisateurs';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Liste de tous les privilèges disponibles
$allPermissions = [
    'services'  => ['icon' => 'fas fa-cogs',          'label' => 'Services',    'desc' => 'Ajouter, modifier, supprimer des services'],
    'articles'  => ['icon' => 'fas fa-newspaper',      'label' => 'Articles',    'desc' => 'Gérer les articles et publications'],
    'slides'    => ['icon' => 'fas fa-images',         'label' => 'Slides',      'desc' => 'Gérer les bannières et slides'],
    'messages'  => ['icon' => 'fas fa-envelope',       'label' => 'Messages',    'desc' => 'Lire et supprimer les messages de contact'],
    'faqs'      => ['icon' => 'fas fa-question-circle','label' => 'FAQ',         'desc' => 'Gérer les questions fréquentes'],
    'settings'  => ['icon' => 'fas fa-sliders-h',      'label' => 'Paramètres', 'desc' => 'Modifier les paramètres du site'],
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = sanitize($_POST['username'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $role      = in_array($_POST['role'] ?? '', ['superadmin', 'editor']) ? $_POST['role'] : 'editor';
    $password  = $_POST['password'] ?? '';
    $selectedPerms = isset($_POST['permissions']) && is_array($_POST['permissions'])
        ? array_filter($_POST['permissions'], fn($p) => array_key_exists($p, $allPermissions))
        : [];

    if ($_POST['form_action'] === 'add') {
        if (empty($password) || strlen($password) < 6) {
            setFlash('danger', 'Le mot de passe doit contenir au moins 6 caractères.');
            redirect(ADMIN_URL . '/users.php?action=add');
        }
        $check = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            setFlash('danger', 'Cet email est déjà utilisé.');
            redirect(ADMIN_URL . '/users.php?action=add');
        }
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO admins (username, email, password, role) VALUES (?, ?, ?, ?)")
            ->execute([$username, $email, $hashed, $role]);
        $newId = (int)$pdo->lastInsertId();

        // Sauvegarder les permissions (seulement pour les éditeurs)
        if ($role === 'editor') {
            $pdo->prepare("DELETE FROM permissions WHERE admin_id = ?")->execute([$newId]);
            $permStmt = $pdo->prepare("INSERT IGNORE INTO permissions (admin_id, perm_key) VALUES (?, ?)");
            foreach ($selectedPerms as $perm) {
                $permStmt->execute([$newId, $perm]);
            }
        }
        setFlash('success', 'Utilisateur créé avec succès !');
        redirect(ADMIN_URL . '/users.php');

    } elseif ($_POST['form_action'] === 'edit') {
        $editId = (int)$_POST['id'];
        if ($editId === (int)$_SESSION['admin_id'] && $role !== 'superadmin') {
            setFlash('danger', 'Vous ne pouvez pas modifier votre propre rôle.');
            redirect(ADMIN_URL . '/users.php');
        }
        if (!empty($password) && strlen($password) >= 6) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE admins SET username=?, email=?, password=?, role=? WHERE id=?")
                ->execute([$username, $email, $hashed, $role, $editId]);
        } else {
            $pdo->prepare("UPDATE admins SET username=?, email=?, role=? WHERE id=?")
                ->execute([$username, $email, $role, $editId]);
        }

        // Mettre à jour les permissions (seulement pour les éditeurs)
        $pdo->prepare("DELETE FROM permissions WHERE admin_id = ?")->execute([$editId]);
        if ($role === 'editor') {
            $permStmt = $pdo->prepare("INSERT IGNORE INTO permissions (admin_id, perm_key) VALUES (?, ?)");
            foreach ($selectedPerms as $perm) {
                $permStmt->execute([$editId, $perm]);
            }
        }

        // Mettre à jour la session si c'est l'utilisateur courant
        if ($editId === (int)$_SESSION['admin_id']) {
            $_SESSION['admin_permissions'] = array_values($selectedPerms);
        }

        setFlash('success', 'Utilisateur et permissions modifiés avec succès !');
        redirect(ADMIN_URL . '/users.php');
    }
}

// Handle delete
if ($action === 'delete' && $id > 0) {
    if ($id === (int)$_SESSION['admin_id']) {
        setFlash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');
        redirect(ADMIN_URL . '/users.php');
    }
    $pdo->prepare("DELETE FROM admins WHERE id = ?")->execute([$id]);
    setFlash('success', 'Utilisateur supprimé.');
    redirect(ADMIN_URL . '/users.php');
}

// Fetch user for editing
$editUser = null;
$editUserPerms = [];
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$id]);
    $editUser = $stmt->fetch();
    if (!$editUser) redirect(ADMIN_URL . '/users.php');

    $permStmt = $pdo->prepare("SELECT perm_key FROM permissions WHERE admin_id = ?");
    $permStmt->execute([$id]);
    $editUserPerms = $permStmt->fetchAll(PDO::FETCH_COLUMN);
}

// Fetch all admins with their permissions counts
$users = $pdo->query("
    SELECT a.*, COUNT(p.id) as perm_count
    FROM admins a
    LEFT JOIN permissions p ON a.id = p.admin_id
    GROUP BY a.id
    ORDER BY a.created_at DESC
")->fetchAll();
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
    <style>
        /* Grille de permissions */
        .perm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 12px;
            margin-top: 8px;
        }
        .perm-card {
            border: 2px solid #e8edf5;
            border-radius: 12px;
            padding: 14px 16px;
            cursor: pointer;
            transition: all .2s;
            background: #fff;
            position: relative;
        }
        .perm-card:hover {
            border-color: #6c63ff;
            background: rgba(108,99,255,0.04);
        }
        .perm-card input[type="checkbox"] {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #6c63ff;
        }
        .perm-card.checked {
            border-color: #6c63ff;
            background: rgba(108,99,255,0.06);
        }
        .perm-card .perm-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(108,99,255,0.1);
            color: #6c63ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            margin-bottom: 10px;
        }
        .perm-card .perm-label {
            font-weight: 700;
            color: #1a1a2e;
            font-size: 0.92rem;
            margin-bottom: 3px;
        }
        .perm-card .perm-desc {
            font-size: 0.78rem;
            color: #a0aec0;
            line-height: 1.4;
        }
        .perm-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .perm-section-header label {
            font-weight: 700;
            font-size: 0.95rem;
            color: #2d3748;
            margin: 0;
        }
        .perm-actions {
            display: flex;
            gap: 8px;
        }
        .perm-actions button {
            background: none;
            border: none;
            font-size: 0.8rem;
            color: #6c63ff;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 600;
        }
        .perm-actions button:hover {
            background: rgba(108,99,255,0.1);
        }
        .role-notice {
            display: none;
            background: rgba(246,173,85,0.08);
            border: 1.5px solid rgba(246,173,85,0.3);
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 16px;
            font-size: 0.85rem;
            color: #744210;
            align-items: center;
            gap: 10px;
        }
        .role-notice.visible { display: flex; }

        /* Badges permissions dans la liste */
        .perm-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(108,99,255,0.08);
            color: #6c63ff;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 20px;
            margin: 2px;
        }
    </style>
</head>
<body>

<div class="admin-wrapper">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="admin-main">
        <div class="admin-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                <div class="topbar-title">
                    <h2>Utilisateurs & Privilèges</h2>
                    <p>Gérer les comptes et permissions des administrateurs</p>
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
                <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i> <?= $flash['message'] ?>
            </div>
            <?php endif; ?>

            <?php if ($action === 'add' || $action === 'edit'): ?>
            <!-- Add/Edit Form -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="fas fa-<?= $action === 'add' ? 'user-plus' : 'user-shield' ?>" style="color:#6c63ff;margin-right:8px;"></i>
                        <?= $action === 'add' ? 'Nouvel Administrateur' : 'Modifier — ' . sanitize($editUser['username']) ?></h3>
                    <a href="<?= ADMIN_URL ?>/users.php" class="btn-admin btn-admin-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="admin-card-body">
                    <form method="POST" class="admin-form" id="userForm">
                        <input type="hidden" name="form_action" value="<?= $action ?>">
                        <?php if ($editUser): ?>
                            <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
                        <?php endif; ?>

                        <!-- Informations de base -->
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Nom d'utilisateur *</label>
                                <input type="text" name="username" class="form-control" value="<?= sanitize($editUser['username'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" name="email" class="form-control" value="<?= sanitize($editUser['email'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label>Rôle *</label>
                                <select name="role" class="form-control" id="roleSelect" onchange="togglePermissions()">
                                    <option value="editor" <?= (($editUser['role'] ?? 'editor') === 'editor') ? 'selected' : '' ?>>Éditeur (accès limité)</option>
                                    <option value="superadmin" <?= (($editUser['role'] ?? '') === 'superadmin') ? 'selected' : '' ?>>Super Admin (tous les droits)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label><?= $action === 'add' ? 'Mot de passe *' : 'Nouveau mot de passe (vide = inchangé)' ?></label>
                                <input type="password" name="password" class="form-control" placeholder="Minimum 6 caractères" <?= $action === 'add' ? 'required minlength="6"' : '' ?>>
                            </div>
                        </div>

                        <!-- Notice superadmin -->
                        <div class="role-notice <?= (($editUser['role'] ?? '') === 'superadmin') ? 'visible' : '' ?>" id="superadminNotice">
                            <i class="fas fa-crown" style="font-size:1.2rem;color:#f6ad55;"></i>
                            <span>Un <strong>Super Admin</strong> a accès à toutes les fonctionnalités sans restriction. Les permissions ci-dessous ne s'appliquent qu'aux <strong>Éditeurs</strong>.</span>
                        </div>

                        <!-- Section Permissions -->
                        <div id="permissionsSection" style="margin-top:20px;<?= (($editUser['role'] ?? '') === 'superadmin') ? 'opacity:0.4;pointer-events:none;' : '' ?>">
                            <div style="border-top:1px solid #f0f4f8;padding-top:20px;">
                                <div class="perm-section-header">
                                    <label><i class="fas fa-shield-alt" style="color:#6c63ff;margin-right:8px;"></i>Privilèges & Permissions</label>
                                    <div class="perm-actions">
                                        <button type="button" onclick="selectAllPerms(true)"><i class="fas fa-check-double"></i> Tout cocher</button>
                                        <button type="button" onclick="selectAllPerms(false)"><i class="fas fa-times"></i> Tout décocher</button>
                                    </div>
                                </div>
                                <p style="font-size:0.85rem;color:#a0aec0;margin-bottom:16px;margin-top:-4px;">
                                    Sélectionnez les sections auxquelles cet éditeur pourra accéder.
                                </p>
                                <div class="perm-grid">
                                    <?php foreach ($allPermissions as $key => $perm): ?>
                                    <?php $isChecked = in_array($key, $editUserPerms) || ($action === 'add' ? false : false); ?>
                                    <label class="perm-card <?= $isChecked ? 'checked' : '' ?>" id="perm-card-<?= $key ?>" for="perm_<?= $key ?>">
                                        <input type="checkbox"
                                               name="permissions[]"
                                               value="<?= $key ?>"
                                               id="perm_<?= $key ?>"
                                               <?= $isChecked ? 'checked' : '' ?>
                                               onchange="updatePermCard('<?= $key ?>', this.checked)">
                                        <div class="perm-icon"><i class="<?= $perm['icon'] ?>"></i></div>
                                        <div class="perm-label"><?= $perm['label'] ?></div>
                                        <div class="perm-desc"><?= $perm['desc'] ?></div>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions" style="margin-top:24px;">
                            <button type="submit" class="btn-admin btn-admin-primary">
                                <i class="fas fa-save"></i> <?= $action === 'add' ? 'Créer l\'utilisateur' : 'Enregistrer les modifications' ?>
                            </button>
                            <a href="<?= ADMIN_URL ?>/users.php" class="btn-admin btn-admin-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>

            <?php else: ?>
            <!-- Users List -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3><i class="fas fa-users" style="color:#6c63ff;margin-right:8px;"></i> Tous les Administrateurs (<?= count($users) ?>)</h3>
                    <a href="<?= ADMIN_URL ?>/users.php?action=add" class="btn-admin btn-admin-primary">
                        <i class="fas fa-plus"></i> Nouvel Administrateur
                    </a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Privileges</th>
                            <th>Créé le</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <?php
                        // Récupérer les permissions de cet utilisateur pour l'affichage
                        $uPermsStmt = $pdo->prepare("SELECT perm_key FROM permissions WHERE admin_id = ?");
                        $uPermsStmt->execute([$u['id']]);
                        $uPerms = $uPermsStmt->fetchAll(PDO::FETCH_COLUMN);
                        ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <div style="width:38px;height:38px;border-radius:50%;background:<?= $u['role'] === 'superadmin' ? 'rgba(246,173,85,0.15)' : 'rgba(108,99,255,0.1)' ?>;display:flex;align-items:center;justify-content:center;font-weight:700;color:<?= $u['role'] === 'superadmin' ? '#f6ad55' : '#6c63ff' ?>;font-size:1rem;">
                                        <?= strtoupper(substr($u['username'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div style="font-weight:600;color:#1a1a2e;"><?= sanitize($u['username']) ?></div>
                                        <?php if ($u['id'] === (int)$_SESSION['admin_id']): ?>
                                            <span style="font-size:0.72rem;color:#6c63ff;"><i class="fas fa-user"></i> Vous</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:0.88rem;color:#718096;"><?= sanitize($u['email']) ?></td>
                            <td>
                                <span class="badge-status <?= $u['role'] === 'superadmin' ? 'badge-active' : 'badge-draft' ?>">
                                    <?php if ($u['role'] === 'superadmin'): ?>
                                        <i class="fas fa-crown" style="margin-right:4px;"></i>Super Admin
                                    <?php else: ?>
                                        <i class="fas fa-user-edit" style="margin-right:4px;"></i>Éditeur
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($u['role'] === 'superadmin'): ?>
                                    <span style="font-size:0.8rem;color:#f6ad55;font-weight:600;"><i class="fas fa-star"></i> Tous les droits</span>
                                <?php elseif (empty($uPerms)): ?>
                                    <span style="font-size:0.8rem;color:#a0aec0;"><i class="fas fa-ban"></i> Aucun accès</span>
                                <?php else: ?>
                                    <div style="display:flex;flex-wrap:wrap;gap:4px;max-width:260px;">
                                        <?php foreach ($uPerms as $p):
                                            if (!isset($allPermissions[$p])) continue; ?>
                                        <span class="perm-badge">
                                            <i class="<?= $allPermissions[$p]['icon'] ?>"></i>
                                            <?= $allPermissions[$p]['label'] ?>
                                        </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td style="font-size:0.85rem;color:#718096;"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="<?= ADMIN_URL ?>/users.php?action=edit&id=<?= $u['id'] ?>" class="btn-action" title="Modifier les permissions">
                                        <i class="fas fa-user-shield"></i>
                                    </a>
                                    <?php if ($u['id'] !== (int)$_SESSION['admin_id']): ?>
                                    <a href="<?= ADMIN_URL ?>/users.php?action=delete&id=<?= $u['id'] ?>" class="btn-action delete confirm-delete" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
<script>
function togglePermissions() {
    const role = document.getElementById('roleSelect').value;
    const section = document.getElementById('permissionsSection');
    const notice = document.getElementById('superadminNotice');
    if (role === 'superadmin') {
        section.style.opacity = '0.4';
        section.style.pointerEvents = 'none';
        notice.classList.add('visible');
    } else {
        section.style.opacity = '1';
        section.style.pointerEvents = '';
        notice.classList.remove('visible');
    }
}

function updatePermCard(key, checked) {
    const card = document.getElementById('perm-card-' + key);
    if (checked) {
        card.classList.add('checked');
    } else {
        card.classList.remove('checked');
    }
}

function selectAllPerms(check) {
    document.querySelectorAll('.perm-grid input[type="checkbox"]').forEach(function(cb) {
        cb.checked = check;
        updatePermCard(cb.value, check);
    });
}
</script>
</body>
</html>
