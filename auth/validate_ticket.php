<?php
session_start();
require_once __DIR__ . "/../src/config/db.php";

header("Content-Type: application/json");

// (opcional) solo personal logueado puede validar:
if (!isset($_SESSION["user_id"])) {
  echo json_encode(["success" => false, "message" => "No autorizado"]);
  exit;
}

$body = file_get_contents("php://input");
$data = json_decode($body, true);
$token = $data["token"] ?? "";

if ($token === "") {
  echo json_encode(["success" => false, "message" => "Token inválido"]);
  exit;
}

/*
  Necesitamos:
  - sales.cantidad
  - shows.sala, shows.formato, shows.fecha, shows.hora
  - movies.title
*/
$sql = "
SELECT 
  sa.id              AS venta_id,
  sa.cantidad        AS cantidad,
  sa.pago_estado     AS pago_estado,
  sa.usado_en        AS usado_en,
  s.sala             AS sala,
  s.formato          AS formato,
  s.fecha            AS fecha,
  s.hora             AS hora,
  m.title            AS pelicula
FROM sales sa
JOIN shows s  ON sa.show_id = s.id
JOIN movies m ON s.movie_id = m.id
WHERE sa.qr_token = ?
LIMIT 1
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$token]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
  echo json_encode(["success" => false, "message" => "❌ Boleto no encontrado"]);
  exit;
}

if ($row["pago_estado"] !== "aprobado") {
  echo json_encode(["success" => false, "message" => "❌ El pago no está aprobado"]);
  exit;
}

if (!empty($row["usado_en"])) {
  echo json_encode([
    "success" => false,
    "message" => "⚠️ Boleto ya usado",
    "data" => [
      "venta_id" => (int)$row["venta_id"],
      "pelicula" => $row["pelicula"],
      "sala"     => $row["sala"],
      "formato"  => $row["formato"],
      "cantidad" => (int)$row["cantidad"],
      "fecha"    => $row["fecha"],
      "hora"     => $row["hora"],
      "usado_en" => $row["usado_en"],
    ]
  ]);
  exit;
}

// Marcar como usado AHORA
$upd = $pdo->prepare("UPDATE sales SET usado_en = NOW() WHERE id = ?");
$upd->execute([$row["venta_id"]]);

echo json_encode([
  "success" => true,
  "message" => "✅ Boleto válido, acceso permitido",
  "data" => [
    "venta_id" => (int)$row["venta_id"],
    "pelicula" => $row["pelicula"],
    "sala"     => $row["sala"],
    "formato"  => $row["formato"],   // 2D o 3D
    "cantidad" => (int)$row["cantidad"], // cuántos boletos compró
    "fecha"    => $row["fecha"],
    "hora"     => $row["hora"],
    "usado_en" => date("Y-m-d H:i:s"),
  ]
]);