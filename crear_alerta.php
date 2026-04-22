<?php
include('db_conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $par_divisas = $_POST['par_divisas'];
    $condicion = $_POST['condicion'];     
    $tasa_objetivo = $_POST['tasa_objetivo'];
    $usuario_id = 1;
    $estado = 'ACTIVO';
    $sql = "INSERT INTO alertas (usuario_id, par_divisas, condicion, tasa_objetivo, estado) 
            VALUES ('$usuario_id', '$par_divisas', '$condicion', '$tasa_objetivo', '$estado')";

    if (mysqli_query($conexion, $sql)) {
        echo "¡Alerta creada con éxito!";
        
        header("Location: alertas.php");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>