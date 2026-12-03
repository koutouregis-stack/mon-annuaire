<?php
require_once 'includes/config.php';

// Supprimer l'ancien admin
$pdo->exec("DELETE FROM users WHERE username = 'admin'");

// Créer un nouvel admin
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, email, password, full_name, role) 
        VALUES ('admin', 'admin@annuaire.bf', :password, 'Administrateur', 'admin')";
$stmt = $pdo->prepare($sql);
$stmt->execute([':password' => $hash]);

echo "✅ Admin créé avec succès !<br>";
echo "🔑 Identifiants : <strong>admin</strong> / <strong>admin123</strong><br>";
echo "<a href='admin/login.php'>Se connecter</a>";
