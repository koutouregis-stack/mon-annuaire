<?php
require_once '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../');
}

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

redirect('entreprises.php');
