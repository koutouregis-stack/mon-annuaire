<?php
require_once '../includes/config.php';

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    redirect(SITE_URL . 'register.php');
}

// Rediriger si c'est un admin vers l'admin
if (isAdmin()) {
    redirect(SITE_URL . 'admin/');
}

$listing = new Listing();
$listings = $listing->getByUser($_SESSION['user_id']);

$total = count($listings);
$pending = 0;
$active = 0;
$inactive = 0;

foreach ($listings as $l) {
    if ($l['status'] == 'pending') $pending++;
    elseif ($l['status'] == 'active') $active++;
    elseif ($l['status'] == 'inactive') $inactive++;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>assets/css/style.css">
</head>

<body>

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
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>toutes.php">Toutes les entreprises</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>client/soumettre.php">Soumettre</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>a-propos.php">À propos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>contact.php">Contact</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item active" href="<?= SITE_URL ?>client/"><i
                                        class="bi bi-speedometer2"></i> Mon espace</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>client/mes-soumissions.php"><i
                                        class="bi bi-list"></i> Mes soumissions</a></li>
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>client/profil.php"><i
                                        class="bi bi-gear"></i> Mon profil</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>admin/logout.php"><i
                                        class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="py-4 bg-success text-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h2 mb-0"><i class="bi bi-person-circle"></i> Mon espace</h1>
                    <p class="mb-0">Bienvenue
                        <?= htmlspecialchars($_SESSION['user_full_name'] ?? $_SESSION['user_username']) ?></p>
                </div>
                <a href="<?= SITE_URL ?>client/soumettre.php" class="btn btn-light">
                    <i class="bi bi-plus-circle"></i> Soumettre une entreprise
                </a>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <h6 class="text-white-50">Total soumissions</h6>
                            <h3 class="mb-0"><?= $total ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm bg-warning text-dark">
                        <div class="card-body">
                            <h6 class="text-dark-50">En attente</h6>
                            <h3 class="mb-0"><?= $pending ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm bg-success text-white">
                        <div class="card-body">
                            <h6 class="text-white-50">Publiées</h6>
                            <h3 class="mb-0"><?= $active ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm bg-danger text-white">
                        <div class="card-body">
                            <h6 class="text-white-50">Refusées</h6>
                            <h3 class="mb-0"><?= $inactive ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history text-success"></i> Mes dernières soumissions</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($listings)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-building fs-1 d-block mb-3 text-muted"></i>
                            <p class="text-muted">Vous n'avez pas encore soumis d'entreprise.</p>
                            <a href="<?= SITE_URL ?>client/soumettre.php" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Soumettre une entreprise
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Catégorie</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($listings, 0, 5) as $listing): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($listing['name']) ?></td>
                                            <td><?= htmlspecialchars($listing['category_name'] ?? 'Non catégorisé') ?></td>
                                            <td><?= getStatusBadge($listing['status']) ?></td>
                                            <td><?= formatDate($listing['created_at']) ?></td>
                                            <td>
                                                <?php if ($listing['status'] === 'active'): ?>
                                                    <a href="<?= SITE_URL ?>fiche.php?slug=<?= urlencode($listing['slug']) ?>"
                                                        class="btn btn-outline-success btn-sm">
                                                        Voir la fiche
                                                    </a>
                                                <?php elseif ($listing['status'] === 'pending'): ?>
                                                    <span class="text-muted">Visible après validation</span>
                                                <?php else: ?>
                                                    <span class="text-muted">Fiche non publiée</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($listings) > 5): ?>
                            <div class="text-center mt-3">
                                <a href="<?= SITE_URL ?>client/mes-soumissions.php" class="btn btn-outline-success btn-sm">
                                    Voir toutes mes soumissions
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-4">
        <div class="container text-center">
            <p class="text-muted small mb-0">© <?= date('Y') ?> <?= SITE_NAME ?> - Tous droits réservés</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>