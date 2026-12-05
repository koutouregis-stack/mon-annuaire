<?php
require_once '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée.');
}

requireValidCsrfToken();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = isset($_GET['type']) ? clean($_GET['type']) : 'logo';

if ($id > 0) {
    $listing = new Listing();
    $entreprise = $listing->getById($id);

    if ($entreprise) {
        if ($type === 'logo') {
            deleteImage($entreprise['logo'], LOGOS_DIR);
            // Mettre à jour la base de données
            $data = $entreprise;
            $data['logo'] = null;
            $listing->update($id, $data);
        }
    }
}

redirect('modifier.php?id=' . $id);
