<?php
$conexion = mysqli_connect("localhost", "root", "", "exchange_alerts");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>