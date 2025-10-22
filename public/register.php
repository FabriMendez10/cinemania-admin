<?php
session_start();
require_once __DIR__ . "/../src/config/db.php";

// Verificar que el usuario sea admin
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

$mensaje = "";
$error = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $role     = $_POST["role"] ?? "empleado"; // por defecto empleado

    if ($username === "" || $password === "") {
        $error = "Todos los campos son obligatorios.";
    } else {
        // Verificar si el usuario ya existe
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $error = "El nombre de usuario ya existe.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hashed, $role]);
            $mensaje = "✅ Usuario creado exitosamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Crear Usuario</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f4f4f4; }
    form { background: #fff; padding: 20px; border: 1px solid #ccc; max-width: 400px; margin: auto; }
    input, select, button { width: 100%; margin-bottom: 10px; padding: 10px; }
    .msg { margin-bottom: 10px; padding: 10px; }
    .error { background: #ffcdd2; color: #b71c1c; }
    .success { background: #c8e6c9; color: #256029; }
    a { text-decoration: none; color: #007bff; }
  </style>
</head>
<body>

<h2 style="text-align:center;">👤 Crear Nuevo Usuario</h2>

<?php if ($error): ?>
  <div class="msg error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($mensaje): ?>
  <div class="msg success"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<form method="post">
  <label>Nombre de usuario</label>
  <input type="text" name="username" required>

  <label>Contraseña</label>
  <input type="password" name="password" required>

  <label>Rol</label>
  <select name="role" required>
    <option value="empleado">Empleado</option>
    <option value="admin">Administrador</option>
    <option value="totem">Totem</option>
  </select>

  <button type="submit">Crear Usuario</button>
</form>

<p style="text-align:center; margin-top:20px;">
  <a href="../public/dashboard.php">← Volver al Panel</a>
</p>

</body>
</html>
