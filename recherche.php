<?php
require_once 'includes/config.php';

$query = isset($_GET['q']) ? clean($_GET['q']) : '';
$listings = [];
$totalResults = 0;

if (!empty($query)) {
    $listing = new Listing();
    $listings = $listing->search($query, 20, 0);
    $totalResults = $listing->countSearch($query);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche - <?= SITE_NAME ?></title>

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
    <section class="py-4 bg-light">
        <div class="container">
            <h1 class="h2 mb-0"><i class="bi bi-search text-success"></i> Résultats de recherche</h1>
            <?php if (!empty($query)): ?>
                <p class="text-muted mb-0"><?= $totalResults ?> résultat(s) pour "<?= htmlspecialchars($query) ?>"</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- ============ BARRE DE RECHERCHE ============ -->
    <section class="py-3 border-bottom">
        <div class="container">
            <form method="GET" action="recherche.php" class="d-flex">
                <input type="text" name="q" class="form-control form-control-lg"
                    placeholder="Rechercher une entreprise..." value="<?= htmlspecialchars($query) ?>">
                <button type="submit" class="btn btn-success btn-lg ms-2">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </section>

    <!-- ============ RÉSULTATS ============ -->
    <section class="py-5">
        <div class="container">
            <?php if (empty($query)): ?>
                <!-- Pas de recherche -->
                <div class="text-center py-5">
                    <i class="bi bi-search fs-1 d-block mb-3 text-muted"></i>
                    <h4 class="text-muted">Effectuez une recherche</h4>
                    <p class="text-muted">Trouvez des entreprises par nom, description ou catégorie.</p>
                </div>
            <?php elseif (empty($listings)): ?>
                <!-- Aucun résultat -->
                <div class="text-center py-5">
                    <i class="bi bi-exclamation-circle fs-1 d-block mb-3 text-muted"></i>
                    <h4 class="text-muted">Aucun résultat trouvé</h4>
                    <p class="text-muted">Aucune entreprise ne correspond à "<?= htmlspecialchars($query) ?>"</p>
                    <a href="soumettre.php" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Soumettre une entreprise
                    </a>
                </div>
            <?php else: ?>
                <!-- Liste des résultats -->
                <div class="row g-4">
                    <?php foreach ($listings as $listing): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm listing-card">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?= htmlspecialchars($listing['name']) ?></h5>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-tag"></i>
                                        <?= htmlspecialchars($listing['category_name'] ?? 'Non catégorisé') ?>
                                    </p>
                                    <p class="card-text"><?= htmlspecialchars(truncate($listing['description'] ?? '', 80)) ?>
                                    </p>
                                    <?php if ($listing['city']): ?>
                                        <p class="card-text text-muted small">
                                            <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($listing['city']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <a href="fiche.php?slug=<?= $listing['slug'] ?>" class="btn btn-success btn-sm">
                                        Voir la fiche
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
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