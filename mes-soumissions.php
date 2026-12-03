<?php
require_once 'includes/config.php';

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'mes-soumissions.php';
    redirect('register.php');
}

// Rediriger vers la version client
redirect('client/mes-soumissions.php');
