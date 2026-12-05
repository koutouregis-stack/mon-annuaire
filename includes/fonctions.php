<?php
// ============================================
// FONCTIONS UTILITAIRES GLOBALES
// ============================================

/**
 * Nettoyer une chaîne de caractères
 */
function clean($input)
{
    if (is_array($input)) {
        return array_map('clean', $input);
    }
    // Vérifier si $input est null
    if ($input === null) {
        return '';
    }
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Générer un slug à partir d'une chaîne
 */
function slugify($string)
{
    $string = str_replace(
        ['à', 'â', 'ä', 'é', 'è', 'ê', 'ë', 'î', 'ï', 'ô', 'ö', 'ù', 'û', 'ü', 'ç'],
        ['a', 'a', 'a', 'e', 'e', 'e', 'e', 'i', 'i', 'o', 'o', 'u', 'u', 'u', 'c'],
        $string
    );
    $string = preg_replace('/[^a-zA-Z0-9\s-]/', '', $string);
    $string = preg_replace('/[\s-]+/', '-', $string);
    return strtolower(trim($string, '-'));
}

/**
 * Rediriger vers une URL
 */
function redirect($url)
{
    header("Location: " . $url);
    exit;
}

/**
 * Afficher un message flash
 */
function flash($key, $message = null)
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return true;
    }
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

/**
 * Vérifier si l'utilisateur est connecté
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Vérifier si l'utilisateur est admin
 */
function isAdmin()
{
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function requireValidCsrfToken()
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Requête refusée.');
    }
}

/**
 * Formater une date
 */
function formatDate($date, $format = 'd/m/Y')
{
    $timestamp = strtotime($date);
    return date($format, $timestamp);
}

/**
 * Tronquer un texte
 */
function truncate($text, $length = 150, $suffix = '...')
{
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Générer une URL SEO
 */
function url($slug, $type = 'listing')
{
    if ($type === 'listing') {
        return SITE_URL . 'fiche/' . $slug;
    } elseif ($type === 'category') {
        return SITE_URL . 'categorie/' . $slug;
    }
    return SITE_URL . $slug;
}

/**
 * Sécuriser un mot de passe
 */
function hashPassword($password)
{
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Vérifier un mot de passe
 */
function verifyPassword($password, $hash)
{
    return password_verify($password, $hash);
}

/**
 * Télécharger un fichier
 */
function uploadFile($file, $target_dir, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'])
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed_types)) {
        return false;
    }

    $filename = uniqid() . '.' . $extension;
    $target_path = $target_dir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target_path)) {
        return false;
    }

    return $filename;
}

/**
 * Obtenir l'icône d'une catégorie
 */
function getCategoryIcon($icon)
{
    return is_string($icon) && preg_match('/\Abi-[a-z0-9-]+\z/', $icon)
        ? $icon
        : 'bi-building';
}

/**
 * Obtenir le nom du statut
 */
function getStatusBadge($status)
{
    $badges = [
        'pending' => 'warning',
        'active' => 'success',
        'inactive' => 'danger'
    ];
    $labels = [
        'pending' => 'En attente',
        'active' => 'Actif',
        'inactive' => 'Inactif'
    ];
    $badge = $badges[$status] ?? 'secondary';
    $label = $labels[$status] ?? $status;
    return '<span class="badge bg-' . $badge . '">' . $label . '</span>';
}

/**
 * Debug function
 */
function debug($data)
{
    if (DEBUG_MODE) {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }
}

/**
 * Uploader un fichier image
 */
function uploadImage($file, $target_dir, $max_size = MAX_FILE_SIZE)
{
    // Vérifier les erreurs
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Erreur lors du téléchargement'];
    }

    // Vérifier la taille
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'Le fichier est trop volumineux (max ' . ($max_size / 1024 / 1024) . ' Mo)'];
    }

    // Vérifier l'extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Format de fichier non autorisé (JPG, PNG, GIF, WEBP)'];
    }

    // Vérifier le MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime_type, ALLOWED_MIME_TYPES)) {
        return ['success' => false, 'message' => 'Type de fichier non autorisé'];
    }

    // Générer un nom unique
    $filename = uniqid() . '.' . $extension;
    $target_path = $target_dir . $filename;

    // Créer le dossier s'il n'existe pas
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    // Déplacer le fichier
    if (!move_uploaded_file($file['tmp_name'], $target_path)) {
        return ['success' => false, 'message' => 'Erreur lors du déplacement du fichier'];
    }

    return ['success' => true, 'filename' => $filename];
}

/**
 * Supprimer une image
 */
function deleteImage($filename, $target_dir)
{
    if (empty($filename)) {
        return true;
    }
    $filepath = $target_dir . $filename;
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return true;
}

/**
 * Redimensionner une image (optionnel)
 */
function resizeImage($source_path, $target_path, $width, $height)
{
    list($orig_width, $orig_height, $type) = getimagesize($source_path);

    // Calculer les nouvelles dimensions
    $ratio = $orig_width / $orig_height;
    if ($width / $height > $ratio) {
        $new_width = $height * $ratio;
        $new_height = $height;
    } else {
        $new_width = $width;
        $new_height = $width / $ratio;
    }

    // Créer l'image redimensionnée
    switch ($type) {
        case IMAGETYPE_JPEG:
            $src = imagecreatefromjpeg($source_path);
            break;
        case IMAGETYPE_PNG:
            $src = imagecreatefrompng($source_path);
            break;
        case IMAGETYPE_GIF:
            $src = imagecreatefromgif($source_path);
            break;
        default:
            return false;
    }

    $dst = imagecreatetruecolor($new_width, $new_height);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $orig_width, $orig_height);

    // Sauvegarder
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($dst, $target_path, 90);
            break;
        case IMAGETYPE_PNG:
            imagepng($dst, $target_path);
            break;
        case IMAGETYPE_GIF:
            imagegif($dst, $target_path);
            break;
    }

    imagedestroy($src);
    imagedestroy($dst);
    return true;
}
