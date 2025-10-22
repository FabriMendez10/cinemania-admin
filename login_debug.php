<?php
session_start();
require_once __DIR__ . "/src/config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    echo "<h3>Datos recibidos:</h3>";
    echo "Username: " . htmlspecialchars($username) . "<br>";
    echo "Password: " . htmlspecialchars($password) . "<br>";

    if ($username === "" || $password === "") {
        echo "<p style='color:red;'>Error: Usuario y contraseña son obligatorios.</p>";
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "<p style='color:red;'>Error: Usuario no encontrado en la base de datos.</p>";
        exit;
    }

    echo "<p>Hash guardado en la base de datos: " . htmlspecialchars($user['password']) . "</p>";

    if (password_verify($password, $user['password'])) {
        echo "<p style='color:green;'>Contraseña verificada correctamente.</p>";
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];
        echo "<p>Sesión iniciada para usuario con rol: " . htmlspecialchars($user["role"]) . "</p>";
        // Aquí puedes redirigir si quieres
    } else {
        echo "<p style='color:red;'>Error: Contraseña incorrecta.</p>";
    }
} else {
?>

<form method="post">
    <label>Usuario:</label><br>
    <input type="text" name="username" required><br><br>
    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit">Iniciar Sesión</button>
</form>

<?php } ?>
