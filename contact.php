<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - <?= SITE_NAME ?></title>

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
            <h1 class="h2 mb-0"><i class="bi bi-envelope"></i> Contact</h1>
            <p class="mb-0">Une question ? N'hésitez pas à nous contacter</p>
        </div>
    </section>

    <!-- ============ CONTENU ============ -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h4><i class="bi bi-send text-success"></i> Envoyez-nous un message</h4>
                            <p class="text-muted">Nous vous répondrons dans les plus brefs délais.</p>
                            <form action="" method="POST">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-bold">Votre nom</label>
                                    <input type="text" class="form-control" id="name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-bold">Votre email</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label fw-bold">Sujet</label>
                                    <input type="text" class="form-control" id="subject" required>
                                </div>
                                <div class="mb-3">
                                    <label for="message" class="form-label fw-bold">Message</label>
                                    <textarea class="form-control" id="message" rows="5" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-send"></i> Envoyer
                                </button>
                            </form>
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-info-circle"></i> Ce formulaire envoie un email à <?= ADMIN_EMAIL ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h4><i class="bi bi-info-circle text-success"></i> Informations</h4>
                            <hr>
                            <p><i class="bi bi-envelope"></i> <strong>Email :</strong> <a
                                    href="mailto:<?= ADMIN_EMAIL ?>"><?= ADMIN_EMAIL ?></a></p>
                            <p><i class="bi bi-globe"></i> <strong>Site :</strong> <a href="/"><?= SITE_NAME ?></a></p>

                            <hr>
                            <h5>Vous souhaitez soumettre une entreprise ?</h5>
                            <p>
                                Utilisez notre <a href="soumettre.php">formulaire de soumission</a>
                                pour ajouter gratuitement votre entreprise ou site web.
                            </p>
                            <a href="soumettre.php" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Soumettre une entreprise
                            </a>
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