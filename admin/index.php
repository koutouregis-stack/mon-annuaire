<?php
require_once '../includes/config.php';

// Vérifier si l'utilisateur est connecté et est admin
if (!isLoggedIn() || !isAdmin()) {
    redirect(SITE_URL . 'admin/login.php');
}

$listing = new Listing();
$category = new Category();

// Statistiques
$totalListings = $listing->count('active');
$totalPending = $listing->count('pending');
$totalCategories = count($category->getMainCategories());
$totalUsers = $pdo->query("SELECT COUNT(*) as total FROM users")->fetch()['total'];

// Soumissions en attente
$pendingListings = $listing->getAll(5, 0, 'pending');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>admin/">
                <i class="bi bi-compass-fill"></i> Admin <?= SITE_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="<?= SITE_URL ?>admin/"><i
                                class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>admin/entreprises.php"><i
                                class="bi bi-building"></i> Entreprises</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>admin/categories.php"><i
                                class="bi bi-tags"></i> Catégories</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>"><i class="bi bi-house"></i> Voir le
                            site</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="<?= SITE_URL ?>admin/logout.php"><i
                                class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2">Tableau de bord</h1>
            <span class="text-muted">Connecté en tant que <?= htmlspecialchars($_SESSION['user_username']) ?></span>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50">Entreprises</h6>
                                <h3 class="mb-0"><?= $totalListings ?></h3>
                            </div>
                            <i class="bi bi-building" style="font-size: 2.5rem; opacity: 0.5;"></i>
                        </div>
                        <a href="<?= SITE_URL ?>admin/entreprises.php" class="btn btn-outline-light btn-sm mt-2">Voir
                            toutes</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-warning text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-dark-50">En attente</h6>
                                <h3 class="mb-0"><?= $totalPending ?></h3>
                            </div>
                            <i class="bi bi-clock-history" style="font-size: 2.5rem; opacity: 0.5;"></i>
                        </div>
                        <a href="<?= SITE_URL ?>admin/entreprises.php?status=pending"
                            class="btn btn-outline-dark btn-sm mt-2">Voir</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50">Catégories</h6>
                                <h3 class="mb-0"><?= $totalCategories ?></h3>
                            </div>
                            <i class="bi bi-tags" style="font-size: 2.5rem; opacity: 0.5;"></i>
                        </div>
                        <a href="<?= SITE_URL ?>admin/categories.php"
                            class="btn btn-outline-light btn-sm mt-2">Gérer</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50">Utilisateurs</h6>
                                <h3 class="mb-0"><?= $totalUsers ?></h3>
                            </div>
                            <i class="bi bi-people" style="font-size: 2.5rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-clock-history text-warning"></i> Soumissions en attente</h5>
            </div>
            <div class="card-body">
                <?php if (empty($pendingListings)): ?>
                <p class="text-muted text-center py-4">
                    <i class="bi bi-check-circle fs-1 d-block mb-2 text-success"></i>
                    Aucune soumission en attente.
                </p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Catégorie</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($pendingListings as $listing): ?>
                            <tr>
                                <td><?= htmlspecialchars($listing['name']) ?></td>
                                <td><?= htmlspecialchars($listing['category_name'] ?? 'Non catégorisé') ?></td>
                                <td><?= formatDate($listing['created_at']) ?></td>
                                <td>
                                    <a href="<?= SITE_URL ?>admin/modifier.php?id=<?= $listing['id'] ?>"
                                        class="btn btn-success btn-sm">
                                        <i class="bi bi-check2"></i> Valider
                                    </a>
                                    <form method="POST"
                                        action="<?= SITE_URL ?>admin/supprimer.php?id=<?= $listing['id'] ?>&type=entreprise"
                                        class="d-inline" data-confirm="Supprimer ?">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= SITE_URL ?>assets/js/security.js"></script>
</body>

</html>