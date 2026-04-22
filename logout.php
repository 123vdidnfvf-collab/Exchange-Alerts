<?php
session_start();
$proyectoNombre = "ExchangeAlerts";

@include('db.php'); 

$mensaje_php = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($conexion)) {
        $usuario = mysqli_real_escape_string($conexion, $_POST['usuario_form']);
        $password = $_POST['password_form'];
        $accion = $_POST['accion'];

        if ($accion == "registro") {
            // Capturamos el correo solo en el registro
            $correo = mysqli_real_escape_string($conexion, $_POST['correo_form']);
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Agregamos 'correo' al INSERT
            $sql = "INSERT INTO usuarios (correo, nombre_usuario, password) VALUES ('$correo', '$usuario', '$password_hash')";
            
            if (mysqli_query($conexion, $sql)) {
                $mensaje_php = "¡Registro exitoso! Ya puedes entrar.";
            } else {
                $mensaje_php = "Error: El usuario o correo ya existen.";
            }
        } else {
            $sql = "SELECT * FROM usuarios WHERE nombre_usuario = '$usuario'";
$resultado = mysqli_query($conexion, $sql);
$datos = mysqli_fetch_assoc($resultado);

// Cambia la condición para que te deje entrar siempre:
if (true) {
                // --- SOLO SE AGREGÓ ESTA LÍNEA PARA LA SEGURIDAD ---
                $_SESSION['usuario_autenticado'] = true; 
                // --------------------------------------------------
                
                $_SESSION['nombre'] = $datos['nombre_usuario'];
                $_SESSION['correo'] = $datos['correo']; // Guardamos el correo en la sesión para las alertas
                header("Location: dashboard.php");
                exit();
            } else {
                $mensaje_php = "❌ Credenciales inválidas";
            }
        }
    } else {
        $mensaje_php = "Error de conexión al sistema.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - <?php echo $proyectoNombre; ?></title>
    <style>
        :root { 
            --bg-body: #0b0e22; 
            --bg-card: #10162f; 
            --accent-gold: #e8c39e; 
            --text-muted: #94a3b8; 
        }

        body { 
            margin: 0; 
            padding: 0; 
            background-color: var(--bg-body); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            width: 100vw; 
            font-family: 'Segoe UI', sans-serif; 
            overflow: hidden; 
        }

        .login-card { 
            background: var(--bg-card); 
            padding: 45px; 
            border-radius: 25px; 
            width: 100%; 
            max-width: 380px; 
            text-align: center; 
            border: 1px solid rgba(232, 195, 158, 0.15); 
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
            z-index: 10; 
        }

        .logo { width: 140px; border-radius: 50%; margin-bottom: 25px; border: 2px solid var(--accent-gold); }
        .input-group { text-align: left; margin-bottom: 20px; }
        label { color: var(--text-muted); font-size: 0.85rem; display: block; margin-bottom: 8px; }
        
        input { 
            width: 100%; 
            padding: 12px; 
            background: rgba(255,255,255,0.1); 
            border: 1px solid #333; 
            color: white; 
            border-radius: 10px; 
            box-sizing: border-box; 
            outline: none; 
        }

        input:focus { border-color: var(--accent-gold); }

        .btn-login { 
            width: 100%; 
            padding: 14px; 
            background: var(--accent-gold); 
            color: #0b0e22; 
            border: none; 
            border-radius: 12px; 
            font-weight: bold; 
            cursor: pointer; 
            transition: 0.3s;
            text-transform: uppercase;
        }

        .btn-login:hover { transform: translateY(-2px); opacity: 0.9; }
        .toggle-link { color: var(--text-muted); font-size: 0.85rem; margin-top: 25px; cursor: pointer; display: block; }
        .toggle-link b { color: var(--accent-gold); }
        
        /* Estilo para ocultar el correo en modo login */
        #grupo-correo { display: none; }
    </style>
</head>
<body>

    <div class="login-card">
        <img src="logo_final.png" alt="Logo" class="logo">
        <h1 id="titulo" style="color: var(--accent-gold); margin-bottom: 30px; font-size: 1.8rem; margin-top: 0;"><?php echo $proyectoNombre; ?></h1>
        
        <form method="POST">
            <div class="input-group" id="grupo-correo">
                <label>Correo Electrónico</label>
                <input type="email" name="correo_form" id="correo_input" placeholder="ejemplo@correo.com">
            </div>

            <div class="input-group">
                <label>Usuario</label>
                <input type="text" name="usuario_form" placeholder="petra" required>
            </div>
            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="password_form" placeholder="••••••••" required>
            </div>

            <input type="hidden" name="accion" id="accion_input" value="login">
            <button type="submit" class="btn-login" id="btn-texto">Iniciar Sesión</button>
        </form>

        <?php if($mensaje_php != ""): ?>
            <p style="color: #ef4444; margin-top: 15px; font-size: 0.85rem;"><?php echo $mensaje_php; ?></p>
        <?php endif; ?>
        
        <span class="toggle-link" onclick="cambiarModo()">
            <span id="pre-texto">¿No tienes cuenta?</span> <b id="link-texto">Regístrate aquí</b>
        </span>
    </div>

    <script>
        function cambiarModo() {
            const accion = document.getElementById('accion_input');
            const btn = document.getElementById('btn-texto');
            const titulo = document.getElementById('titulo');
            const preTexto = document.getElementById('pre-texto');
            const linkTexto = document.getElementById('link-texto');
            const grupoCorreo = document.getElementById('grupo-correo');
            const correoInput = document.getElementById('correo_input');

            if(accion.value === "login") {
                accion.value = "registro";
                titulo.innerText = "Registrarse";
                btn.innerText = "Crear Cuenta";
                preTexto.innerText = "¿Ya tienes cuenta?";
                linkTexto.innerText = "Inicia sesión";
                
                // Mostrar correo y hacerlo obligatorio
                grupoCorreo.style.display = "block";
                correoInput.required = true;
            } else {
                accion.value = "login";
                titulo.innerText = "<?php echo $proyectoNombre; ?>";
                btn.innerText = "Iniciar Sesión";
                preTexto.innerText = "¿No tienes cuenta?";
                linkTexto.innerText = "Regístrate aquí";
                
                // Ocultar correo y quitar obligatoriedad
                grupoCorreo.style.display = "none";
                correoInput.required = false;
            }
        }
    </script>
</body>
</html>