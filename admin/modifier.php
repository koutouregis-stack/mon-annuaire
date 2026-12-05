<?php
require_once '../includes/config.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../');
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$type = isset($_GET['type']) ? clean($_GET['type']) : 'entreprise';

$listing = new Listing();
$category = new Category();

if ($type === 'categorie') {
    $categorie = $category->getById($id);
    if (!$categorie) {
        redirect('categories.php');
    }
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        requireValidCsrfToken();
        $name = clean($_POST['name'] ?? '');
        $slug = slugify($name);
        $description = clean($_POST['description'] ?? '');
        $icon = clean($_POST['icon'] ?? 'bi-building');
        $parent_id = intval($_POST['parent_id'] ?? 0);

        $data = [
            'name' => $name,
            'slug' => $slug,
            'parent_id' => $parent_id,
            'description' => $description,
            'icon' => $icon,
            'sort_order' => 0
        ];

        if ($category->update($id, $data)) {
            $message = '<div class="alert alert-success">Catégorie modifiée avec succès !</div>';
            $categorie = $category->getById($id);
        } else {
            $message = '<div class="alert alert-danger">Erreur lors de la modification.</div>';
        }
    }
?>
    <!DOCTYPE html>
    <html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Modifier catégorie - <?= SITE_NAME ?></title>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2"><i class="bi bi-pencil text-success"></i> Modifier :
                    <?= htmlspecialchars($categorie['name']) ?></h1>
                <a href="categories.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
            </div>
            <?= $message ?>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <form method="POST" action="">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-bold">Nom</label>
                                    <input type="text" class="form-control" id="name" name="name" required
                                        value="<?= htmlspecialchars($categorie['name']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label fw-bold">Description</label>
                                    <textarea class="form-control" id="description" name="description"
                                        rows="3"><?= htmlspecialchars($categorie['description']) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="icon" class="form-label fw-bold">Icône (Bootstrap Icons)</label>
                                    <input type="text" class="form-control" id="icon" name="icon"
                                        value="<?= htmlspecialchars($categorie['icon'] ?? 'bi-building') ?>">
                                    <small class="text-muted">Ex: bi-building, bi-shop, bi-globe</small>
                                </div>
                                <button type="submit" class="btn btn-success w-100"><i class="bi bi-save"></i>
                                    Enregistrer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
<?php
    exit;
}

// Si c'est une entreprise
$entreprise = $listing->getById($id);
if (!$entreprise) {
    redirect('entreprises.php');
}

