<?php
// Requiere sesión iniciada
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Requiere ser admin
function requireAdmin() {
    if ($_SESSION['role'] !== 'admin') {
        header("Location: dashboard.php");
        exit;
    }
}