<?php

include 'db_conexion.php'; 
$nombreUsuario = "Petra Rivera Morales"; 


$coins = ["USD", "EUR", "MXN", "GBP", "JPY", "CAD", "CNY", "BRL", "AUD", "CHF"];
$nombresMonedas = [
    "USD" => ["name" => "Dólar Estadounidense", "bg" => "🇺🇸"],
    "EUR" => ["name" => "Euro", "bg" => "🇪🇺"],
    "MXN" => ["name" => "Peso Mexicano", "bg" => "🇲🇽"],
    "GBP" => ["name" => "Libra Esterlina", "bg" => "🇬🇧"],
    "JPY" => ["name" => "Yen Japonés", "bg" => "🇯🇵"],
    "CAD" => ["name" => "Dólar Canadiense", "bg" => "🇨🇦"],
    "CNY" => ["name" => "Yuan Chino", "bg" => "🇨🇳"],
    "BRL" => ["name" => "Real Brasileño", "bg" => "🇧🇷"],
    "AUD" => ["name" => "Dólar Australiano", "bg" => "🇦🇺"],
    "CHF" => ["name" => "Franco Suizo", "bg" => "🇨🇭"]
];

$base = isset($_GET['base']) ? $_GET['base'] : 'USD';


$url = "https://api.frankfurter.dev/v1/latest?from=" . $base; 
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
curl_setopt($ch, CURLOPT_TIMEOUT, 10); 

$response = curl_exec($ch);
$data = json_decode($response, true);
$rates = $data['rates'] ?? []; 


