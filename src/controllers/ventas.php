<?php
require_once __DIR__ . '/../config/db.php'; // tu conexión PDO o mysqli

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $show_id  = intval($_POST['show_id']);
    $sector   = $_POST['sector'];
    $cantidad = intval($_POST['cantidad']);
    $email    = $_POST['user_email'];

    // 1. Traer capacidad de la sala + ya vendidos
    $sql = "
        SELECT 
            r.capacidad_adelante,
            r.capacidad_medio,
            r.capacidad_atras,
            IFNULL(SUM(CASE WHEN sa.sector = 'adelante' AND sa.pago_estado='aprobado' THEN sa.cantidad END),0) AS vendidos_adelante,
            IFNULL(SUM(CASE WHEN sa.sector = 'medio' AND sa.pago_estado='aprobado' THEN sa.cantidad END),0) AS vendidos_medio,
            IFNULL(SUM(CASE WHEN sa.sector = 'atras' AND sa.pago_estado='aprobado' THEN sa.cantidad END),0) AS vendidos_atras
        FROM shows s
        JOIN rooms r ON s.room_id = r.id
        LEFT JOIN sales sa ON sa.show_id = s.id
        WHERE s.id = ?
        GROUP BY r.id, s.id
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$show_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        die("Función no encontrada.");
    }

    // 2. Calcular disponibles
    switch ($sector) {
        case 'adelante':
            $disponibles = $data['capacidad_adelante'] - $data['vendidos_adelante'];
            break;
        case 'medio':
            $disponibles = $data['capacidad_medio'] - $data['vendidos_medio'];
            break;
        case 'atras':
            $disponibles = $data['capacidad_atras'] - $data['vendidos_atras'];
            break;
        default:
            die("Sector inválido.");
    }

    // 3. Validar si hay cupos
    if ($cantidad > $disponibles) {
        die("⚠️ No hay suficientes asientos en el sector '$sector'. Quedan $disponibles.");
    }

    // 4. Registrar la venta (estado pendiente hasta que pague)
    $sqlInsert = "INSERT INTO sales (show_id, sector, user_email, cantidad, total, pago_estado) 
                  VALUES (?, ?, ?, ?, ?, 'pendiente')";
    $stmt = $pdo->prepare($sqlInsert);

    // Suponemos que el precio está en la tabla shows
    $precioStmt = $pdo->prepare("SELECT precio FROM shows WHERE id = ?");
    $precioStmt->execute([$show_id]);
    $precio = $precioStmt->fetchColumn();

    $total = $cantidad * $precio;

    if ($stmt->execute([$show_id, $sector, $email, $cantidad, $total])) {
        echo "✅ Venta registrada en estado pendiente.";
    } else {
        echo "❌ Error al registrar la venta.";
    }
}
?>