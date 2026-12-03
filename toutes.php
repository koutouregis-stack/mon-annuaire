<?php
require_once 'includes/config.php';

$listing = new Listing();
$category = new Category();

$listings = $listing->getAll(12, 0, 'active');
$totalListings = $listing->count('active');
$categories = $category->getMainCategories();

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toutes les entreprises - <?= SITE_NAME ?></title>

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
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= SITE_URL ?>toutes.php">Toutes les
                            entreprises</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>soumettre.php">Soumettre</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>a-propos.php">À propos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>contact.php">Contact</a></li>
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
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0"><i class="bi bi-building text-success"></i> Toutes les entreprises</h1>
                    <p class="text-muted mb-0"><?= $totalListings ?> entreprises référencées</p>
                </div>
                <a href="<?= SITE_URL ?>soumettre.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Ajouter une entreprise
                </a>
            </div>
        </div>
    </section>

    <!-- ============ FILTRES ============ -->
    <section class="py-3 border-bottom">
        <div class="container">
            <form method="GET" action="<?= SITE_URL ?>toutes.php" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="q" class="form-control" placeholder="Rechercher...">
                </div>
                <div class="col-md-3">
                    <select name="categorie" class="form-select">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-search"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- ============ LISTE DES ENTREPRISES ============ -->
    <section class="py-5">
        <div class="container">
            <?php if (empty($listings)): ?>
                <div class="text-center py-5">
                    <div class="card border-0 shadow-sm mx-auto" style="max-width: 600px;">
                        <div class="card-body py-5">
                            <i class="bi bi-building fs-1 d-block mb-3 text-muted"></i>
                            <h4 class="text-muted">Aucune entreprise référencée</h4>
                            <p class="text-muted">Soyez le premier à ajouter votre entreprise ou site web burkinabè !</p>
                            <a href="<?= SITE_URL ?>soumettre.php" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Soumettre une entreprise
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($listings as $listing): ?>
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm listing-card">
                                <?php if ($listing['logo']): ?>
                                    <img src="<?= SITE_URL ?>uploads/logos/<?= $listing['logo'] ?>" class="card-img-top"
                                        alt="<?= htmlspecialchars($listing['name']) ?>" style="height: 150px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                                        <i class="bi-building" style="font-size: 3rem; color: #ddd;"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?= htmlspecialchars($listing['name']) ?></h5>
                                    <p class="card-text text-muted small">
                                        <i class="bi bi-tag"></i>
                                        <?= htmlspecialchars($listing['category_name'] ?? 'Non catégorisé') ?>
                                    </p>
                                    <p class="card-text small">
                                        <?= htmlspecialchars(truncate($listing['description'] ?? '', 60)) ?></p>
                                    <a href="<?= SITE_URL ?>fiche.php?slug=<?= $listing['slug'] ?>"
                                        class="btn btn-outline-success btn-sm">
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