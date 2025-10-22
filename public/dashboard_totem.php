<?php
session_start();

// Solo permitir acceso a usuarios logueados con rol totem
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "totem") {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../src/config/db.php";


try {
    $pdo = new PDO("mysql:host=localhost;dbname=cine_app;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $mensaje = "";
    $estado = "";
    $codigo_mostrar = "";
    $cantidad_entradas = 0;
    $pdf_url = "";

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'canjear') {
        $input_token = trim($_POST['token'] ?? '');
        if (empty($input_token)) {
            $mensaje = "Por favor ingresa un código.";
            $estado = "warning";
        } else {
            $stmt = $pdo->prepare("
                SELECT s.*, sh.show_datetime, sh.movie_id, sh.id as show_id, m.title
                FROM sales s
                INNER JOIN shows sh ON s.show_id = sh.id
                INNER JOIN movies m ON sh.movie_id = m.id
                WHERE s.token_code = ? AND s.token_expiration >= NOW() AND s.pago_estado='aprobado'
            ");
            $stmt->execute([$input_token]);
            $venta = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($venta) {
                $stmt = $pdo->prepare("UPDATE sales SET pago_estado='canjeado' WHERE id = ?");
                $stmt->execute([$venta['id']]);

                $mensaje = "Entrada validada con éxito! Disfruta de la película.";
                $estado = "success";
                $codigo_mostrar = $venta['token_code'];
                $cantidad_entradas = $venta['cantidad'];

                // Generar PDF
                $pdf = new \TCPDF();
                $pdf->AddPage();
                $pdf->SetFont('helvetica', '', 12);
                $html = "
                    <h1>Factura de Compra - Cine</h1>
                    <p><strong>Código de entrada:</strong> {$venta['token_code']}</p>
                    <p><strong>Usuario:</strong> {$venta['user_email']}</p>
                    <p><strong>Película:</strong> {$venta['title']}</p>
                    <p><strong>Fecha:</strong> {$venta['show_datetime']}</p>
                    <p><strong>Cantidad de entradas:</strong> {$venta['cantidad']}</p>
                    <p><strong>Total pagado:</strong> \$ {$venta['total']}</p>
                ";
                $pdf->writeHTML($html, true, false, true, false, '');
                $pdfDir = __DIR__ . "/pdfs";
                if (!is_dir($pdfDir)) mkdir($pdfDir, 0777, true);
                $pdf_path = "$pdfDir/factura_{$venta['id']}.pdf";
                $pdf->Output($pdf_path, 'F');
                $pdf_url = "pdfs/factura_{$venta['id']}.pdf";
            } else {
                $mensaje = "Código inválido, expirado o ya canjeado.";
                $estado = "error";
            }
        }
    }
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tótem de Autogestión - Cine</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Roboto', sans-serif; background: linear-gradient(135deg,#1a1a2e,#162447); color:#fff; display:flex; flex-direction:column; justify-content:center; align-items:center; height:100vh; margin:0; overflow:hidden;}
h1 { font-size:2.5rem; margin-bottom:30px;}
.screen { display:none; flex-direction:column; align-items:center;}
.screen.active { display:flex;}
.big-btn { padding:20px 40px; font-size:2rem; border:none; border-radius:10px; margin:10px; cursor:pointer; background-color:#0f3460; color:#fff; transition:0.3s;}
.big-btn:hover { background-color:#162447;}
form { display:flex; flex-direction:column; align-items:center;}
input { padding:15px; font-size:2rem; width:250px; text-align:center; border-radius:10px; border:none; margin-bottom:20px;}
.mensaje { margin-top:20px; font-size:1.8rem; padding:20px; border-radius:15px; width:90%; max-width:500px; text-align:center;}
.success { background-color:#00b894;}
.error { background-color:#d63031;}
.warning { background-color:#fdcb6e; color:#000;}
.codigo { font-size:3rem; margin-top:20px; background:#1abc9c; color:#fff; padding:20px 40px; border-radius:20px; box-shadow:0 0 20px #16a085; display:inline-block; animation:pulse 1s infinite alternate;}
@keyframes pulse {0%{transform:scale(1);}100%{transform:scale(1.1);}}
.pdf-link {margin-top:15px; display:inline-block; font-size:1.5rem; background:#0f3460; color:#fff; padding:10px 20px; border-radius:10px; text-decoration:none;}
</style>
</head>
<body>

<div class="screen active" id="home">
    <h1>Tótem de Autogestión</h1>
    <button class="big-btn" onclick="showScreen('canjear')">Canjear Entrada</button>
    <button class="big-btn" onclick="showScreen('comprar')">Comprar Entrada</button>
</div>

<div class="screen" id="canjear">
    <h1>Canjear Entrada</h1>
    <form method="POST">
        <input type="hidden" name="action" value="canjear">
        <input type="text" name="token" placeholder="Ingresa tu código" maxlength="6" required autofocus>
        <button type="submit" class="big-btn">Validar</button>
    </form>
    <?php if (!empty($mensaje)): ?>
        <div class="mensaje <?= htmlspecialchars($estado) ?>">
            <?= htmlspecialchars($mensaje) ?>
            <?php if ($estado === "success" && !empty($codigo_mostrar)): ?>
                <div class="codigo"><?= htmlspecialchars($codigo_mostrar) ?></div>
                <p>Cantidad de entradas: <?= $cantidad_entradas ?></p>
                <?php if (!empty($pdf_url)): ?>
                    <a class="pdf-link" href="<?= htmlspecialchars($pdf_url) ?>" target="_blank">Descargar factura PDF</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <button class="big-btn" onclick="showScreen('home')">Volver</button>
</div>

<div class="screen" id="comprar">
    <h1>Comprar Entrada</h1>
    <p>Aquí irá tu formulario de compra/checkout.</p>
    <button class="big-btn" onclick="showScreen('home')">Volver</button>
</div>

<script>
function showScreen(id){
    document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
    document.getElementById(id).classList.add('active');
}
</script>

</body>
</html>
