<?php
require_once "../src/config/db.php";

$fecha = date('Y-m-d', strtotime('-1 day'));

$sucursales = $pdo->query("SELECT id FROM sucursales")->fetchAll(PDO::FETCH_ASSOC);

foreach ($sucursales as $sucursal) {
    $sucursal_id = $sucursal['id'];

    // Verificar si ya existen stats
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM stats_diarias WHERE fecha = :fecha AND sucursal_id = :sucursal_id");
    $stmt->execute(['fecha' => $fecha, 'sucursal_id' => $sucursal_id]);
    if ($stmt->fetchColumn() > 0) continue;

    // Entradas
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(s.cantidad),0)
        FROM sales s
        JOIN shows sh ON s.show_id = sh.id
        WHERE DATE(s.created_at) = :fecha AND sh.sucursal_id = :sucursal_id
    ");
    $stmt->execute(['fecha' => $fecha, 'sucursal_id' => $sucursal_id]);
    $entradas = $stmt->fetchColumn();

    // Recaudación
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(s.total),0)
        FROM sales s
        JOIN shows sh ON s.show_id = sh.id
        WHERE DATE(s.created_at) = :fecha AND sh.sucursal_id = :sucursal_id
    ");
    $stmt->execute(['fecha' => $fecha, 'sucursal_id' => $sucursal_id]);
    $recaudacion = $stmt->fetchColumn();

    // Funciones
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM shows
        WHERE DATE(show_datetime) = :fecha AND sucursal_id = :sucursal_id
    ");
    $stmt->execute(['fecha' => $fecha, 'sucursal_id' => $sucursal_id]);
    $funciones = $stmt->fetchColumn();

    // Película más vista
    $stmt = $pdo->prepare("
        SELECT m.title
        FROM sales s
        JOIN shows sh ON s.show_id = sh.id
        JOIN movies m ON sh.movie_id = m.id
        WHERE DATE(s.created_at) = :fecha AND sh.sucursal_id = :sucursal_id
        GROUP BY m.id
        ORDER BY SUM(s.cantidad) DESC
        LIMIT 1
    ");
    $stmt->execute(['fecha' => $fecha, 'sucursal_id' => $sucursal_id]);
    $peliculaMasVista = $stmt->fetchColumn();

    // Insertar
    $insert = $pdo->prepare("
        INSERT INTO stats_diarias (sucursal_id, fecha, entradas, recaudacion, funciones, pelicula_mas_vista)
        VALUES (:sucursal_id, :fecha, :entradas, :recaudacion, :funciones, :pelicula)
    ");
    $insert->execute([
        'sucursal_id' => $sucursal_id,
        'fecha' => $fecha,
        'entradas' => $entradas,
        'recaudacion' => $recaudacion,
        'funciones' => $funciones,
        'pelicula' => $peliculaMasVista
    ]);
}
