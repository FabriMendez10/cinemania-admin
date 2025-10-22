<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../src/config/db.php";

// Obtener lista de sucursales
$sucursales = $pdo->query("SELECT id, nombre FROM sucursales")->fetchAll(PDO::FETCH_ASSOC);

// AGREGAR PELÍCULA
if(isset($_POST['action']) && $_POST['action'] === 'add'){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $duration = intval($_POST['duration']);
    $poster = $_POST['poster'];

    $stmt = $pdo->prepare("INSERT INTO movies (title, description, poster, duration) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $description, $poster, $duration]);

    header("Location: peliculas.php");
    exit;
}

// AGREGAR SHOW
if(isset($_POST['action']) && $_POST['action'] === 'add_show'){
    $movie_id = intval($_POST['movie_id']);
    $sala = $_POST['sala'];
    $formato = $_POST['formato'];
    $show_datetime = $_POST['show_datetime'];
    $precio = floatval($_POST['precio']);
    $sucursal_id = intval($_POST['sucursal_id']);
    $asientos = intval($_POST['asientos']);

    $stmt = $pdo->prepare("
        INSERT INTO shows (movie_id, sucursal_id, sala, formato, show_datetime, precio, asientos)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$movie_id, $sucursal_id, $sala, $formato, $show_datetime, $precio, $asientos]);

    header("Location: peliculas.php");
    exit;
}

// ELIMINAR PELÍCULA
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id=?");
    $stmt->execute([$id]);
    header("Location: peliculas.php");
    exit;
}

// LISTAR PELÍCULAS
$stmt = $pdo->query("SELECT * FROM movies ORDER BY created_at DESC");
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Películas</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
    th { background: #f0f0f0; }
    img { max-height: 80px; }
    form { margin-top: 20px; }
    input, textarea, select { width: 100%; margin-bottom: 10px; }
    button { padding: 8px 12px; }
    .small-input { width: 120px; }
    .form-inline input { width: auto; margin-right: 5px; }
    .show-form { margin-top: 10px; padding: 8px; background: #f9f9f9; border: 1px solid #ddd; }
    .shows-table { font-size: 14px; margin-top: 5px; }
  </style>
</head>
<body>
  <h1>Películas</h1>
  <p><a href="dashboard.php">← Volver al panel</a></p>

  <!-- FORMULARIO PARA AGREGAR PELÍCULA -->
  <h2>Agregar Película</h2>
  <form action="peliculas.php" method="post">
    <input type="hidden" name="action" value="add">

    <label>Título</label>
    <input type="text" name="title" required>

    <label>Descripción</label>
    <textarea name="description"></textarea>

    <label>Duración (minutos)</label>
    <input type="number" name="duration" min="1">

    <label>Poster (URL de la imagen)</label>
    <input type="url" name="poster" placeholder="https://ejemplo.com/poster.jpg">

    <button type="submit">Agregar</button>
  </form>

  <!-- LISTADO DE PELÍCULAS -->
  <h2>Listado de Películas</h2>
  <table>
    <thead>
      <tr>
        <th>Poster</th>
        <th>Título</th>
        <th>Duración</th>
        <th>Descripción</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($movies as $m): ?>
        <tr>
          <td>
            <?php if($m['poster']): ?>
              <img src="<?= htmlspecialchars($m['poster']) ?>" alt="">
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($m['title']) ?></td>
          <td><?= $m['duration'] ?> min</td>
          <td><?= htmlspecialchars($m['description']) ?></td>
          <td>
            <a href="peliculas.php?delete=<?= $m['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar esta película?')">🗑 Eliminar</a>

            <!-- FORMULARIO PARA AGREGAR SHOW -->
            <div class="show-form">
              <form action="peliculas.php" method="post">
                <input type="hidden" name="action" value="add_show">
                <input type="hidden" name="movie_id" value="<?= $m['id'] ?>">

                <label style="font-size:12px;">Sucursal</label>
                <select name="sucursal_id" required class="small-input">
                  <?php foreach($sucursales as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nombre']) ?></option>
                  <?php endforeach; ?>
                </select>

                <label style="font-size:12px;">Sala</label>
                <input type="text" name="sala" required class="small-input">

                <label style="font-size:12px;">Formato</label>
                <select name="formato" required class="small-input">
                  <option value="2D">2D</option>
                  <option value="3D">3D</option>
                </select>

                <label style="font-size:12px;">Fecha y Hora</label>
                <input type="datetime-local" name="show_datetime" required class="small-input">

                <label style="font-size:12px;">Precio</label>
                <input type="number" step="0.01" name="precio" required class="small-input">

                <label style="font-size:12px;">Asientos disponibles</label>
                <input type="number" name="asientos" min="1" value="50" required class="small-input">

                <button type="submit" style="margin-top:5px;">🎟 Agregar Show</button>
              </form>
            </div>
          </td>
        </tr>

        <!-- MOSTRAR FUNCIONES EXISTENTES -->
        <?php
        $stmtShows = $pdo->prepare("SELECT s.*, su.nombre AS sucursal_nombre FROM shows s LEFT JOIN sucursales su ON s.sucursal_id = su.id WHERE s.movie_id = ? ORDER BY s.show_datetime ASC");
        $stmtShows->execute([$m['id']]);
        $shows = $stmtShows->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <?php if($shows): ?>
        <tr>
          <td colspan="5">
            <strong>Funciones programadas:</strong>
            <table class="shows-table" width="100%">
              <thead>
                <tr>
                  <th>Fecha y Hora</th>
                  <th>Sucursal</th>
                  <th>Sala</th>
                  <th>Formato</th>
                  <th>Precio</th>
                  <th>Asientos</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($shows as $s): ?>
                <tr>
                  <td><?= date('d/m/Y H:i', strtotime($s['show_datetime'])) ?></td>
                  <td><?= htmlspecialchars($s['sucursal_nombre'] ?? '-') ?></td>
                  <td><?= htmlspecialchars($s['sala']) ?></td>
                  <td><?= htmlspecialchars($s['formato']) ?></td>
                  <td>$<?= number_format($s['precio'], 2) ?></td>
                  <td><?= $s['asientos'] ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </td>
        </tr>
        <?php endif; ?>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
