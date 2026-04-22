<?php
// LÓGICA DE SERVIDOR (PHP)
$nombreUsuario = "Petra Rivera";
$matricula = "TIID-2026";
$fechaServidor = date("d/m/Y");
$proyectoNombre = "ForexWatch Live";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $proyectoNombre; ?> - <?php echo $nombreUsuario; ?></title>
    <style>
        :root {
            --bg-body: #0b1120;
            --bg-card: #1e293b;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent-blue: #3b82f6;
            --accent-green-aqua: #10b981;
            --accent-red: #ef4444;
            --border-card: rgba(255, 255, 255, 0.1);
        }

        .light-mode {
            --bg-body: #f1f5f9;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-card: rgba(0, 0, 0, 0.1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; transition: all 0.3s ease; }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh; padding: 20px;
        }

        #login-screen {
            background: var(--bg-card); padding: 50px; border-radius: 20px;
            border: 1px solid var(--border-card); text-align: center;
            width: 100%; max-width: 400px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        #dashboard-screen { display: none; width: 100%; max-width: 1100px; align-self: flex-start; }

        .navbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .nav-tools { display: flex; gap: 10px; align-items: center; }
        
        .btn-tool {
            background: var(--bg-card); color: var(--text-main); border: 1px solid var(--border-card);
            padding: 8px 15px; border-radius: 8px; cursor: pointer; display: flex; align-items: center; gap: 8px;
        }

        .grid-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card {
            background: var(--bg-card); padding: 25px; border-radius: 15px; border: 1px solid var(--border-card);
            cursor: pointer; position: relative;
        }
        .stat-card.active { border-color: var(--accent-blue); background: rgba(59, 130, 246, 0.05); }
        .rate-val { font-size: 2rem; margin: 10px 0; font-weight: 600; }

        .main-panel { background: var(--bg-card); border-radius: 15px; border: 1px solid var(--border-card); overflow: hidden; }
        .tabs { display: flex; background: rgba(0,0,0,0.1); border-bottom: 1px solid var(--border-card); }
        .tab-btn {
            background: transparent; border: none; color: var(--text-muted); padding: 15px 25px;
            cursor: pointer; font-weight: bold; border-bottom: 2px solid transparent;
        }
        .tab-btn.active { color: var(--accent-blue); border-bottom-color: var(--accent-blue); }

        .chart-box { position: relative; height: 280px; width: 100%; margin-top: 20px; }
        #main-svg { width: 100%; height: 100%; }

        .alert-input {
            width:100%; padding: 10px; background: var(--bg-body); border: 1px solid var(--border-card);
            color: white; border-radius: 8px; margin-bottom: 15px;
        }
        .btn-action {
            width: 100%; padding: 12px; background: var(--accent-blue); color: white;
            border: none; border-radius: 10px; font-weight: bold; cursor: pointer;
        }

        .tooltip {
            position: absolute; background: rgba(15, 23, 42, 0.9); border: 1px solid var(--accent-green-aqua);
            padding: 10px; border-radius: 8px; color: white; display: none; z-index: 10;
        }
        .v-line { position: absolute; top: 0; bottom: 0; width: 1px; background: rgba(255,255,255,0.2); display: none; }
        
        /* Animación de pulso para el modo Live */
        .live-dot { height: 8px; width: 8px; background-color: var(--accent-green-aqua); border-radius: 50%; display: inline-block; margin-right: 5px; animation: pulse 2s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }
    </style>
</head>
<body>

<div id="login-screen" style="display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #0b1120;">
    
    <div style="background: #1e293b; padding: 40px; border-radius: 20px; width: 100%; max-width: 400px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
        
        <div style="margin-bottom: 20px;">
            <img src="logo.png.jpeg" alt="Logo" style="width: 100px; height: auto; mix-blend-mode: screen;">
        </div>

        <h2 style="color: white; margin: 0 0 5px 0; font-size: 1.8rem;"><?php echo $proyectoNombre; ?></h2>
        <p style="color: #94a3b8; margin: 0 0 5px 0;">Bienvenida, <?php echo $nombreUsuario; ?></p>
        <p style="color: #3b82f6; font-size: 0.8rem; margin: 0 0 30px 0;"><?php echo $matricula; ?></p>

        <button class="btn-action" onclick="accessApp()" style="width: 100%; padding: 14px; background: #3b82f6; color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: bold; font-size: 1rem;">
            Ingresar al Sistema
        </button>

    </div>
