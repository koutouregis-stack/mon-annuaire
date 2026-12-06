<?php
// ============================================
// CONFIGURATION DE L'ANNUAIRE
// ============================================

// --- Configuration de la base de données ---
$localConfigFile = __DIR__ . '/config.local.php';
$localConfig = is_file($localConfigFile) ? require $localConfigFile : [];
if (!is_array($localConfig)) {
    throw new UnexpectedValueException('includes/config.local.php doit retourner un tableau.');
}

define('DB_HOST', getenv('DB_HOST') ?: ($localConfig['DB_HOST'] ?? 'localhost'));
define('DB_NAME', getenv('DB_NAME') ?: ($localConfig['DB_NAME'] ?? 'annuaire_bf'));
define('DB_USER', getenv('DB_USER') ?: ($localConfig['DB_USER'] ?? 'root'));
define('DB_PASS', getenv('DB_PASS') ?: ($localConfig['DB_PASS'] ?? ''));

// --- Configuration du site ---
define('SITE_NAME', 'Annuaire Burkina');
define('SITE_URL', 'http://localhost/mon-annuaire/');
define('SITE_DESCRIPTION', 'L\'annuaire des entreprises et sites du Burkina Faso');
define('ADMIN_EMAIL', 'admin@annuaire.bf');
define('TIMEZONE', 'Africa/Ouagadougou');

// --- Configuration des uploads ---
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('LOGOS_DIR', UPLOAD_DIR . 'logos/');
define('GALLERY_DIR', UPLOAD_DIR . 'gallery/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2 Mo
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_MIME_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// --- Configuration de la pagination ---
define('ITEMS_PER_PAGE', 12);

// --- Configuration de la sécurité ---
define('SESSION_NAME', 'annuaire_session');

// --- Mode de débogage ---
$debugSetting = getenv('APP_DEBUG');
define('DEBUG_MODE', $debugSetting === false ? ($localConfig['APP_DEBUG'] ?? false) : $debugSetting === '1');

define('CSP_NONCE', base64_encode(random_bytes(18)));
header('Content-Security-Policy: default-src \'self\'; base-uri \'self\'; object-src \'none\'; frame-ancestors \'none\'; form-action \'self\'; img-src \'self\' data: https:; font-src \'self\' data: https://cdn.jsdelivr.net; style-src \'self\' \'unsafe-inline\' https://cdn.jsdelivr.net; script-src \'self\' https://cdn.jsdelivr.net \'nonce-' . CSP_NONCE . '\'; connect-src \'self\'');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$requestPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
if (preg_match('~/admin(?:/|$)~i', $requestPath)) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0, private');
    header('Pragma: no-cache');
    header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
    header('Surrogate-Control: no-store');
}

// --- Initialisation de la session ---
session_name(SESSION_NAME);
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// --- Définir le fuseau horaire ---
date_default_timezone_set(TIMEZONE);

// --- Fonction d'autoload pour les classes ---
spl_autoload_register(function ($class_name) {
    $file = __DIR__ . '/classes/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
        return true;
    }
    return false;
});

// --- Connexion à la base de données ---
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    if (DEBUG_MODE) {
        die("Erreur de connexion à la base de données : " . $e->getMessage());
    } else {
        die("Une erreur est survenue. Veuillez réessayer plus tard.");
    }
}

// --- Fonctions globales ---
require_once __DIR__ . '/fonctions.php';
