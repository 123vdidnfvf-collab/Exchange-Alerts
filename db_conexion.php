<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "exchange_alerts";


$conexion = @mysqli_connect($host, $user, $pass, $db);

// Si no conecta en 1 segundo, no te detengas, sigue adelante
if (!$conexion) {
    $db_error = true; 
} else {
    $db_error = false;
    mysqli_set_charset($conexion, "utf8mb4");
}
?>