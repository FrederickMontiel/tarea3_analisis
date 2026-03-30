<?php
// Guard de autenticación — incluir en cada página protegida
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/app') . '/auth/login.php');
    exit;
}
