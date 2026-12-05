<?php
require_once '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../');
}

$category = new Category();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    requireValidCsrfToken();
    if ($_POST['action'] === 'add') {
        $name = clean($_POST['name']);
        $slug = slugify($name);
        $description = clean($_POST['description']);
        $icon = clean($_POST['icon']);
        $parent_id = intval($_POST['parent_id'] ?? 0);

        $data = [
            'name' => $name,
            'slug' => $slug,
            'parent_id' => $parent_id,
            'description' => $description,
            'icon' => $icon,
            'sort_order' => 0
        ];

        if ($category->create($data)) {
            $message = '<div class="alert alert-success">Catégorie ajoutée avec succès !</div>';
        } else {
            $message = '<div class="alert alert-danger">Erreur lors de l\'ajout.</div>';
        }
    }
}

$categories = $category->getMainCategories();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des catégories - <?= SITE_NAME ?></title>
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
                    <li class="nav-item"><a class="nav-link" href="entreprises.php"><i class="bi bi-building"></i>
                            Entreprises</a></li>
                    <li class="nav-item"><a class="nav-link active" href="categories.php"><i class="bi bi-tags"></i>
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
        <h1 class="h2 mb-4"><i class="bi bi-tags text-success"></i> Gestion des catégories</h1>

        <?= $message ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-plus-circle text-success"></i> Ajouter une catégorie</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="action" value="add">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">Nom</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="icon" class="form-label fw-bold">Icône (Bootstrap Icons)</label>
                                <input type="text" class="form-control" id="icon" name="icon" placeholder="bi-building"
                                    value="bi-building">
                                <small class="text-muted">Ex: bi-building, bi-shop, bi-globe</small>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-plus-circle"></i> Ajouter
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Liste des catégories (<?= count($categories) ?>)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($categories)): ?>
                            <p class="text-muted text-center py-4">Aucune catégorie créée.</p>
                        <?php else: ?>
                            <div class="row g-2">
                                <?php foreach ($categories as $cat): ?>
                                    <div class="col-md-6">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body d-flex justify-content-between align-items-center">
                                                <div>
                                                    <i class="<?= getCategoryIcon($cat['icon']) ?> text-success"></i>
                                                    <strong><?= htmlspecialchars($cat['name']) ?></strong>
                                                    <br>
                                                    <small
                                                        class="text-muted"><?= htmlspecialchars($cat['description'] ?? '') ?></small>
                                                </div>
                                                <div>
                                                    <a href="modifier.php?id=<?= $cat['id'] ?>&type=categorie"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form method="POST" action="supprimer.php?id=<?= $cat['id'] ?>&type=categorie"
                                                        class="d-inline" data-confirm="Supprimer cette catégorie ?">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= SITE_URL ?>assets/js/security.js"></script>
</body>

</html>