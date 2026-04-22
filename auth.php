<?php
session_start();

// Si la marca de 'usuario_autenticado' no existe, lo mandamos al login
if (!isset($_SESSION['usuario_autenticado']) || $_SESSION['usuario_autenticado'] !== true) {
    header("Location: login.php");
    exit();
}
?>