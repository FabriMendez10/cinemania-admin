<?php
session_start();

// Solo permitir acceso a usuarios logueados con rol "admin"
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../src/config/db.php";

// Obtener sucursales
$sucursales = $pdo->query("SELECT id, nombre FROM sucursales")->fetchAll(PDO::FETCH_ASSOC);

// Sucursal seleccionada
$sucursal_id = $_GET['sucursal_id'] ?? $sucursales[0]['id'];

// Guardar stats_diarias si no existen para el día anterior
$fechaAyer = date('Y-m-d', strtotime('-1 day'));
$checkStatsStmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM stats_diarias 
    WHERE fecha = :fecha AND sucursal_id = :sucursal_id
");
$checkStatsStmt->execute(['fecha' => $fechaAyer, 'sucursal_id' => $sucursal_id]);
$statsGuardadas = $checkStatsStmt->fetchColumn() > 0;

if (!$statsGuardadas) {
    require_once "guardar_stats_diarias.php";
}

// === CONSULTAS MODIFICADAS ===

// Entradas vendidas HOY para la sucursal
$entradasHoyStmt = $pdo->prepare("
    SELECT COALESCE(SUM(s.cantidad), 0) 
    FROM sales s 
    WHERE DATE(s.created_at) = CURDATE() AND s.sucursal_id = :sucursal_id
");
$entradasHoyStmt->execute(['sucursal_id' => $sucursal_id]);
$entradasHoy = $entradasHoyStmt->fetchColumn();

// Recaudación HOY para la sucursal
$recaudacionHoyStmt = $pdo->prepare("
    SELECT COALESCE(SUM(s.total), 0) 
    FROM sales s 
    WHERE DATE(s.created_at) = CURDATE() AND s.sucursal_id = :sucursal_id
");
$recaudacionHoyStmt->execute(['sucursal_id' => $sucursal_id]);
$recaudacionHoy = $recaudacionHoyStmt->fetchColumn();

// Funciones activas hoy (esto sí usa tabla shows)
$funcionesActivasStmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM shows 
    WHERE show_datetime >= NOW() AND sucursal_id = :sucursal_id
");
$funcionesActivasStmt->execute(['sucursal_id' => $sucursal_id]);
$funcionesActivas = $funcionesActivasStmt->fetchColumn();

// Película más vista para la sucursal
$peliculaMasVistaStmt = $pdo->prepare("
    SELECT m.title, SUM(s.cantidad) AS total
    FROM sales s
    JOIN shows sh ON s.show_id = sh.id
    JOIN movies m ON sh.movie_id = m.id
    WHERE s.sucursal_id = :sucursal_id
    GROUP BY m.id
    ORDER BY total DESC
    LIMIT 1
");
$peliculaMasVistaStmt->execute(['sucursal_id' => $sucursal_id]);
$peliculaMasVista = $peliculaMasVistaStmt->fetch(PDO::FETCH_ASSOC);

// Ventas últimos 7 días
$fechaInicio = date('Y-m-d', strtotime('-6 days'));
$ventasSemanaStmt = $pdo->prepare("
    SELECT DATE(s.created_at) AS fecha, COALESCE(SUM(s.cantidad),0) AS total
    FROM sales s
    WHERE s.sucursal_id = :sucursal_id
      AND DATE(s.created_at) BETWEEN :fechaInicio AND CURDATE()
    GROUP BY fecha
    ORDER BY fecha ASC
");
$ventasSemanaStmt->execute([
    'sucursal_id' => $sucursal_id,
    'fechaInicio' => $fechaInicio
]);
$ventasSemana = $ventasSemanaStmt->fetchAll(PDO::FETCH_ASSOC);

// Generar labels de los días y datos
setlocale(LC_TIME, 'es_ES.UTF-8'); // Verifica que esta localización esté habilitada en tu servidor
$labels = [];
$datosEntradas = [];
for($i=0; $i<7; $i++){
    $dia = date('Y-m-d', strtotime("-".(6 - $i)." days"));
    $labels[] = strftime('%a', strtotime($dia));
    $found = false;
    foreach($ventasSemana as $venta){
        if($venta['fecha'] === $dia){
            $datosEntradas[] = (int)$venta['total'];
            $found = true;
            break;
        }
    }
    if(!$found) $datosEntradas[] = 0;
}

// Formato de dinero
function formatMoney($amount){
    return number_format($amount, 0, ',', '.');
}
?>


<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel de Administración - Cine</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
  --bg:#0f1724; --card:#0b1220; --muted:#9ca3af; --accent:#ff6b6b; --accent-2:#6b9bff; --text:#e6eef8;
}
.light{--bg:#f8fafc; --card:#fff; --muted:#6b7280; --accent:#ff385c; --accent-2:#1e40af; --text:#0b1220;}
*{box-sizing:border-box}
body{font-family:Inter, sans-serif; margin:0; background:var(--bg); color:var(--text);}
.container{max-width:1200px; margin:28px auto; padding:20px;}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;}
.header h1{font-size:20px;margin:0;}
.controls{display:flex;gap:10px;align-items:center;}
.btn{background:transparent;border:1px solid rgba(255,255,255,0.06);padding:8px 12px;border-radius:10px;cursor:pointer;}
.btn:hover{transform:translateY(-2px);transition:transform .18s;}

.grid{display:grid;grid-template-columns:repeat(12,1fr);gap:16px;}
.card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));padding:16px;border-radius:12px;box-shadow:0 6px 18px rgba(2,6,23,0.6);}
.card.small{grid-column:span 3;display:flex;flex-direction:column;gap:8px;}
.card.large{grid-column:span 6;}
.card.xlarge{grid-column:span 12;}
.stat-title{font-size:13px;color:var(--muted);}
.stat-value{font-size:28px;font-weight:700;}
.stat-sub{font-size:12px;color:var(--muted);}
.pulse{animation:pulse 2s infinite;}
@keyframes pulse{0%{transform:scale(1)}50%{transform:scale(1.02)}100%{transform:scale(1)}}
.card{opacity:0; transform:translateY(12px); transition:all .5s cubic-bezier(.2,.9,.3,1);}
.card.visible{opacity:1; transform:translateY(0);}
.chart-wrap{height:220px;}
.theme-toggle{display:flex;align-items:center;gap:8px;}
.theme-toggle input{display:none;}
.toggle-track{width:48px;height:26px;border-radius:999px;background:rgba(255,255,255,0.08);position:relative;}
.toggle-thumb{width:20px;height:20px;border-radius:50%;background:var(--card);position:absolute;top:3px;left:3px;transition:left .2s;}
.light .toggle-thumb{left:25px;}
select{padding:5px;border-radius:5px;border:none;}
</style>
</head>
<body>
<div class="container" id="app">
  <div class="header">
    <h1>🎬 Panel de Administración - Cine</h1>
    <p>Bienvenido <strong><?= htmlspecialchars($_SESSION["role"]) ?></strong></p>

    <a href="../auth/logout.php">🚪 Cerrar sesión</a>
    <a href="../public/register.php">👤 Crear usuario</a>
    <a href="peliculas.php">📽 Añadir Película</a>
    <a href="scan.php">🎟 Validar Ticket</a>
    <div class="controls">
      <div class="theme-toggle btn" id="themeToggle" title="Cambiar modo">
        <div class="toggle-track"><div class="toggle-thumb"></div></div>
      </div>
      <button class="btn" onclick="checkAndRefresh()">Refrescar</button>
    </div>
  </div>

  <form method="get">
    <label for="sucursal_id">Sucursal:</label>
    <select name="sucursal_id" id="sucursal_id" onchange="this.form.submit()">
      <?php foreach($sucursales as $s): ?>
        <option value="<?= $s['id'] ?>" <?= $s['id'] == $sucursal_id ? 'selected' : '' ?>>
          <?= htmlspecialchars($s['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>

  <div class="grid">
    <div class="card small">
      <div class="stat-title">🎟 Entradas Hoy</div>
      <div class="stat-value"><span class="counter" data-target="<?= $entradasHoy ?>">0</span></div>
      <div class="stat-sub">Entradas vendidas hoy</div>
    </div>
    <div class="card small">
      <div class="stat-title">💰 Recaudación Hoy</div>
      <div class="stat-value"><span class="counter" data-target="<?= $recaudacionHoy ?>">0</span></div>
      <div class="stat-sub">Total en la sucursal seleccionada</div>
    </div>
    <div class="card small">
      <div class="stat-title">📆 Funciones Activas</div>
      <div class="stat-value"><span class="counter" data-target="<?= $funcionesActivas ?>">0</span></div>
      <div class="stat-sub">Funciones próximas</div>
    </div>
    <div class="card small">
      <div class="stat-title">⭐ Película más vista</div>
      <div class="stat-value" style="font-size:16px"><?= $peliculaMasVista ? htmlspecialchars($peliculaMasVista['title']) : 'N/A' ?></div>
      <div class="stat-sub">Basado en ventas totales</div>
    </div>

    <div class="card large">
      <div class="stat-title">Histórico Entradas Última Semana</div>
      <div class="chart-wrap"><canvas id="ticketsChart"></canvas></div>
    </div>

    <div class="card large">
      <div class="stat-title">Distribución por Salas</div>
      <div class="chart-wrap"><canvas id="occupancyChart"></canvas></div>
    </div>
  </div>
</div>

<script>
// Contadores animados
function animateCounters(){
  const counters = document.querySelectorAll('.counter');
  counters.forEach(el => {
    const target = parseFloat(el.getAttribute('data-target')) || 0;
    const duration = 1200;
    const start = 0;
    const startTime = performance.now();
    function step(now){
      const progress = Math.min((now - startTime) / duration, 1);
      const value = start + (target - start) * progress;
      el.textContent = Number.isInteger(target) ? Math.round(value) : value.toFixed(2);
      if(progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  });
}

function revealCards(){
  document.querySelectorAll('.card').forEach((c,i) => setTimeout(() => c.classList.add('visible'), 80 * i));
}

// Theme toggle
const toggle = document.getElementById('themeToggle');
(function(){
  const saved = localStorage.getItem('themeMode');
  if(saved === 'light') document.documentElement.classList.add('light');
})();
toggle.addEventListener('click', () => {
  document.documentElement.classList.toggle('light');
  localStorage.setItem('themeMode', document.documentElement.classList.contains('light') ? 'light' : 'dark');
});

// Charts
function initCharts(){
  const ctx = document.getElementById('ticketsChart').getContext('2d');
  const labels = <?= json_encode($labels) ?>;
  const dataEntradas = <?= json_encode($datosEntradas) ?>;
  
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: 'Entradas',
        data: dataEntradas,
        tension: 0.3,
        borderWidth: 2,
        fill: true,
        borderColor: 'var(--accent)',
        backgroundColor: 'rgba(255,107,107,0.3)',
        pointRadius: 4,
        pointBackgroundColor: 'var(--accent)'
      }]
    },
    options: {
      plugins: {legend: {display: false}},
      scales: {
        y: {beginAtZero: true, ticks: {color: 'var(--text)'}},
        x: {ticks: {color: 'var(--text)'}}
      }
    }
  });

  const occupancyCtx = document.getElementById('occupancyChart').getContext('2d');
  new Chart(occupancyCtx, {
    type: 'doughnut',
    data: {
      labels: ['Sala 1','Sala 2','Sala 3','Sala 4'],
      datasets: [{
        data: [70,80,65,75],
        hoverOffset: 6,
        backgroundColor: [
          'rgba(255,107,107,0.7)',
          'rgba(107,155,255,0.7)',
          'rgba(107,255,142,0.7)',
          'rgba(255,201,107,0.7)'
        ]
      }]
    },
    options: {
      plugins: {legend: {position: 'bottom', labels: {color: 'var(--text)'}}}
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  revealCards();
  animateCounters();
  initCharts();
});

function checkAndRefresh(){
  const faltaStats = <?= $statsGuardadas ? 'false' : 'true' ?>;
  if(faltaStats){
    alert("⚠️ Aún no se habían guardado las estadísticas del día anterior. Se acaban de guardar.");
    setTimeout(() => location.reload(), 800);
  } else {
    location.reload();
  }
}
</script>

</body>
</html>