$categories = $category->getMainCategories();
$message = '';
$uploaded_logo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = uploadImage($_FILES['logo'], LOGOS_DIR);
        if ($upload['success']) {
            if ($entreprise['logo']) {
                deleteImage($entreprise['logo'], LOGOS_DIR);
            }
            $uploaded_logo = $upload['filename'];
        } else {
            $message = '<div class="alert alert-danger">Logo : ' . $upload['message'] . '</div>';
        }
    }

    $data = [
        'name' => clean($_POST['name'] ?? ''),
        'slug' => slugify(clean($_POST['name'] ?? '')),
        'description' => clean($_POST['description'] ?? ''),
        'long_description' => clean($_POST['long_description'] ?? ''),
        'website_url' => clean($_POST['website_url'] ?? ''),
        'email' => clean($_POST['email'] ?? ''),
        'phone' => clean($_POST['phone'] ?? ''),
        'whatsapp' => clean($_POST['whatsapp'] ?? ''),
        'address' => clean($_POST['address'] ?? ''),
        'city' => clean($_POST['city'] ?? ''),
        'province' => '',
        'region' => '',
        'category_id' => intval($_POST['category_id'] ?? 0),
        'logo' => $uploaded_logo ? $uploaded_logo : $entreprise['logo'],
        'featured_image' => $entreprise['featured_image'],
        'status' => clean($_POST['status'] ?? 'pending'),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'is_verified' => isset($_POST['is_verified']) ? 1 : 0,
        'social_facebook' => clean($_POST['social_facebook'] ?? ''),
        'social_twitter' => clean($_POST['social_twitter'] ?? ''),
        'social_instagram' => clean($_POST['social_instagram'] ?? ''),
        'social_linkedin' => clean($_POST['social_linkedin'] ?? ''),
        'social_youtube' => clean($_POST['social_youtube'] ?? ''),
        'opening_hours' => clean($_POST['opening_hours'] ?? '')
    ];

    if ($listing->update($id, $data)) {
        $message = '<div class="alert alert-success">Entreprise mise à jour avec succès !</div>';
        $entreprise = $listing->getById($id);
    } else {
        $message = '<div class="alert alert-danger">Erreur lors de la mise à jour.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier - <?= htmlspecialchars($entreprise['name']) ?> - <?= SITE_NAME ?></title>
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
            <h1 class="h2"><i class="bi bi-pencil text-success"></i> Modifier :
                <?= htmlspecialchars($entreprise['name']) ?></h1>
            <a href="entreprises.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>

        <?= $message ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">Nom *</label>
                                <input type="text" class="form-control" id="name" name="name" required
                                    value="<?= htmlspecialchars($entreprise['name']) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="category_id" class="form-label fw-bold">Catégorie *</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Sélectionnez</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"
                                            <?= $cat['id'] == $entreprise['category_id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold">Description courte</label>
                                <textarea class="form-control" id="description" name="description"
                                    rows="3"><?= htmlspecialchars($entreprise['description']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="long_description" class="form-label fw-bold">Description complète</label>
                                <textarea class="form-control" id="long_description" name="long_description"
                                    rows="5"><?= htmlspecialchars($entreprise['long_description']) ?></textarea>
                            </div>

                            <hr>
                            <h6>Coordonnées</h6>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="<?= htmlspecialchars($entreprise['email']) ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="text" class="form-control" id="phone" name="phone"
                                        value="<?= htmlspecialchars($entreprise['phone']) ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="whatsapp" class="form-label">WhatsApp</label>
                                    <input type="text" class="form-control" id="whatsapp" name="whatsapp"
                                        value="<?= htmlspecialchars($entreprise['whatsapp']) ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="website_url" class="form-label">Site web</label>
                                    <input type="url" class="form-control" id="website_url" name="website_url"
                                        value="<?= htmlspecialchars($entreprise['website_url']) ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Adresse</label>
                                <textarea class="form-control" id="address" name="address"
                                    rows="2"><?= htmlspecialchars($entreprise['address']) ?></textarea>
                                <small class="text-muted">L'adresse deviendra un lien cliquable vers Google Maps</small>
                            </div>

                            <div class="mb-3">
                                <label for="city" class="form-label">Ville</label>
                                <input type="text" class="form-control" id="city" name="city"
                                    value="<?= htmlspecialchars($entreprise['city']) ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white">
                            <h6 class="mb-0">Logo</h6>
                        </div>
                        <div class="card-body">
                            <?php if ($entreprise['logo']): ?>
                                <div class="mb-2">
                                    <img src="<?= SITE_URL ?>uploads/logos/<?= $entreprise['logo'] ?>" alt="Logo"
                                        style="max-height: 100px; max-width: 200px;">
                                </div>
                            <?php else: ?>
                                <p class="text-muted">Aucun logo</p>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                            <small class="text-muted">JPG, PNG, GIF, WEBP (max 2 Mo)</small>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white">
                            <h6 class="mb-0">Statut & options</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="status" class="form-label fw-bold">Statut</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="active" <?= $entreprise['status'] == 'active' ? 'selected' : '' ?>>
                                        Actif</option>
                                    <option value="pending" <?= $entreprise['status'] == 'pending' ? 'selected' : '' ?>>
                                        En attente</option>
                                    <option value="inactive"
                                        <?= $entreprise['status'] == 'inactive' ? 'selected' : '' ?>>Inactif</option>
                                </select>
                            </div>

                            <div class="form-check mb-2">
                                <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured"
                                    <?= $entreprise['is_featured'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_featured"><i
                                        class="bi bi-star text-warning"></i> En vedette</label>
                            </div>

                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_verified" name="is_verified"
                                    <?= $entreprise['is_verified'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_verified"><i
                                        class="bi bi-patch-check text-primary"></i> Vérifiée</label>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white">
                            <h6 class="mb-0">Réseaux sociaux</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <label for="social_facebook" class="form-label small">Facebook</label>
                                <input type="url" class="form-control form-control-sm" id="social_facebook"
                                    name="social_facebook"
                                    value="<?= htmlspecialchars($entreprise['social_facebook']) ?>"
                                    placeholder="https://facebook.com/...">
                            </div>
                            <div class="mb-2">
                                <label for="social_twitter" class="form-label small">Twitter</label>
                                <input type="url" class="form-control form-control-sm" id="social_twitter"
                                    name="social_twitter" value="<?= htmlspecialchars($entreprise['social_twitter']) ?>"
                                    placeholder="https://twitter.com/...">
                            </div>
                            <div class="mb-2">
                                <label for="social_instagram" class="form-label small">Instagram</label>
                                <input type="url" class="form-control form-control-sm" id="social_instagram"
                                    name="social_instagram"
                                    value="<?= htmlspecialchars($entreprise['social_instagram']) ?>"
                                    placeholder="https://instagram.com/...">
                            </div>
                            <div class="mb-2">
                                <label for="social_linkedin" class="form-label small">LinkedIn</label>
                                <input type="url" class="form-control form-control-sm" id="social_linkedin"
                                    name="social_linkedin"
                                    value="<?= htmlspecialchars($entreprise['social_linkedin']) ?>"
                                    placeholder="https://linkedin.com/...">
                            </div>
                            <div>
                                <label for="social_youtube" class="form-label small">YouTube</label>
                                <input type="url" class="form-control form-control-sm" id="social_youtube"
                                    name="social_youtube" value="<?= htmlspecialchars($entreprise['social_youtube']) ?>"
                                    placeholder="https://youtube.com/...">
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h6 class="mb-0">Horaires d'ouverture</h6>
                        </div>
                        <div class="card-body">
                            <textarea class="form-control" id="opening_hours" name="opening_hours"
                                rows="4"><?= htmlspecialchars($entreprise['opening_hours']) ?></textarea>
                            <small class="text-muted">Ex: Lun-Ven: 8h-18h, Sam: 9h-14h</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-end">
                <button type="submit" class="btn btn-success btn-lg"><i class="bi bi-save"></i> Enregistrer</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>