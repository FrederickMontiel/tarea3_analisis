<?php
// Página de inicio — redirige según estado de sesión
session_start();
if (isset($_SESSION['usuario_id'])) {
    header('Location: app/encrypt.php');
} else {
    header('Location: auth/login.php');
}
exit;
