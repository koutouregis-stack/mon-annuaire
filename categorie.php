<?php
require_once 'includes/config.php';

$category = new Category();
$listing = new Listing();

// Récupérer le slug de l'URL
$slug = isset($_GET['slug']) ? clean($_GET['slug']) : '';
$cat = $category->getBySlug($slug);

// Si la catégorie n'existe pas, rediriger
if (!$cat) {
    header('Location: /');
    exit;
}

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Récupérer les entreprises de la catégorie
$listings = $listing->getByCategory($cat['id'], $limit, $offset);
$totalListings = $listing->countByCategory($cat['id']);
$totalPages = ceil($totalListings / $limit);

// Récupérer les sous-catégories
$subCategories = $category->getSubCategories($cat['id']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($cat['description']) ?>">
    <title><?= htmlspecialchars($cat['name']) ?> - <?= SITE_NAME ?></title>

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
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0">
                        <i class="<?= getCategoryIcon($cat['icon']) ?>"></i>
                        <?= htmlspecialchars($cat['name']) ?>
                    </h1>
                    <p class="mb-0"><?= htmlspecialchars($cat['description']) ?></p>
                    <small><?= $totalListings ?> entreprise(s) dans cette catégorie</small>
                </div>
                <a href="soumettre.php" class="btn btn-light">
                    <i class="bi bi-plus-circle"></i> Ajouter une entreprise
                </a>
            </div>
        </div>
    </section>

    <!-- ============ SOUS-CATÉGORIES ============ -->
    <?php if (!empty($subCategories)): ?>
        <section class="py-3 bg-light border-bottom">
            <div class="container">
                <div class="d-flex flex-wrap gap-2">
                    <span class="fw-bold me-2">Sous-catégories :</span>
                    <?php foreach ($subCategories as $sub): ?>
                        <a href="categorie.php?slug=<?= $sub['slug'] ?>" class="btn btn-outline-success btn-sm">
                            <?= htmlspecialchars($sub['name']) ?>
                            <span class="badge bg-success"><?= $category->countListings($sub['id']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- ============ LISTE DES ENTREPRISES ============ -->
    <section class="py-5">
        <div class="container">
            <?php if (empty($listings)): ?>
                <!-- Aucune entreprise -->
                <div class="text-center py-5">
                    <div class="card border-0 shadow-sm mx-auto" style="max-width: 600px;">
                        <div class="card-body py-5">
                            <i class="bi bi-building fs-1 d-block mb-3 text-muted"></i>
                            <h4 class="text-muted">Aucune entreprise dans cette catégorie</h4>
                            <p class="text-muted">Soyez le premier à ajouter une entreprise dans cette catégorie !</p>
                            <a href="soumettre.php" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Soumettre une entreprise
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Grille des entreprises -->
                <div class="row g-4">
                    <?php foreach ($listings as $listing): ?>
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm listing-card">
                                <?php if ($listing['logo']): ?>
                                    <img src="uploads/logos/<?= $listing['logo'] ?>" class="card-img-top"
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
                                    <a href="fiche.php?slug=<?= $listing['slug'] ?>" class="btn btn-outline-success btn-sm">
                                        Voir la fiche
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?slug=<?= $slug ?>&page=<?= $page - 1 ?>">Précédent</a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled"><a class="page-link" href="#">Précédent</a></li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="?slug=<?= $slug ?>&page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?slug=<?= $slug ?>&page=<?= $page + 1 ?>">Suivant</a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled"><a class="page-link" href="#">Suivant</a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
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