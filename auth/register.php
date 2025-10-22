<?php
session_start();
require_once __DIR__ . "/../src/config/db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../public/login.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $role = $_POST["role"] ?? "";

    if ($username === "" || $password === "" || !in_array($role, ["admin", "empleado"])) {
        $error = "Todos los campos son obligatorios y el rol debe ser válido.";
    } else {
        // Verificar si ya existe
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = "El usuario ya existe.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $hashed, $role])) {
                $success = "Usuario creado correctamente.";
            } else {
                $error = "Error al crear usuario.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Registrar Usuario</title></head>
<body>
<h2>Registrar Nuevo Usuario</h2>
<?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if ($success): ?><p style="color:green;"><?= htmlspecialchars($success) ?></p><?php endif; ?>

<form method="post">
    <input type="text" name="username" placeholder="Usuario" required><br><br>
    <input type="password" name="password" placeholder="Contraseña" required><br><br>
    <label>Rol:</label>
    <select name="role" required>
        <option value="">Selecciona rol</option>
        <option value="admin">Admin</option>
        <option value="empleado">Empleado</option>
        <option value="empleado">Totem</option>

    </select><br><br>
    <button type="submit">Crear Usuario</button>
</form>

<p><a href="../public/dashboard_admin.php">Volver al Panel Admin</a></p>
</body>
</html>
