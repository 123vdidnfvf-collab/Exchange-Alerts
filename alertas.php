<?php
@include 'db_conexion.php'; 
session_start();

// Usamos el ID o nombre del usuario de la sesión
// Cambiamos esto para que use el ID 1 directamente, que es el que vimos en tu phpMyAdmin
$nombreUsuario = 1;

// --- 1. LÓGICA PARA GUARDAR ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tasa_objetivo'])) {
    $par = $_POST['par_divisas'];
    $cond = $_POST['condicion'];
    $tasa = $_POST['tasa_objetivo'];

    // Usamos los nombres exactos que vimos en tu phpMyAdmin
    $sql_insert = "INSERT INTO alertas (id_usuario, par_divisas, condicion, tasa_objetivo, estado) 
                   VALUES ('$nombreUsuario', '$par', '$cond', '$tasa', 'activo')";
    
    if(!mysqli_query($conexion, $sql_insert)) {
        die("Error al guardar: " . mysqli_error($conexion));
    }
    header("Location: alertas.php");
    exit();
}

// --- LÓGICA PARA ELIMINAR ---
if (isset($_GET['eliminar_id'])) {
    $id_a_borrar = intval($_GET['eliminar_id']);
    $sql_delete = "DELETE FROM alertas WHERE id = $id_a_borrar AND id_usuario = '$nombreUsuario'";
    mysqli_query($conexion, $sql_delete);
    header("Location: alertas.php");
    exit();
}

