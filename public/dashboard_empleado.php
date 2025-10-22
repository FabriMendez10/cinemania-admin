<?php
session_start();

// Solo permitir acceso a empleados
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "empleado") {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel del Empleado - Cine</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    a {
      display: inline-block;
      margin-right: 10px;
      margin-bottom: 10px;
      padding: 10px 15px;
      background: #28a745;
      color: white;
      text-decoration: none;
      border-radius: 4px;
    }
    a:hover {
      background: #1e7e34;
    }
  </style>
</head>
<body>
  <h1>🎫 Panel del Empleado</h1>
  <p>Bienvenido <strong><?= htmlspecialchars($_SESSION["role"]) ?></strong></p>

  <a href="../auth/logout.php">🚪 Cerrar sesión</a>
  <a href="scan.php">🎟 Validar Ticket</a>
</body>
</html>
