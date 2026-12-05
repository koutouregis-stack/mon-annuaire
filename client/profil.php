<?php
require_once '../includes/config.php';

// Vérifier si l'utilisateur est connecté
if (!isLoggedIn()) {
    redirect('../register.php');
}

// Rediriger si c'est un admin vers l'admin
if (isAdmin()) {
    redirect('../admin/');
}

$message = '';
$error = '';

$user = new User();
$userData = $user->getById($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();
    $full_name = clean($_POST['full_name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($full_name)) {
        $error = "Le nom complet est obligatoire.";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'email n'est pas valide.";
    } elseif (!empty($new_password) && $new_password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (!empty($new_password) && strlen($new_password) < 12) {
        $error = "Le mot de passe doit contenir au moins 12 caractères.";
    } else {
        try {
            $sql = "UPDATE users SET full_name = :full_name, email = :email, phone = :phone";
            $params = [
                ':full_name' => $full_name,
                ':email' => $email,
                ':phone' => $phone,
                ':id' => $_SESSION['user_id']
            ];

            if (!empty($new_password)) {
                $sql .= ", password = :password";
                $params[':password'] = password_hash($new_password, PASSWORD_DEFAULT);
            }

            $sql .= " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            $_SESSION['user_full_name'] = $full_name;
            $_SESSION['user_email'] = $email;

            $message = "Profil mis à jour avec succès !";
            $userData = $user->getById($_SESSION['user_id']);
        } catch (PDOException $e) {
            $error = "Une erreur est survenue.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../">
                <i class="bi bi-compass-fill text-success"></i> <?= SITE_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="../">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="../toutes.php">Toutes les entreprises</a></li>
                    <li class="nav-item"><a class="nav-link" href="soumettre.php">Soumettre</a></li>
                    <li class="nav-item"><a class="nav-link" href="../a-propos.php">À propos</a></li>
                    <li class="nav-item"><a class="nav-link" href="../contact.php">Contact</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_username']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php"><i class="bi bi-speedometer2"></i> Mon
                                    espace</a></li>
                            <li><a class="dropdown-item" href="mes-soumissions.php"><i class="bi bi-list"></i> Mes
                                    soumissions</a></li>
                            <li><a class="dropdown-item active" href="profil.php"><i class="bi bi-gear"></i> Mon
                                    profil</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="../admin/logout.php"><i
                                        class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="py-4 bg-success text-white">
        <div class="container">
            <h1 class="h2 mb-0"><i class="bi bi-gear"></i> Mon profil</h1>
            <p class="mb-0">Gérez vos informations personnelles</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">

                    <?php if ($message): ?>
                        <div class="alert alert-success"><?= $message ?></div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <form method="POST" action="">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                <div class="mb-3">
                                    <label for="username" class="form-label fw-bold">Nom d'utilisateur</label>
                                    <input type="text" class="form-control" id="username"
                                        value="<?= htmlspecialchars($userData['username']) ?>" disabled>
                                    <small class="text-muted">Le nom d'utilisateur ne peut pas être modifié</small>
                                </div>

                                <div class="mb-3">
                                    <label for="full_name" class="form-label fw-bold">Nom complet</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name"
                                        value="<?= htmlspecialchars($userData['full_name'] ?? '') ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-bold">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="<?= htmlspecialchars($userData['email']) ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-bold">Téléphone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        value="<?= htmlspecialchars($userData['phone'] ?? '') ?>"
                                        placeholder="+226 XX XX XX XX">
                                </div>

                                <hr>
                                <h6>Changer de mot de passe</h6>
                                <p class="text-muted small">12 caractères minimum ; laissez vide pour conserver le mot de passe actuel.</p>

                                <div class="mb-3">
                                    <label for="new_password" class="form-label">Nouveau mot de passe</label>
                                    <input type="password" class="form-control" id="new_password" name="new_password"
                                        placeholder="Nouveau mot de passe">
                                </div>

                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                                    <input type="password" class="form-control" id="confirm_password"
                                        name="confirm_password" placeholder="Confirmer le mot de passe">
                                </div>

                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-save"></i> Enregistrer
                                </button>
                            </form>
                        </div>
                    </div>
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