// --- 2. LÓGICA PARA CONSULTAR ---
$query_alertas = "SELECT * FROM alertas WHERE id_usuario = '$nombreUsuario' ORDER BY id DESC";
$resultado = mysqli_query($conexion, $query_alertas);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ExchangeAlerts - Gestión de Alertas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-body: #0b1120; --bg-nav: #111827; --bg-card: #1e293b;
            --bg-input: #111827; --accent: #3b82f6; --text-main: #f8fafc;
            --text-dim: #94a3b8; --border: rgba(255, 255, 255, 0.05);
            --danger: #ef4444;
        }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg-body); color: var(--text-main); height: 100vh; display: flex; flex-direction: column; overflow: hidden; }
        
        /* NAVBAR */
        .navbar { background: var(--bg-nav); padding: 15px 40px; display: flex; align-items: center; border-bottom: 1px solid var(--border); }
        .nav-logo { font-size: 1.2rem; font-weight: 800; color: var(--text-main); text-decoration: none; margin-right: 40px; }
        
        /* MENÚ LATERAL */
        .nav-lateral {
            position: fixed; top: 0; left: -300px; width: 280px; height: 100vh;
            background: var(--bg-nav); border-right: 1px solid var(--border);
            transition: all 0.4s ease; z-index: 3000; box-shadow: 5px 0 15px rgba(0,0,0,0.5);
        }
        .nav-lateral.active { left: 0; }
        .menu-header-nav { padding: 25px; border-bottom: 1px solid var(--border); color: var(--text-main); font-weight: bold; font-size: 1.2rem; }
        .menu-links-nav a { display: block; padding: 15px 25px; color: var(--text-dim); text-decoration: none; transition: 0.3s; }
        .menu-links-nav a:hover { background: rgba(59, 130, 246, 0.1); color: var(--accent); padding-left: 35px; }
        .overlay-nav { 
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: rgba(0,0,0,0.6); z-index: 2500; 
        }
        .overlay-nav.active { display: block; }

        /* CONTENIDO */
        .alerts-main { flex-grow: 1; padding: 40px; overflow-y: auto; display: flex; justify-content: center; }
        .wrapper { width: 100%; max-width: 1200px; display: grid; grid-template-columns: 1fr 1.5fr; gap: 30px; }
        .form-card, .notif-card { background: var(--bg-card); border-radius: 18px; padding: 30px; border: 1px solid var(--border); }
        .card-title { font-size: 1.2rem; font-weight: 700; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        .custom-field { background: var(--bg-input); border-radius: 10px; padding: 12px; border: 1px solid var(--border); width: 100%; color: white; margin-bottom: 20px; box-sizing: border-box; outline: none; }
        .submit-btn { width: 100%; padding: 15px; background: var(--accent); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .submit-btn:hover { opacity: 0.9; }
        .alert-item { background: var(--bg-input); padding: 15px; border-radius: 10px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; border-left: 4px solid var(--accent); }
        .btn-delete { color: var(--text-dim); text-decoration: none; font-size: 1.1rem; }
        .btn-delete:hover { color: var(--danger); }
    </style>
</head>
<body>

<nav class="nav-lateral" id="menu-lateral">
    <div class="menu-header-nav"><i class="fa fa-bars"></i> Menú</div>
    <div class="menu-links-nav">
        <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="verificar_precios.php"><i class="fas fa-search-dollar"></i> Monitoreo</a>
        <a href="alertas.php" style="color:var(--accent);"><i class="fas fa-bell"></i> Mis Alertas</a>
    </div>
</nav>
<div class="overlay-nav" id="overlay" onclick="toggleMenu()"></div>

<nav class="navbar">
    <i class="fa fa-bars" onclick="toggleMenu()" style="font-size: 1.2rem; cursor: pointer; color: var(--accent); margin-right: 20px;"></i>
    <a href="dashboard.php" class="nav-logo">ExchangeAlerts</a>
    <div style="display:flex; gap:25px;">
        <a href="dashboard.php" style="color:var(--text-dim); text-decoration:none;">Dashboard</a>
        <a href="alertas.php" style="color:var(--accent); text-decoration:none; font-weight:bold;">Alertas</a>
    </div>
</nav>

<div class="alerts-main">
    <div class="wrapper">
        <div class="form-card">
            <div class="card-title"><i class="fas fa-plus-circle"></i> Nueva Alerta</div>
            <form method="POST">
                <label style="color:var(--text-dim); font-size:0.8rem;">Divisa</label>
                <select name="par_divisas" class="custom-field">
                    <option value="USD/MXN">USD/MXN</option>
                    <option value="EUR/MXN">EUR/MXN</option>
                    <option value="GBP/MXN">GBP/MXN</option>
                    <option value="JPY/MXN">JPY/MXN</option>
                    <option value="CAD/MXN">CAD/MXN</option>
                    <option value="CNY/MXN">CNY/MXN</option>
                    <option value="AUD/MXN">AUD/MXN</option>
                    <option value="CHF/MXN">CHF/MXN</option>
                    <option value="USD/EUR">USD/EUR</option>
                </select>
                
                <label style="color:var(--text-dim); font-size:0.8rem;">Condición</label>
                <select name="condicion" class="custom-field">
                    <option value="Por encima">Por encima de</option>
                    <option value="Por debajo">Por debajo de</option>
                </select>

                <label style="color:var(--text-dim); font-size:0.8rem;">Tasa Objetivo</label>
                <input type="number" name="tasa_objetivo" step="0.0001" class="custom-field" placeholder="Ej: 17.50" required>
                
                <button type="submit" class="submit-btn">Crear Alerta</button>
            </form>
        </div>

        <div class="notif-card">
            <div class="card-title"><i class="fas fa-list"></i> Mis Alertas Activas</div>
            <?php if (mysqli_num_rows($resultado) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                    <div class="alert-item">
                        <div>
                            <strong><?php echo htmlspecialchars($row['par_divisas']); ?></strong><br>
                            <small style="color: var(--text-dim)">
                                <?php echo htmlspecialchars($row['condicion']); ?> a <b><?php echo $row['tasa_objetivo']; ?></b>
                            </small>
                        </div>
                        <a href="alertas.php?eliminar_id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('¿Borrar alerta?');">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color:var(--text-dim); text-align:center; padding: 20px;">No tienes alertas creadas.</p>
            <?php endif; ?>
        </div>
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