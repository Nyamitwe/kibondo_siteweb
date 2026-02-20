<?php
/**
 * Fonctions utilitaires
 */

/**
 * Rediriger vers une URL
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Sécuriser les entrées utilisateur
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Générer un slug à partir d'un titre
 */
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}

/**
 * Upload d'image
 */
function uploadImage($file, $directory = 'images/') {
    $uploadDir = UPLOAD_DIR . $directory;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'error' => 'Type de fichier non autorisé'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'error' => 'Fichier trop volumineux (max 5MB)'];
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $directory . $filename];
    }

    return ['success' => false, 'error' => 'Erreur lors de l\'upload'];
}

/**
 * Supprimer une image
 */
function deleteImage($filename) {
    $filepath = UPLOAD_DIR . $filename;
    if (file_exists($filepath)) {
        unlink($filepath);
    }
}

/**
 * Vérifier si l'admin est connecté
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Vérifier si l'admin a un droit spécifique
 * Les superadmins ont tous les droits
 */
function hasPermission($key) {
    if (!isAdminLoggedIn()) return false;
    if (($_SESSION['admin_role'] ?? '') === 'superadmin') return true;
    $perms = $_SESSION['admin_permissions'] ?? [];
    return in_array($key, $perms);
}

/**
 * Protéger une page par permission — redirige si non autorisé
 */
function requirePermission($key) {
    requireAdmin();
    if (!hasPermission($key)) {
        setFlash('danger', 'Accès refusé. Vous n\'avez pas les droits nécessaires.');
        redirect(ADMIN_URL . '/index.php');
    }
}

/**
 * Protéger une page admin
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        redirect(ADMIN_URL . '/login.php');
    }
}

/**
 * Formater le prix
 */
function formatPrice($price) {
    return number_format($price, 0, ',', ' ') . ' BIF';
}

/**
 * Tronquer le texte
 */
function truncate($text, $length = 150) {
    $text = strip_tags($text);
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Message flash
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Temps relatif
 */
function timeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    if ($diff->y > 0) return 'il y a ' . $diff->y . ' an' . ($diff->y > 1 ? 's' : '');
    if ($diff->m > 0) return 'il y a ' . $diff->m . ' mois';
    if ($diff->d > 0) return 'il y a ' . $diff->d . ' jour' . ($diff->d > 1 ? 's' : '');
    if ($diff->h > 0) return 'il y a ' . $diff->h . ' heure' . ($diff->h > 1 ? 's' : '');
    if ($diff->i > 0) return 'il y a ' . $diff->i . ' minute' . ($diff->i > 1 ? 's' : '');
    return 'à l\'instant';
}
