let miGrafico = null;

async function actualizarGrafico() {
    const base = document.getElementById('base-id').value;
    const destino = document.getElementById('target-id').value;
    const label = document.getElementById('chart-pair');
    if(label) label.innerText = `${base} / ${destino}`;

    const fin = new Date().toISOString().split('T')[0];
    const inicio = new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];

    try {
        const res = await fetch(`https://api.frankfurter.app/${inicio}..${fin}?from=${base}&to=${destino}`);
        const data = await res.json();
        const labels = Object.keys(data.rates);
        const values = labels.map(f => data.rates[f][destino]);
        renderizar(labels, values);
    } catch (e) { console.error(e); }
}

function renderizar(labels, values) {
    const ctx = document.getElementById('historicoChart').getContext('2d');
    if (miGrafico) { miGrafico.destroy(); }
    miGrafico = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                data: values, borderColor: '#3b82f6', backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3, tension: 0.4, fill: true
            }]
        },
        options: { 
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { grid: { color: 'rgba(255,255,255,0.05)' } }, x: { grid: { display: false } } }
        }
    });
}