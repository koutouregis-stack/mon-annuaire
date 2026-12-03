<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - <?= SITE_NAME ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- ============ NAVIGATION ============ -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>">
                <i class="bi bi-compass-fill text-success"></i> <?= SITE_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a
                            class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>"
                            href="<?= SITE_URL ?>">Accueil</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'toutes.php') ? 'active' : '' ?>"
                            href="<?= SITE_URL ?>toutes.php">Toutes les entreprises</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'soumettre.php') ? 'active' : '' ?>"
                            href="<?= SITE_URL ?>soumettre.php">Soumettre</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'a-propos.php') ? 'active' : '' ?>"
                            href="<?= SITE_URL ?>a-propos.php">À propos</a></li>
                    <li class="nav-item"><a
                            class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : '' ?>"
                            href="<?= SITE_URL ?>contact.php">Contact</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_username']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= SITE_URL ?>admin/"><i class="bi bi-speedometer2"></i>
                                        Tableau de bord</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>admin/logout.php"><i
                                            class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>admin/login.php"><i
                                    class="bi bi-lock"></i> Connexion</a></li>
                    <?php endif; ?>
                    <?php if (!isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link" href="register.php"><i class="bi bi-person-plus"></i>
                                S'inscrire</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============ PAGE HEADER ============ -->
    <section class="py-4 bg-success text-white">
        <div class="container">
            <h1 class="h2 mb-0"><i class="bi bi-info-circle"></i> À propos</h1>
            <p class="mb-0">Découvrez <?= SITE_NAME ?></p>
        </div>
    </section>

    <!-- ============ CONTENU ============ -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h3>Notre mission</h3>
                            <p>
                                <?= SITE_NAME ?> est un annuaire en ligne dédié aux entreprises, commerces,
                                institutions et sites web du Burkina Faso. Notre objectif est de faciliter
                                la mise en relation entre les acteurs économiques burkinabè et leurs clients.
                            </p>

                            <h4 class="mt-4">Pourquoi <?= SITE_NAME ?> ?</h4>
                            <ul>
                                <li><strong>Gratuit</strong> : La soumission d'entreprise est totalement gratuite</li>
                                <li><strong>Local</strong> : Un annuaire 100% dédié au Burkina Faso</li>
                                <li><strong>Simple</strong> : Une interface claire et facile à utiliser</li>
                                <li><strong>Complet</strong> : Toutes les catégories d'activités sont représentées</li>
                            </ul>

                            <h4 class="mt-4">Comment ça marche ?</h4>
                            <ol>
                                <li>Soumettez votre entreprise ou site web via le formulaire</li>
                                <li>Notre équipe vérifie les informations</li>
                                <li>Votre fiche est publiée dans l'annuaire</li>
                                <li>Les visiteurs peuvent vous trouver et vous contacter</li>
                            </ol>

                            <h4 class="mt-4">Nos valeurs</h4>
                            <div class="row g-3 mt-2">
                                <div class="col-md-4">
                                    <div class="text-center p-3 bg-light rounded">
                                        <i class="bi bi-shield-check fs-1 text-success"></i>
                                        <p class="fw-bold mt-2">Transparence</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3 bg-light rounded">
                                        <i class="bi bi-people fs-1 text-success"></i>
                                        <p class="fw-bold mt-2">Communauté</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3 bg-light rounded">
                                        <i class="bi bi-globe2 fs-1 text-success"></i>
                                        <p class="fw-bold mt-2">Rayonnement</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FOOTER ============ -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p class="text-muted small mb-0">© <?= date('Y') ?> <?= SITE_NAME ?> - Tous droits réservés</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="text-muted text-decoration-none small me-3">Mentions légales</a>
                    <a href="#" class="text-muted text-decoration-none small">Contact</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>

</html>