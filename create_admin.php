<?php
require_once __DIR__ . "/src/config/db.php";

$username = "admin";
$password = "123456"; // Cambia esto si querés
$role = "admin";

// Borrar si ya existe
$pdo->prepare("DELETE FROM users WHERE username = ?")->execute([$username]);

// Hashear la contraseña
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insertar nuevo usuario
$stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
$stmt->execute([$username, $hashed, $role]);

echo "✅ Usuario admin creado con éxito. Podés iniciar sesión con:<br>";
echo "👤 Usuario: <strong>$username</strong><br>";
echo "🔒 Contraseña: <strong>$password</strong>";
