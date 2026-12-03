<?php
require_once 'includes/config.php';

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'soumettre.php';
    redirect('register.php');
}

// Rediriger vers la version client
redirect('client/soumettre.php');