if (empty($rates)) {
    $rates = [
        "MXN" => 17.4013, "EUR" => 0.8543, "GBP" => 0.7423, 
        "JPY" => 158.1500, "CAD" => 1.3860, "CNY" => 6.8297, 
        "BRL" => 5.0818, "AUD" => 1.4171, "CHF" => 0.7879
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ExchangeAlerts - Monitor Premium</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Definimos ambos temas */
        :root {
            --bg-body: #0b1120; --bg-sidebar: #111827; --bg-card: #1e293b;
            --bg-input: #0f172a; --accent: #3b82f6; --text-main: #f8fafc;
            --text-dim: #94a3b8; --border: rgba(255, 255, 255, 0.05);
            --success: #10b981; --danger: #ef4444;
        }

        /* Cuando el cuerpo tenga la clase .light-mode, cambian los colores */
        body.light-mode {
            --bg-body: #f1f5f9; --bg-sidebar: #ffffff; --bg-card: #ffffff;
            --bg-input: #f8fafc; --text-main: #1e293b;
            --text-dim: #64748b; --border: rgba(0, 0, 0, 0.1);
        }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg-body); color: var(--text-main); display: flex; height: 100vh; overflow: hidden; }
        
        .sidebar { width: 320px; background: var(--bg-sidebar); border-right: 1px solid var(--border); display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-header { padding: 20px; font-weight: bold; border-bottom: 1px solid var(--border); }
        .base-header { background: rgba(59, 130, 246, 0.05); padding: 12px 15px; border-radius: 8px; margin: 15px; color: var(--accent); font-size: 0.85rem; border: 1px solid rgba(59, 130, 246, 0.1); }
        #sidebar-list { overflow-y: auto; flex-grow: 1; padding: 0 15px 15px 15px; }
        
        .sidebar-footer { padding: 20px; border-top: 1px solid var(--border); }
        .logout-btn { 
            display: flex; align-items: center; justify-content: center; gap: 10px;
            width: 100%; padding: 12px; background: rgba(239, 68, 68, 0.1); 
            color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 10px; cursor: pointer; text-decoration: none;
            font-weight: 600; transition: 0.3s; box-sizing: border-box;
        }
        .logout-btn:hover { background: var(--danger); color: white; }

        .currency-item { background: var(--bg-card); margin-bottom: 10px; padding: 14px 18px; border-radius: 12px; border: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; position: relative; overflow: hidden; }
        .flag-bg { position: absolute; font-size: 2.8rem; font-weight: 900; color: rgba(255,255,255,0.03); left: 8px; z-index: 1; pointer-events: none; }
        .currency-info { display: flex; flex-direction: column; gap: 2px; position: relative; z-index: 2; }
        .currency-code-row { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 1.05rem; }
        .currency-value { font-weight: 700; font-size: 1.1rem; position: relative; z-index: 2; }

        .main-view { flex-grow: 1; overflow-y: auto; padding: 40px; display: flex; justify-content: center; }
        .wrapper { width: 100%; max-width: 950px; }
        .calc-card { background: var(--bg-card); border-radius: 24px; padding: 35px; border: 1px solid var(--border); margin-bottom: 40px; }
        .input-box { background: var(--bg-input); border-radius: 14px; padding: 12px 20px; display: flex; align-items: center; border: 1px solid var(--border); margin-top: 8px; }
        .input-box input { background: transparent; border: none; color: white; font-size: 1.6rem; flex-grow: 1; outline: none; }
        .input-box select { background: var(--bg-card); border: 1px solid var(--border); color: white; font-weight: bold; padding: 6px 12px; border-radius: 8px; cursor: pointer;}
        
        /* Estilos para pestañas */
        .tab-btn { padding: 10px 20px; border: none; cursor: pointer; border-radius: 8px; font-weight: 600; color: var(--text-dim); background: transparent; transition: 0.3s; }
        .tab-btn.active { background: var(--accent); color: white; }

        .pair-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 20px; margin-top: 25px; }
        .pair-card { background: var(--bg-card); border-radius: 18px; padding: 22px; border: 1px solid var(--border); }
        .pair-value { font-size: 1.5rem; font-weight: 800; }

        /* NUEVOS ESTILOS PARA EL MENÚ LATERAL DESPLEGABLE */
        .nav-lateral {
            position: fixed; top: 0; left: -300px; width: 280px; height: 100vh;
            background: var(--bg-sidebar); border-right: 1px solid var(--border);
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
    </style>
</head>
<body>

<nav class="nav-lateral" id="menu-lateral">
    <div class="menu-header-nav">
        <i class="fa fa-bars"></i> Opciones
    </div>
    <div class="menu-links-nav">
        <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="alertas.php"><i class="fas fa-bell"></i> Mis Alertas</a>
        <a href="verificar_precios.php"><i class="fas fa-search-dollar"></i> Verificar Precios</a>
    </div>
</nav>
<div class="overlay-nav" id="overlay" onclick="toggleMenu()"></div>

<aside class="sidebar">
    <div class="sidebar-header"><i class="fa fa-chart-line" style="color:var(--accent);"></i> ExchangeAlerts</div>
    <div class="base-header" id="base-info">Moneda Base: <?php echo $base; ?></div>
    
    <div id="sidebar-list">
        <?php foreach ($coins as $c): 
            $info = $nombresMonedas[$c];
            $val = ($c === $base) ? 1.0000 : ($rates[$c] ?? 0);
        ?>
            <div class="currency-item">
                <div class="flag-bg"><?php echo $info['bg']; ?></div>
                <div class="currency-info">
                    <div class="currency-code-row"><?php echo $c; ?></div>
                    <div style="color:var(--text-dim); font-size:0.75rem;"><?php echo $info['name']; ?></div>
                </div>
                <div class="currency-value"><?php echo number_format($val, 4); ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fa fa-sign-out-alt"></i> Cerrar Sesión
        </a>
    </div>
</aside>

<div class="main-view">
    <div class="wrapper">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <i class="fa fa-bars" id="btn-menu-toggle" style="font-size: 1.5rem; cursor: pointer; color: var(--accent);" onclick="toggleMenu()"></i>
                
                <div>
                    <h1 style="margin:0;">ExchangeAlerts <span style="color:var(--success); font-size:0.7rem;">● LIVE</span></h1>
                    <p style="color:var(--text-dim); margin:0;"><?php echo $nombreUsuario; ?></p>
                    <button onclick="toggleTheme()" style="margin-top:10px; padding:5px 12px; border-radius:20px; border:1px solid var(--border); background:var(--bg-input); color:var(--text-main); cursor:pointer; font-size:0.7rem;">
                        <i class="fa fa-adjust"></i> Cambiar Modo
                    </button>
                </div>
            </div>
            <div style="background: var(--bg-sidebar); padding: 5px; border-radius: 12px; display: flex; gap: 5px;">
                <button class="tab-btn active" id="btn-c" onclick="show('c', event)">Conversor</button>
                <button class="tab-btn" id="btn-g" onclick="show('g', event)">Grafico</button>
            </div>
        </header>

        <div id="section-c">
            <div class="calc-card">
                <form method="GET">
                    <div class="input-box">
                        <input type="number" name="amt" id="base-val" value="1" oninput="updateCalc()">
                        <select name="base" id="base-id" onchange="this.form.submit()">
                            <?php foreach($coins as $c) echo "<option value='$c' ".($base==$c?'selected':'').">$c</option>"; ?>
                        </select>
                    </div>
                    <div style="text-align:center; margin: 15px 0; color:var(--accent);"><i class="fa fa-exchange-alt fa-rotate-90"></i></div>
                    <div class="input-box">
                        <input type="text" id="target-val" readonly style="color:var(--success);" value="<?php echo number_format($rates['MXN'] ?? 0, 4); ?>">
                        <select id="target-id" onchange="updateCalc()">
                            <?php foreach($coins as $c) echo "<option value='$c' ".($c=='MXN'?'selected':'').">$c</option>"; ?>
                        </select>
                    </div>
                </form>
            </div>

            <h3>Pares Principales</h3>
            <div class="pair-grid">
                <?php 
                $principales = ["USD/MXN", "USD/EUR", "EUR/MXN", "GBP/USD"];
                foreach ($principales as $p): 
                    list($f, $t) = explode('/', $p);
                    if ($f == $base) $v = $rates[$t] ?? 0;
                    elseif ($t == $base) $v = 1 / ($rates[$f] ?? 1);
                    else $v = (1 / ($rates[$f] ?? 1)) * ($rates[$t] ?? 0);
                ?>
                <div class="pair-card">
                    <div style="color:var(--text-dim); font-size:0.75rem;"><?php echo $p; ?></div>
                    <div class="pair-value"><?php echo number_format($v, 4); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="section-g" style="display:none;">
            <div class="calc-card" style="height:450px;">
                <h3 id="chart-title" style="margin-top:0;">Tendencia 7 Días</h3>
                <div style="position:relative; height:350px;">
                    <canvas id="historicoChart"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    // FUNCIÓN PARA EL MENÚ (AGREGADA)
    function toggleMenu() {
        document.getElementById('menu-lateral').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }

    const globalRates = <?php echo json_encode($rates); ?>;
    const baseActual = "<?php echo $base; ?>";

    function updateCalc() {
        const amt = document.getElementById('base-val').value;
        const target = document.getElementById('target-id').value;
        const out = document.getElementById('target-val');
        if (target === baseActual) {
            out.value = parseFloat(amt).toFixed(4);
        } else if (globalRates[target]) {
            out.value = (amt * globalRates[target]).toFixed(4);
        }
    }

    function show(tab, event) {
        document.getElementById('section-c').style.display = (tab === 'c' ? 'block' : 'none');
        document.getElementById('section-g').style.display = (tab === 'g' ? 'block' : 'none');
        
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        if(event) event.currentTarget.classList.add('active');

        if (tab === 'g') {
            setTimeout(renderChart, 100); 
        }
    }

    async function renderChart() {
        const canvas = document.getElementById('historicoChart');
        if (!canvas) return; 
        const ctx = canvas.getContext('2d');
        
        const b = document.getElementById('base-id').value;
        const t = document.getElementById('target-id').value;
        
        document.getElementById('chart-title').innerText = `Tendencia últimos 7 días (${b}/${t})`;

        const hoy = new Date().toISOString().split('T')[0];
        const hace7 = new Date(Date.now() - 7 * 86400000).toISOString().split('T')[0];

        try {
            const res = await fetch(`https://api.frankfurter.dev/v1/${hace7}..${hoy}?from=${b}&to=${t}`);
            const data = await res.json();
            
            const labels = Object.keys(data.rates);
            const values = labels.map(d => data.rates[d][t]);

            if (window.myChart) window.myChart.destroy();

            window.myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: `Precio ${b}/${t}`,
                        data: values,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                        x: { ticks: { color: '#94a3b8' }, grid: { display: false } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        } catch (e) { console.error(e); }
    }

    function toggleTheme() {
        document.body.classList.toggle('light-mode');
        const isLight = document.body.classList.contains('light-mode');
        localStorage.setItem('theme', isLight ? 'light' : 'dark');
        if (window.myChart) renderChart();
    }

    window.onload = () => {
        if (localStorage.getItem('theme') === 'light') {
            document.body.classList.add('light-mode');
        }
    };
</script>
</body>
</html>