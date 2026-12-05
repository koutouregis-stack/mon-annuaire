<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/includes/config.php';

$username = getenv('INITIAL_ADMIN_USERNAME');
$email = getenv('INITIAL_ADMIN_EMAIL');
$password = getenv('INITIAL_ADMIN_PASSWORD');

if (!$username || !$email || !$password) {
    fwrite(STDERR, "Définissez INITIAL_ADMIN_USERNAME, INITIAL_ADMIN_EMAIL et INITIAL_ADMIN_PASSWORD.\n");
    exit(1);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
    fwrite(STDERR, "Email invalide ou mot de passe de moins de 12 caractères.\n");
    exit(1);
}

$admins = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
if ($admins > 0) {
    fwrite(STDERR, "Un compte administrateur existe déjà.\n");
    exit(1);
}

$check = $pdo->prepare('SELECT id FROM users WHERE username = :username OR email = :email');
$check->execute([':username' => $username, ':email' => $email]);
if ($check->fetch()) {
    fwrite(STDERR, "Ce nom d'utilisateur ou cette adresse email est déjà utilisé.\n");
    exit(1);
}

$stmt = $pdo->prepare(
    "INSERT INTO users (username, email, password, full_name, role, is_active)
     VALUES (:username, :email, :password, :full_name, 'admin', 1)"
);
$stmt->execute([
    ':username' => $username,
    ':email' => $email,
    ':password' => password_hash($password, PASSWORD_DEFAULT),
    ':full_name' => $username
]);

fwrite(STDOUT, "Compte administrateur créé.\n");
