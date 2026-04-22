<?php
@include 'db_conexion.php';

// 1. Obtener precios actuales usando cURL (más seguro que file_get_contents)
$url = "https://api.frankfurter.app/latest?from=USD";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Esto evita errores de certificado en XAMPP
$json = curl_exec($ch);
curl_close($ch);

if (!$json) {
    die("Error: No se pudo conectar con la API de divisas. Verifica tu internet.");
}

$data = json_decode($json, true);
$precios = $data['rates'];

// 2. Consultar las alertas que siguen "activas"
$usuario = "Petra Rivera Morales"; 
$query = "SELECT * FROM alertas WHERE estado = 'activo' AND usuario = '$usuario'";
$resultado = mysqli_query($conexion, $query);

$alertasEncontradas = 0;

while ($alerta = mysqli_fetch_assoc($resultado)) {
    $par = $alerta['moneda_codigo']; 
    $tipo = $alerta['tipo_alerta'];  
    $objetivo = $alerta['precio_objetivo'];
    
    // Extraer la moneda de destino (ej: de USD/MXN saca MXN)
    $partes = explode('/', $par);
    $monedaDestino = isset($partes[1]) ? $partes[1] : $par; 

    if (isset($precios[$monedaDestino])) {
        $precioActual = $precios[$monedaDestino];
        $notificar = false;

        // 3. Lógica de comparación
        if ($tipo == 'encima' && $precioActual >= $objetivo) {
            $notificar = true;
        } elseif ($tipo == 'debajo' && $precioActual <= $objetivo) {
            $notificar = true;
        }

        if ($notificar) {
            $id = $alerta['id'];
            mysqli_query($conexion, "UPDATE alertas SET estado = 'notificado' WHERE id = $id");
            echo "<b>¡ALERTA CUMPLIDA!</b> El par $par llegó a $precioActual (Tu objetivo era $objetivo).<br>";
            $alertasEncontradas++;
        }
    }
}

if ($alertasEncontradas === 0) {
    echo "Verificación completada. No hay alertas cumplidas en este momento.";
}
?>