<?php
require_once 'includes/config.php';

$listing = new Listing();
$category = new Category();

// Récupérer le slug de l'URL
$slug = isset($_GET['slug']) ? clean($_GET['slug']) : '';

// Récupérer l'entreprise
$entreprise = $listing->getBySlug($slug);

// Si l'entreprise n'existe pas, rediriger
if (!$entreprise) {
    header('Location: ' . SITE_URL);
    exit;
}

// Incrémenter les vues (une seule fois par appareil par 24h)
$listing->incrementViewsIfNew($entreprise['id']);

// Récupérer les autres entreprises de la même catégorie
$similarListings = $listing->getByCategory($entreprise['category_id'], 4, 0);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($entreprise['description']) ?>">
    <title><?= htmlspecialchars($entreprise['name']) ?> - <?= SITE_NAME ?></title>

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

                        <?php if (!isLoggedIn()): ?>
                            <li class="nav-item"><a class="nav-link" href="register.php"><i class="bi bi-person-plus"></i>
                                    S'inscrire</a></li>
                        <?php endif; ?>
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
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============ PAGE HEADER ============ -->
    <section class="py-4 bg-success text-white">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="<?= SITE_URL ?>" class="text-white">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="<?= SITE_URL ?>toutes.php" class="text-white">Entreprises</a>
                    </li>
                    <li class="breadcrumb-item active text-white" aria-current="page">
                        <?= htmlspecialchars($entreprise['name']) ?></li>
                </ol>
            </nav>
            <h1 class="h2 mb-0"><?= htmlspecialchars($entreprise['name']) ?></h1>
            <p class="mb-0">
                <i class="bi bi-tag"></i> <?= htmlspecialchars($entreprise['category_name'] ?? 'Non catégorisé') ?>
                <?php if ($entreprise['is_verified']): ?>
                    <span class="badge bg-warning text-dark ms-2"><i class="bi bi-patch-check"></i> Vérifiée</span>
                <?php endif; ?>
            </p>
        </div>
    </section>

    <?php if (isset($_GET['exists']) && $_GET['exists'] == 1): ?>
        <div class="container mt-3">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i>
                <strong>Cette entreprise existe déjà dans l'annuaire.</strong>
                <?php if (isset($_SESSION['flash_error'])): ?>
                    <?= htmlspecialchars($_SESSION['flash_error']) ?>
                    <?php unset($_SESSION['flash_error']); ?>
                <?php endif; ?>
                <br>
                <small>Vous pouvez contacter l'administrateur si vous pensez qu'il s'agit d'une erreur.</small>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- ============ CONTENU PRINCIPAL ============ -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Colonne principale -->
                <div class="col-md-8">
                    <!-- Image / Logo -->
                    <?php if ($entreprise['featured_image']): ?>
                        <img src="<?= SITE_URL ?>uploads/gallery/<?= $entreprise['featured_image'] ?>"
                            class="img-fluid rounded mb-4" alt="<?= htmlspecialchars($entreprise['name']) ?>">
                    <?php elseif ($entreprise['logo']): ?>
                        <img src="<?= SITE_URL ?>uploads/logos/<?= $entreprise['logo'] ?>" class="img-fluid rounded mb-4"
                            alt="<?= htmlspecialchars($entreprise['name']) ?>" style="max-height: 200px;">
                    <?php endif; ?>

                    <!-- Description -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5><i class="bi bi-info-circle text-success"></i> Description</h5>
                            <p><?= nl2br(htmlspecialchars($entreprise['description'])) ?></p>
                            <?php if ($entreprise['long_description']): ?>
                                <hr>
                                <p><?= nl2br(htmlspecialchars($entreprise['long_description'])) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Horaires d'ouverture -->
                    <?php if ($entreprise['opening_hours']): ?>
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body">
                                <h5><i class="bi bi-clock text-success"></i> Horaires d'ouverture</h5>
                                <p><?= nl2br(htmlspecialchars($entreprise['opening_hours'])) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Colonne latérale -->
                <div class="col-md-4">
                    <!-- Carte d'information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5><i class="bi bi-info-circle text-success"></i> Informations</h5>
                            <hr>

                            <?php if ($entreprise['website_url']): ?>
                                <p><i class="bi bi-globe"></i> <a href="<?= htmlspecialchars($entreprise['website_url']) ?>"
                                        target="_blank">Visiter le site</a></p>
                            <?php endif; ?>

                            <?php if ($entreprise['email']): ?>
                                <p><i class="bi bi-envelope"></i> <a
                                        href="mailto:<?= htmlspecialchars($entreprise['email']) ?>"><?= htmlspecialchars($entreprise['email']) ?></a>
                                </p>
                            <?php endif; ?>

                            <?php if ($entreprise['phone']): ?>
                                <p><i class="bi bi-telephone"></i> <a
                                        href="tel:<?= htmlspecialchars($entreprise['phone']) ?>"><?= htmlspecialchars($entreprise['phone']) ?></a>
                                </p>
                            <?php endif; ?>

                            <?php if ($entreprise['whatsapp']): ?>
                                <p><i class="bi bi-whatsapp text-success"></i> <a
                                        href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $entreprise['whatsapp']) ?>"
                                        target="_blank">WhatsApp</a></p>
                            <?php endif; ?>

                            <!-- Adresse avec lien Google Maps (ULTRA SIMPLE) -->
                            <?php if ($entreprise['address']): ?>
                                <p><i class="bi bi-geo-alt"></i>
                                    <a href="https://www.google.com/maps/search/<?= urlencode($entreprise['address'] . ', ' . $entreprise['city'] . ', Burkina Faso') ?>"
                                        target="_blank" class="text-success text-decoration-none">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                        <?= nl2br(htmlspecialchars($entreprise['address'])) ?>
                                        <?php if ($entreprise['city']): ?>,
                                        <?= htmlspecialchars($entreprise['city']) ?><?php endif; ?>
                                    </a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Réseaux sociaux -->
                    <?php if ($entreprise['social_facebook'] || $entreprise['social_twitter'] || $entreprise['social_instagram'] || $entreprise['social_linkedin']): ?>
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body">
                                <h5><i class="bi bi-share text-success"></i> Réseaux sociaux</h5>
                                <hr>
                                <div class="d-flex gap-2 flex-wrap">
                                    <?php if ($entreprise['social_facebook']): ?>
                                        <a href="<?= htmlspecialchars($entreprise['social_facebook']) ?>" target="_blank"
                                            class="btn btn-primary btn-sm">
                                            <i class="bi bi-facebook"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($entreprise['social_twitter']): ?>
                                        <a href="<?= htmlspecialchars($entreprise['social_twitter']) ?>" target="_blank"
                                            class="btn btn-info btn-sm text-white">
                                            <i class="bi bi-twitter"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($entreprise['social_instagram']): ?>
                                        <a href="<?= htmlspecialchars($entreprise['social_instagram']) ?>" target="_blank"
                                            class="btn btn-danger btn-sm">
                                            <i class="bi bi-instagram"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($entreprise['social_linkedin']): ?>
                                        <a href="<?= htmlspecialchars($entreprise['social_linkedin']) ?>" target="_blank"
                                            class="btn btn-primary btn-sm">
                                            <i class="bi bi-linkedin"></i>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($entreprise['social_youtube']): ?>
                                        <a href="<?= htmlspecialchars($entreprise['social_youtube']) ?>" target="_blank"
                                            class="btn btn-danger btn-sm">
                                            <i class="bi bi-youtube"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Vues -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center text-muted">
                            <i class="bi bi-eye"></i> <?= $entreprise['views'] ?> vue(s)
                        </div>
                    </div>
                </div>
            </div>

            <!-- Entreprises similaires -->
            <?php if (!empty($similarListings)): ?>
                <section class="mt-5">
                    <h4><i class="bi bi-arrow-repeat text-success"></i> Entreprises similaires</h4>
                    <div class="row g-4">
                        <?php foreach ($similarListings as $similar): ?>
                            <?php if ($similar['id'] != $entreprise['id']): ?>
                                <div class="col-md-3">
                                    <div class="card h-100 border-0 shadow-sm listing-card">
                                        <div class="card-body">
                                            <h6 class="fw-bold"><?= htmlspecialchars($similar['name']) ?></h6>
                                            <p class="text-muted small">
                                                <?= htmlspecialchars(truncate($similar['description'] ?? '', 40)) ?></p>
                                            <a href="<?= SITE_URL ?>fiche.php?slug=<?= $similar['slug'] ?>"
                                                class="btn btn-outline-success btn-sm">Voir</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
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