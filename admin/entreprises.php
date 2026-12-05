<?php
require_once '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../');
}

$listing = new Listing();
$status = isset($_GET['status']) ? clean($_GET['status']) : 'active';

if ($status === 'all') {
    $listings = array_merge(
        $listing->getAll(50, 0, 'active'),
        $listing->getAll(50, 0, 'pending'),
        $listing->getAll(50, 0, 'inactive')
    );
    $totalListings = count($listings);
} else {
    $listings = $listing->getAll(50, 0, $status);
    $totalListings = $listing->count($status);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des entreprises - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-compass-fill"></i> Admin <?= SITE_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-speedometer2"></i>
                            Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="entreprises.php"><i
                                class="bi bi-building"></i> Entreprises</a></li>
                    <li class="nav-item"><a class="nav-link" href="categories.php"><i class="bi bi-tags"></i>
                            Catégories</a></li>
                    <li class="nav-item"><a class="nav-link" href="../"><i class="bi bi-house"></i> Voir le site</a>
                    </li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i
                                class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h2"><i class="bi bi-building text-success"></i> Gestion des entreprises</h1>
                <p class="text-muted mb-0"><?= $totalListings ?> entreprise(s) - Statut : <?= $status ?></p>
            </div>
            <a href="../soumettre.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Ajouter une entreprise
            </a>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex gap-2 flex-wrap">
                    <a href="?status=active"
                        class="btn btn-<?= $status == 'active' ? 'success' : 'outline-success' ?> btn-sm">Actives</a>
                    <a href="?status=pending"
                        class="btn btn-<?= $status == 'pending' ? 'warning' : 'outline-warning' ?> btn-sm">En
                        attente</a>
                    <a href="?status=inactive"
                        class="btn btn-<?= $status == 'inactive' ? 'danger' : 'outline-danger' ?> btn-sm">Inactives</a>
                    <a href="?status=all"
                        class="btn btn-<?= $status == 'all' ? 'secondary' : 'outline-secondary' ?> btn-sm">Toutes</a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <?php if (empty($listings)): ?>
                    <p class="text-muted text-center py-4">
                        <i class="bi bi-building fs-1 d-block mb-2"></i>
                        Aucune entreprise trouvée.
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nom</th>
                                    <th>Catégorie</th>
                                    <th>Soumis par</th>
                                    <th>Statut</th>
                                    <th>Vues</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($listings as $listing): ?>
                                    <tr>
                                        <td><?= $listing['id'] ?></td>
                                        <td>
                                            <?= htmlspecialchars($listing['name']) ?>
                                            <?php if ($listing['is_featured']): ?>
                                                <span class="badge bg-warning text-dark"><i class="bi bi-star"></i></span>
                                            <?php endif; ?>
                                            <?php if ($listing['is_verified']): ?>
                                                <span class="badge bg-primary"><i class="bi bi-patch-check"></i></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($listing['category_name'] ?? 'Non catégorisé') ?></td>
                                        <td>
                                            <?php
                                            if ($listing['created_by']) {
                                                $u = $pdo->prepare("SELECT username FROM users WHERE id = :id");
                                                $u->execute([':id' => $listing['created_by']]);
                                                $user = $u->fetch();
                                                echo htmlspecialchars($user['username'] ?? 'Inconnu');
                                            } else {
                                                echo '<span class="text-muted">-</span>';
                                            }
                                            ?>
                                        </td>
                                        <td><?= getStatusBadge($listing['status']) ?></td>
                                        <td><?= $listing['views'] ?></td>
                                        <td><?= formatDate($listing['created_at']) ?></td>
                                        <td>
                                            <a href="modifier.php?id=<?= $listing['id'] ?>" class="btn btn-primary btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="supprimer.php?id=<?= $listing['id'] ?>&type=entreprise"
                                                class="d-inline" data-confirm="Supprimer cette entreprise ?">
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