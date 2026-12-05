<?php
require_once '../includes/config.php';

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = 'soumettre.php';
    redirect(SITE_URL . 'register.php');
}

// Rediriger si c'est un admin vers l'admin
if (isAdmin()) {
    redirect(SITE_URL . 'admin/');
}

$category = new Category();
$categories = $category->getMainCategories();

$errors = [];
$success = false;
$uploaded_logo = null;
$existing_listing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();
    $name = clean($_POST['name'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $website = clean($_POST['website'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $whatsapp = clean($_POST['whatsapp'] ?? '');
    $address = clean($_POST['address'] ?? '');
    $city = clean($_POST['city'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $director = clean($_POST['director'] ?? '');
    $creation_date = clean($_POST['creation_date'] ?? '');
    $employees = clean($_POST['employees'] ?? '');
    $products = clean($_POST['products'] ?? '');

    // Validation de base
    if (empty($name)) {
        $errors[] = "Le nom de l'entreprise est obligatoire.";
    }
    if (empty($director)) {
        $errors[] = "Le nom du dirigeant est obligatoire.";
    }
    if (empty($description)) {
        $errors[] = "La description est obligatoire.";
    }
    if (empty($address)) {
        $errors[] = "L'adresse est obligatoire.";
    }
    if (empty($city)) {
        $errors[] = "La ville est obligatoire.";
    }
    if ($category_id <= 0) {
        $errors[] = "Veuillez sélectionner une catégorie.";
    }
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
    if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
        $errors[] = "L'URL du site web n'est pas valide.";
    }

    // VÉRIFICATION ANTI-DOUBLON
    if (empty($errors)) {
        $listing = new Listing();
        $existing = $listing->existsByName($name);

        if ($existing) {
            // Entreprise déjà existante - rediriger avec notification
            $_SESSION['flash_error'] = "Cette entreprise existe déjà dans l'annuaire.";
            redirect(SITE_URL . 'fiche.php?slug=' . $existing['slug'] . '&exists=1');
        }
    }

    if (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = uploadImage($_FILES['logo'], LOGOS_DIR);
        if ($upload['success']) {
            $uploaded_logo = $upload['filename'];
        } else {
            $errors[] = "Logo : " . $upload['message'];
        }
    }

    if (empty($errors)) {
        $listing = new Listing();
        $slug = slugify($name);

        $data = [
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'long_description' => '',
            'website_url' => $website,
            'email' => $email,
            'phone' => $phone,
            'whatsapp' => $whatsapp,
            'address' => $address,
            'city' => $city,
            'province' => '',
            'region' => '',
            'category_id' => $category_id,
            'logo' => $uploaded_logo,
            'featured_image' => null,
            'status' => 'pending',
            'is_featured' => 0,
            'is_verified' => 0,
            'social_facebook' => '',
            'social_twitter' => '',
            'social_instagram' => '',
            'social_linkedin' => '',
            'social_youtube' => '',
            'opening_hours' => '',
            'created_by' => $_SESSION['user_id']
        ];

        if ($listing->create($data)) {
            $success = true;
        } else {
            $errors[] = "Une erreur est survenue lors de l'enregistrement.";
            if ($uploaded_logo) {
                deleteImage($uploaded_logo, LOGOS_DIR);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soumettre une entreprise - <?= SITE_NAME ?></title>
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
                    <li class="nav-item"><a class="nav-link active"
                            href="<?= SITE_URL ?>client/soumettre.php">Soumettre</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>a-propos.php">À propos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>contact.php">Contact</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= SITE_URL ?>client/"><i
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
            <h1 class="h2 mb-0"><i class="bi bi-plus-circle"></i> Soumettre une entreprise</h1>
            <p class="mb-0">Ajoutez votre entreprise ou site web à l'annuaire burkinabè</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i>
                            Votre entreprise a été soumise avec succès ! Elle sera visible après validation par
                            l'administrateur.
                            <br><br>
                            <a href="<?= SITE_URL ?>" class="btn btn-success btn-sm">Retour à l'accueil</a>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (!$success): ?>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <p class="text-muted">
                                    <i class="bi bi-person-check text-success"></i>
                                    Vous êtes connecté en tant que
                                    <strong><?= htmlspecialchars($_SESSION['user_username']) ?></strong>
                                </p>
                                <hr>

                                <form method="POST" action="" enctype="multipart/form-data">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <h5 class="mb-3"><i class="bi bi-building text-success"></i> Informations générales</h5>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="name" class="form-label fw-bold">Raison sociale <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="name" name="name" required
                                                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                                placeholder="Ex: Orange Burkina">
                                            <small class="text-muted">Si cette entreprise existe déjà, vous serez redirigé
                                                vers sa fiche.</small>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="director" class="form-label fw-bold">Nom du dirigeant <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="director" name="director" required
                                                value="<?= htmlspecialchars($_POST['director'] ?? '') ?>"
                                                placeholder="Ex: Jean Dupont">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="creation_date" class="form-label">Date de création</label>
                                            <input type="date" class="form-control" id="creation_date" name="creation_date"
                                                value="<?= htmlspecialchars($_POST['creation_date'] ?? '') ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="employees" class="form-label">Nombre d'employés</label>
                                            <select class="form-select" id="employees" name="employees">
                                                <option value="">Sélectionner</option>
                                                <option value="1-5"
                                                    <?= (isset($_POST['employees']) && $_POST['employees'] == '1-5') ? 'selected' : '' ?>>
                                                    1-5</option>
                                                <option value="6-10"
                                                    <?= (isset($_POST['employees']) && $_POST['employees'] == '6-10') ? 'selected' : '' ?>>
                                                    6-10</option>
                                                <option value="11-50"
                                                    <?= (isset($_POST['employees']) && $_POST['employees'] == '11-50') ? 'selected' : '' ?>>
                                                    11-50</option>
                                                <option value="51-100"
                                                    <?= (isset($_POST['employees']) && $_POST['employees'] == '51-100') ? 'selected' : '' ?>>
                                                    51-100</option>
                                                <option value="100+"
                                                    <?= (isset($_POST['employees']) && $_POST['employees'] == '100+') ? 'selected' : '' ?>>
                                                    100+</option>
                                            </select>
                                        </div>
                                    </div>

                                    <hr>

                                    <h5 class="mb-3"><i class="bi bi-geo-alt text-success"></i> Coordonnées</h5>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label fw-bold">Email</label>
                                            <input type="email" class="form-control" id="email" name="email"
                                                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                                placeholder="contact@entreprise.com">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="phone" class="form-label fw-bold">Téléphone <span
                                                    class="text-danger">*</span></label>
                                            <input type="tel" class="form-control" id="phone" name="phone" required
                                                value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                                                placeholder="+226 XX XX XX XX">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="whatsapp" class="form-label">WhatsApp</label>
                                            <input type="tel" class="form-control" id="whatsapp" name="whatsapp"
                                                value="<?= htmlspecialchars($_POST['whatsapp'] ?? '') ?>"
                                                placeholder="+226 XX XX XX XX">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="website" class="form-label">Site web</label>
                                            <input type="url" class="form-control" id="website" name="website"
                                                value="<?= htmlspecialchars($_POST['website'] ?? '') ?>"
                                                placeholder="https://www.votre-site.com">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label fw-bold">Adresse <span
                                                class="text-danger">*</span></label>
                                        <textarea class="form-control" id="address" name="address" rows="2" required
                                            placeholder="Adresse physique de l'entreprise"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                                        <small class="text-muted">L'adresse deviendra un lien cliquable vers Google
                                            Maps</small>
                                    </div>

                                    <div class="mb-3">
                                        <label for="city" class="form-label fw-bold">Ville <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="city" name="city" required
                                            value="<?= htmlspecialchars($_POST['city'] ?? '') ?>" placeholder="Ouagadougou">
                                    </div>

                                    <hr>

                                    <h5 class="mb-3"><i class="bi bi-briefcase text-success"></i> Activité</h5>

                                    <div class="mb-3">
                                        <label for="category_id" class="form-label fw-bold">Catégorie <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" id="category_id" name="category_id" required>
                                            <option value="">Sélectionnez une catégorie</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?= $cat['id'] ?>"
                                                    <?= (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($cat['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label fw-bold">Description de l'activité <span
                                                class="text-danger">*</span></label>
                                        <textarea class="form-control" id="description" name="description" rows="4" required
                                            placeholder="Décrivez votre activité en 200-500 caractères"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="products" class="form-label">Produits / services (max 6)</label>
                                        <input type="text" class="form-control" id="products" name="products"
                                            value="<?= htmlspecialchars($_POST['products'] ?? '') ?>"
                                            placeholder="Ex: Formation, Conseil, Audit">
                                    </div>

                                    <hr>

                                    <h5 class="mb-3"><i class="bi bi-image text-success"></i> Médias</h5>

                                    <div class="mb-3">
                                        <label for="logo" class="form-label fw-bold">Logo</label>
                                        <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                                        <small class="text-muted">Formats acceptés : JPG, PNG, GIF, WEBP (max 2 Mo)</small>
                                    </div>

                                    <hr>

                                    <div class="form-check mb-3">
                                        <input type="checkbox" class="form-check-input" id="accept" name="accept" required>
                                        <label class="form-check-label" for="accept">
                                            Je certifie que les informations fournies sont exactes et j'accepte les
                                            <a href="#" class="text-success">conditions d'utilisation</a>
                                        </label>
                                    </div>

                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i>
                                        Votre soumission sera examinée par l'administrateur avant publication.
                                    </div>

                                    <button type="submit" class="btn btn-success btn-lg w-100">
                                        <i class="bi bi-send"></i> Soumettre l'entreprise
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </section>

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
</body>

</html>