</div>

<div id="dashboard-screen">
    <div class="navbar">
        <div style="display: flex; align-items: center; gap: 12px;">
            <span style="font-size: 1.8rem; color: var(--accent-green-aqua);">⚡</span>
            <div>
                <h2><?php echo $proyectoNombre; ?></h2>
                <p style="color: var(--text-muted); font-size: 0.75rem;">
                    <span class="live-dot"></span> <span id="real-time-clock">Iniciando...</span>
                </p>
            </div>
        </div>
        <div class="nav-tools">
            <button class="btn-tool" onclick="document.body.classList.toggle('light-mode')">☀️</button>
            <div class="btn-tool">👤 <?php echo $nombreUsuario; ?></div>
            <button class="btn-tool" id="update-btn" onclick="manualUpdate()">🔄 Actualizar Live</button>
            <button class="btn-tool" style="background:var(--accent-red); color:white; border:none;" onclick="location.reload()">🚪 Salir</button>
        </div>
    </div>

    <div class="grid-cards">
        <div class="stat-card" id="card-USD-MXN" onclick="loadRealHistory('USD', 'MXN')">
            <p style="color:var(--text-muted); font-size:0.85rem;">USD / MXN</p>
            <h3 class="rate-val" id="val-USD-MXN">0.00</h3>
            <p id="time-USD-MXN" style="font-size:0.7rem;">Sincronizando...</p>
        </div>
        <div class="stat-card" id="card-EUR-MXN" onclick="loadRealHistory('EUR', 'MXN')">
            <p style="color:var(--text-muted); font-size:0.85rem;">EUR / MXN</p>
            <h3 class="rate-val" id="val-EUR-MXN">0.00</h3>
            <p id="time-EUR-MXN" style="font-size:0.7rem;">Sincronizando...</p>
        </div>
        <div class="stat-card" id="card-USD-EUR" onclick="loadRealHistory('USD', 'EUR')">
            <p style="color:var(--text-muted); font-size:0.85rem;">USD / EUR</p>
            <h3 class="rate-val" id="val-USD-EUR">0.00</h3>
            <p id="time-USD-EUR" style="font-size:0.7rem;">Sincronizando...</p>
        </div>
        <div class="stat-card" id="card-USD-CNY" onclick="loadRealHistory('USD', 'CNY')">
            <p style="color:var(--text-muted); font-size:0.85rem;">USD / CNY</p>
            <h3 class="rate-val" id="val-USD-CNY">0.00</h3>
            <p id="time-USD-CNY" style="font-size:0.7rem;">Sincronizando...</p>
        </div>
    </div>

    <div class="main-panel">
        <div class="tabs">
            <button class="tab-btn active" id="tab-hist" onclick="switchTab('historial')">📊 Historial (7 días)</button>
            <button class="tab-btn" id="tab-alrt" onclick="switchTab('alertas')">🔔 Alertas</button>
        </div>

        <div id="panel-historial" style="padding: 40px;">
            <h4 id="chart-title">Analizando tendencia...</h4>
            <div class="chart-box" id="chart-container">
                <div class="v-line" id="v-line"></div>
                <div class="tooltip" id="tooltip"></div>
                <svg id="main-svg" viewBox="0 0 800 200" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="areaGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#10b981; stop-opacity:0.4" />
                            <stop offset="100%" style="stop-color:#10b981; stop-opacity:0" />
                        </linearGradient>
                    </defs>
                    <path id="p-area" d="" fill="url(#areaGrad)" />
                    <path id="p-line" d="" fill="none" stroke="#10b981" stroke-width="4" />
                </svg>
            </div>
        </div>

        <div id="panel-alertas" style="padding: 40px; display: none;">
            <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 40px;">
                <div>
                    <h4 style="margin-bottom: 20px;">Crear Alerta</h4>
                    <select id="alert-pair" class="alert-input">
                        <option value="USD/MXN">USD / MXN</option>
                        <option value="EUR/MXN">EUR / MXN</option>
                        <option value="USD/EUR">USD / EUR</option>
                        <option value="USD/CNY">USD / CNY</option>
                    </select>
                    <select id="alert-cond" class="alert-input">
                        <option value="above">Por encima de</option>
                        <option value="below">Por debajo de</option>
                    </select>
                    <input type="number" id="alert-target" class="alert-input" placeholder="Ej: 18.50" step="0.0001">
                    <button class="btn-action" onclick="saveNewAlert()">+ Crear Alerta</button>
                </div>
                <div>
                    <h4 style="margin-bottom: 20px;">Alertas Activas</h4>
                    <div id="active-alerts-list">
                        <p style="color: var(--text-muted); text-align: center; margin-top: 20px;">No hay alertas configuradas.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const container = document.getElementById('chart-container');
    const tooltip = document.getElementById('tooltip');
    const vLine = document.getElementById('v-line');
    
    let historicalRates = [];
    let activeAlerts = [];
    let currentPrices = {};
    let curFrom = 'USD', curTo = 'MXN';

    // 1. RELOJ EN TIEMPO REAL
    function startClock() {
        setInterval(() => {
            const now = new Date();
            const timeStr = now.toLocaleDateString() + " " + now.toLocaleTimeString();
            document.getElementById('real-time-clock').innerText = timeStr;
        }, 1000);
    }

    function accessApp() {
        document.getElementById('login-screen').style.display = 'none';
        document.getElementById('dashboard-screen').style.display = 'block';
        startClock();
        manualUpdate();
        
        // 2. CICLO AUTOMÁTICO DE PRECIOS (Cada 15 segundos)
        setInterval(manualUpdate, 15000);
    }

    function switchTab(tab) {
        const hPanel = document.getElementById('panel-historial');
        const aPanel = document.getElementById('panel-alertas');
        const hBtn = document.getElementById('tab-hist');
        const aBtn = document.getElementById('tab-alrt');

        if(tab === 'historial') {
            hPanel.style.display = 'block'; aPanel.style.display = 'none';
            hBtn.classList.add('active'); aBtn.classList.remove('active');
        } else {
            hPanel.style.display = 'none'; aPanel.style.display = 'block';
            hBtn.classList.remove('active'); aBtn.classList.add('active');
        }
    }

    async function manualUpdate() {
        const btn = document.getElementById('update-btn');
        btn.innerText = "🔄 Sincronizando...";
        await updateCurrentRates();
        await loadRealHistory(curFrom, curTo);
        btn.innerText = "🔄 Actualizar Live";
    }

    async function updateCurrentRates() {
        try {
            const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const [resU, resE] = await Promise.all([
                fetch('https://api.frankfurter.app/latest?from=USD&to=MXN,EUR,CNY'),
                fetch('https://api.frankfurter.app/latest?from=EUR&to=MXN')
            ]);
            
            const dataU = await resU.json();
            const dataE = await resE.json();

            currentPrices = {
                "USD/MXN": dataU.rates.MXN, "EUR/MXN": dataE.rates.MXN,
                "USD/EUR": dataU.rates.EUR, "USD/CNY": dataU.rates.CNY
            };

            for (const pair in currentPrices) {
                const id = pair.replace('/', '-');
                document.getElementById(`val-${id}`).innerText = currentPrices[pair].toFixed(4);
                document.getElementById(`time-${id}`).innerText = `Live: ${time}`;
            }
            checkAlerts();
        } catch (e) { console.error("Error API", e); }
    }

    async function loadRealHistory(from, to) {
        curFrom = from; curTo = to;
        const end = new Date().toISOString().split('T')[0];
        const start = new Date(Date.now() - 7*24*60*60*1000).toISOString().split('T')[0];
        
        try {
            const res = await fetch(`https://api.frankfurter.app/${start}..${end}?from=${from}&to=${to}`);
            const data = await res.json();
            historicalRates = Object.keys(data.rates).map(d => ({ date: d, rate: data.rates[d][to] }));
            
            drawChart(historicalRates.map(r => r.rate));
            document.getElementById('chart-title').innerText = `${from}/${to} • Tendencia Actualizada`;
            
            document.querySelectorAll('.stat-card').forEach(c => c.classList.remove('active'));
            document.getElementById(`card-${from}-${to}`).classList.add('active');
        } catch(e) { console.error(e); }
    }

    function drawChart(rates) {
        const line = document.getElementById('p-line');
        const area = document.getElementById('p-area');
        const max = Math.max(...rates), min = Math.min(...rates), range = max - min || 1;
        
        const pts = rates.map((r, i) => ({
            x: (i / (rates.length - 1)) * 800,
            y: 170 - ((r - min) / range) * 140
        }));

        let d = `M${pts[0].x},${pts[0].y}`;
        for(let i=0; i<pts.length-1; i++) {
            const cpX = (pts[i].x + pts[i+1].x) / 2;
            d += ` Q${cpX},${pts[i].y} ${pts[i+1].x},${pts[i+1].y}`;
        }
        line.setAttribute('d', d);
        area.setAttribute('d', d + " V200 H0 Z");
    }

    function saveNewAlert() {
        const pair = document.getElementById('alert-pair').value;
        const cond = document.getElementById('alert-cond').value;
        const target = parseFloat(document.getElementById('alert-target').value);
        if(!target) return alert("Ingresa un valor");

        activeAlerts.push({ id: Date.now(), pair, cond, target, triggered: false });
        renderAlerts(); checkAlerts();
    }

    function checkAlerts() {
        activeAlerts.forEach(a => {
            const price = currentPrices[a.pair];
            if(a.cond === 'above' && price >= a.target) a.triggered = true;
            if(a.cond === 'below' && price <= a.target) a.triggered = true;
        });
        renderAlerts();
    }

    function renderAlerts() {
        const list = document.getElementById('active-alerts-list');
        if(activeAlerts.length === 0) {
            list.innerHTML = `<p style="color:var(--text-muted); text-align:center;">No hay alertas.</p>`;
            return;
        }
        list.innerHTML = activeAlerts.map(a => `
            <div style="background:rgba(255,255,255,0.05); padding:15px; border-radius:10px; margin-bottom:10px; border-left:4px solid ${a.triggered ? 'var(--accent-red)' : 'var(--accent-blue)'}">
                <div style="display:flex; justify-content:space-between">
                    <strong>${a.pair}</strong>
                    <button onclick="deleteAlert(${a.id})" style="background:none; border:none; color:var(--text-muted); cursor:pointer;">❌</button>
                </div>
                <p style="font-size:0.8rem">Meta: ${a.cond=='above'?'>':'<'} ${a.target}</p>
                ${a.triggered ? '<b style="color:var(--accent-red); font-size:0.7rem">⚠️ ¡ALERTA DISPARADA!</b>' : ''}
            </div>
        `).join('');
    }

    function deleteAlert(id) { activeAlerts = activeAlerts.filter(a => a.id !== id); renderAlerts(); }

    container.addEventListener('mousemove', (e) => {
        if(!historicalRates.length) return;
        const rect = container.getBoundingClientRect();
        const xPercent = (e.clientX - rect.left) / rect.width;
        const idx = Math.round(xPercent * (historicalRates.length - 1));
        
        if(idx >= 0 && idx < historicalRates.length) {
            const p = historicalRates[idx];
            tooltip.style.display = 'block'; vLine.style.display = 'block';
            tooltip.style.left = (xPercent * rect.width + 10) + 'px';
            vLine.style.left = (xPercent * rect.width) + 'px';
            tooltip.innerHTML = `<strong>${p.date}</strong><br>Tasa: ${p.rate.toFixed(4)}`;
        }
    });

    container.addEventListener('mouseleave', () => { tooltip.style.display = 'none'; vLine.style.display = 'none'; });
</script>
</body>
</html>