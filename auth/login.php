<?php
session_start();
require_once __DIR__ . "/../src/config/db.php";

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "error" => "Método no permitido"]);
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($username === "" || $password === "") {
    echo json_encode(["success" => false, "error" => "Usuario y contraseña son obligatorios"]);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["success" => false, "error" => "Usuario no encontrado"]);
    exit;
}

if (!password_verify($password, $user["password"])) {
    echo json_encode(["success" => false, "error" => "Contraseña incorrecta"]);
    exit;
}

// Login exitoso: guardar sesión
$_SESSION["user_id"] = $user["id"];
$_SESSION["role"] = $user["role"];

echo json_encode(["success" => true, "role" => $user["role"]]);
