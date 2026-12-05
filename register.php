<?php
require_once 'includes/config.php';

if (isLoggedIn()) {
    redirect(SITE_URL);
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();
    $username = clean($_POST['username'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = clean($_POST['full_name'] ?? '');
    $phone = clean($_POST['phone'] ?? '');

    if (empty($username)) {
        $error = "Le nom d'utilisateur est obligatoire.";
    } elseif (strlen($username) < 3) {
        $error = "Le nom d'utilisateur doit contenir au moins 3 caractères.";
    } elseif (empty($email)) {
        $error = "L'email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'email n'est pas valide.";
    } elseif (empty($password)) {
        $error = "Le mot de passe est obligatoire.";
    } elseif (strlen($password) < 12) {
        $error = "Le mot de passe doit contenir au moins 12 caractères.";
    } elseif ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (empty($full_name)) {
        $error = "Le nom complet est obligatoire.";
    }

    if (empty($error)) {
        try {
            $check = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
            $check->execute([':username' => $username, ':email' => $email]);
            if ($check->fetch()) {
                $error = "Ce nom d'utilisateur ou email est déjà utilisé.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (username, email, password, full_name, phone, role, is_active) 
                        VALUES (:username, :email, :password, :full_name, :phone, 'contributor', 1)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':password' => $hash,
                    ':full_name' => $full_name,
                    ':phone' => $phone
                ]);

                $success = true;
            }
        } catch (PDOException $e) {
            $error = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>">
                <i class="bi bi-compass-fill text-success"></i> <?= SITE_NAME ?>
            </a>
            <div class="ms-auto">
                <a href="admin/login.php" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-box-arrow-in-right"></i> Connexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus text-success" style="font-size: 3rem;"></i>
                            <h4 class="mt-2">Créer un compte</h4>
                            <p class="text-muted">Inscrivez-vous pour soumettre votre entreprise</p>
                        </div>

                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle"></i>
                                Inscription réussie ! <br>
                                Vous pouvez maintenant <a href="admin/login.php" class="alert-link">vous connecter</a> pour
                                soumettre votre entreprise.
                            </div>
                        <?php else: ?>
                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                <div class="mb-3">
                                    <label for="full_name" class="form-label fw-bold">Nom complet <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="full_name" name="full_name"
                                        value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="username" class="form-label fw-bold">Nom d'utilisateur <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="username" name="username"
                                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                                    <small class="text-muted">Minimum 3 caractères</small>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-bold">Email <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-bold">Téléphone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                                        placeholder="+226 XX XX XX XX">
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label fw-bold">Mot de passe <span
                                            class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <small class="text-muted">Minimum 12 caractères</small>
                                </div>

                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label fw-bold">Confirmer le mot de passe <span
                                            class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="confirm_password"
                                        name="confirm_password" required>
                                </div>

                                <div class="form-check mb-3">
                                    <input type="checkbox" class="form-check-input" id="accept" name="accept" required>
                                    <label class="form-check-label" for="accept">
                                        J'accepte les <a href="#" class="text-success">conditions d'utilisation</a>
                                    </label>
                                </div>

                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-person-plus"></i> S'inscrire
                                </button>
                            </form>

                            <div class="text-center mt-3">
                                <small class="text-muted">
                                    Déjà inscrit ? <a href="admin/login.php" class="text-success">Se connecter</a>
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-3">
        <div class="container text-center">
            <p class="text-muted small mb-0">© <?= date('Y') ?> <?= SITE_NAME ?></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>