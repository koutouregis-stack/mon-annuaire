<?php
// ============================================
// CONFIGURATION DE L'ANNUAIRE
// ============================================

// --- Configuration de la base de données ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'annuaire_bf');
define('DB_USER', 'root');
define('DB_PASS', '123456');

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
define('SALT', 'change_this_to_a_random_string_123456789');
define('SESSION_NAME', 'annuaire_session');

// --- Mode de débogage ---
define('DEBUG_MODE', true);

// --- Initialisation de la session ---
session_name(SESSION_NAME);
if (session_status() === PHP_SESSION_NONE) {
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
