<?php
// 1. CONFIGURACIÓN DEL SISTEMA Y CONEXIÓN
ini_set('display_errors', 1);
error_reporting(E_ALL);

@include('db_conexion.php');
if (!isset($conexion)) { @include('conexion.php'); }

$nombreUsuario = "Petra Rivera Morales";

// 2. OBTENER PRECIO REAL DESDE LA API (USD a MXN)
$url_api = "https://api.frankfurter.dev/v1/latest?from=USD&to=MXN";
$ch_api = curl_init($url_api);
curl_setopt($ch_api, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch_api, CURLOPT_SSL_VERIFYPEER, false); 
curl_setopt($ch_api, CURLOPT_CONNECTTIMEOUT, 5); 
$response = curl_exec($ch_api);
$http_code = curl_getinfo($ch_api, CURLINFO_HTTP_CODE);
$data_api = json_decode($response, true);

// Verificación de la respuesta de la API
if ($http_code === 200 && isset($data_api['rates']['MXN'])) {
    $precio_actual = $data_api['rates']['MXN'];
} else {
    // Precio de respaldo en caso de que la API falle
    $precio_actual = 17.20; 
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ExchangeAlerts - Monitor</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-body: #0b1120; --bg-nav: #111827; --bg-card: #1e293b;
            --accent: #3b82f6; --text-main: #f8fafc;
            --text-dim: #94a3b8; --border: rgba(255, 255, 255, 0.05);
        }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg-body); color: var(--text-main); }
        .nav-lateral {
            position: fixed; top: 0; left: -300px; width: 280px; height: 100vh;
            background: var(--bg-nav); border-right: 1px solid var(--border);
            transition: all 0.4s ease; z-index: 3000; box-shadow: 5px 0 15px rgba(0,0,0,0.5);
        }
        .nav-lateral.active { left: 0; }
        .menu-header-nav { padding: 25px; border-bottom: 1px solid var(--border); font-weight: bold; }
        .menu-links-nav a { display: block; padding: 15px 25px; color: var(--text-dim); text-decoration: none; transition: 0.3s; }
        .menu-links-nav a:hover { background: rgba(59, 130, 246, 0.1); color: var(--accent); }
        .overlay-nav { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 2500; }
        .overlay-nav.active { display: block; }
        .header-monitor { background: var(--bg-nav); padding: 20px 40px; display: flex; align-items: center; gap: 20px; border-bottom: 1px solid var(--border); }
        .content-monitor { padding: 40px; }
        .card-status { background: var(--bg-card); padding: 30px; border-radius: 12px; border: 1px solid var(--border); max-width: 600px; margin: 0 auto; }
        .price-display { font-size: 2.5rem; color: var(--accent); font-weight: bold; margin: 10px 0; }
    </style>
</head>
<body>

<nav class="nav-lateral" id="menu-lateral">
    <div class="menu-header-nav"><i class="fa fa-bars"></i> Opciones</div>
    <div class="menu-links-nav">
        <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="alertas.php"><i class="fas fa-bell"></i> Mis Alertas</a>
    </div>
</nav>
<div class="overlay-nav" id="overlay" onclick="toggleMenu()"></div>

<header class="header-monitor">
    <i class="fa fa-bars" style="font-size: 1.5rem; cursor: pointer; color: var(--accent);" onclick="toggleMenu()"></i>
    <h1 style="margin:0; font-size: 1.5rem;">🔄 Monitor de Divisas: ExchangeAlerts</h1>
</header>

<div class="content-monitor">
    <div class="card-status">
        <p>Bienvenida, <b><?php echo $nombreUsuario; ?></b></p>
        <p style="color: var(--text-dim);">Precio actual del Dólar (USD/MXN):</p>
        <div class="price-display">$<?php echo number_format($precio_actual, 4); ?> <small style="font-size: 1rem;">MXN</small></div>
        <hr style='opacity:0.1; margin: 20px 0;'>

        <?php
        // 3. PROCESAR ALERTAS DESDE LA BASE DE DATOS
        if (isset($conexion) && $conexion) {
            $sql = "SELECT * FROM alertas WHERE estado = 'activo'";
            $resultado = mysqli_query($conexion, $sql);

            if ($resultado && mysqli_num_rows($resultado) > 0) {
                while ($alerta = mysqli_fetch_assoc($resultado)) {
                    $id_alerta = $alerta['id'];
                    $moneda    = $alerta['par_divisas'];    
                    $meta      = $alerta['tasa_objetivo'];  
                    $condicion = $alerta['condicion'];      
                    $destinatario = "123vdidnfvf@gmail.com"; 

                    // Lógica para disparar la alerta
                    $disparar = false;
                    if ($condicion == "Por debajo" && $precio_actual <= $meta) $disparar = true;
                    if ($condicion == "Por encima" && $precio_actual >= $meta) $disparar = true;

                    if ($disparar) {
                        // --- CONFIGURACIÓN DE ENVÍO NATIVO mail() ---
                        $asunto = "=?UTF-8?B?".base64_encode("⚠️ ¡Meta de Divisa Alcanzada! ($moneda)")."?=";
                        $mensaje = "Hola $nombreUsuario,\n\n";
                        $mensaje .= "Tu alerta para $moneda se ha activado.\n";
                        $mensaje .= "El precio actual es de $$precio_actual, cumpliendo tu meta de $$meta ($condicion).";
                        
                        $cabeceras = "From: webmaster@tuproyecto.com\r\n";
                        $cabeceras .= "Reply-To: webmaster@tuproyecto.com\r\n";
                        $cabeceras .= "Content-Type: text/plain; charset=UTF-8\r\n";

                        // Intentar enviar el correo
                        if(@mail($destinatario, $asunto, $mensaje, $cabeceras)){
                            // Marcamos como enviado para no saturar
                            mysqli_query($conexion, "UPDATE alertas SET estado = 'enviado' WHERE id = $id_alerta");
                            echo "<p style='color:#10b981; font-weight:bold;'>✅ Alerta de $moneda enviada con éxito.</p>";
                        } else {
                            echo "<p style='color:#f59e0b;'>⚠️ Se cumplió la meta, pero el servidor no pudo procesar la función mail().</p>";
                        }
                    } else {
                        echo "<p style='color:var(--text-dim);'>⏳ Alerta #$id_alerta ($moneda): Esperando que sea $condicion $$meta...</p>";
                    }
                }
            } else {
                echo "<p style='color:var(--text-dim);'>No tienes alertas activas en este momento.</p>";
            }
        } else {
            echo "<p style='color:#f59e0b;'>⚠️ Error: No se pudo conectar a la base de datos.</p>";
        }
        ?>
    </div>
</div>

<script>
    function toggleMenu() {
        document.getElementById('menu-lateral').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }
</script>
</body>
</html>