<?php
require_once '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée.');
}

requireValidCsrfToken();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = isset($_GET['type']) ? clean($_GET['type']) : 'entreprise';

if ($id > 0) {
    if ($type === 'categorie') {
        $category = new Category();
        $category->delete($id);
    } else {
        $listing = new Listing();
        $listing->delete($id);
    }
}

redirect($type === 'categorie' ? 'categories.php' : 'entreprises.php');
