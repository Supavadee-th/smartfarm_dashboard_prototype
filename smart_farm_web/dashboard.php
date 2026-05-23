<?php $id = $_GET['id'] ?? 1; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div id="toast-container"></div>

    <div class="sidebar">
        <h2><i class="fas fa-leaf"></i> Smart Farm</h2>
        <a href="index.php" class="menu-link">Devices</a>
        <a href="#" class="menu-link active">Dashboard</a>
        <a href="automation.php?id=<?php echo $id; ?>" class="menu-link">Automations</a>
    </div>

    <div class="content">
        <div class="header">
            <div>
                <h1 id="device-name-display">Loading...</h1>
                <div style="font-size:0.9em; color:#888;">
                    <span class="status-dot"></span> <span id="conn-status">Checking...</span>
                </div>
            </div>
            
            <div style="display:flex; gap:10px;">
                <button onclick="simulateData()" class="btn-secondary">
                    <i class="fas fa-random"></i> Sim Data
                </button>
                <a href="export.php?id=<?php echo $id; ?>" target="_blank" class="btn-primary">
                    <i class="fas fa-file-download"></i> Export CSV
                </a>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="card">
                <h3><i class="fas fa-robot" style="color:#FFF;"></i> System Mode</h3>
                <button id="mode-btn" class="switch" onclick="toggleMode()">Loading...</button>
            </div>
            <div class="card">
                <h3><i class="fas fa-water" style="color:#23C48E;"></i> Pump</h3>
                <button id="pump-btn" class="switch" onclick="togglePump()">Loading...</button>
            </div>
            <div class="card">
                <h3><i class="fas fa-thermometer-half" style="color:#FFC107"></i> Temp</h3>
                <div class="value-display" style="color:#FFC107;"><span id="temp-val">--</span><span class="unit">°C</span></div>
            </div>
            <div class="card">
                <h3><i class="fas fa-tint" style="color:#00BCD4"></i> Humidity</h3>
                <div class="value-display" style="color:#00BCD4;"><span id="hum-val">--</span><span class="unit">%</span></div>
            </div>
        </div>

        <div class="card" style="margin-top: 20px;">
            <h3><i class="fas fa-chart-line"></i> Live Sensor History</h3>
            <div style="height:250px;"><canvas id="myChart"></canvas></div>
        </div>
    </div>

    <script>
        const deviceId = <?php echo $id; ?>;
        let myChart;

        function showToast(msg) {
            const box = document.createElement('div');
            box.className = 'toast show';
            box.innerHTML = `<i class="fas fa-check-circle"></i> ${msg}`;
            document.getElementById('toast-container').appendChild(box);
            setTimeout(() => box.remove(), 3000);
        }

        async function updateDashboard() {
            try {
                const res = await fetch(`api.php?action=get_latest&id=${deviceId}`);
                const data = await res.json();
                
                document.getElementById('device-name-display').innerText = data.device_name || "Unknown Device";
                
                const statusSpan = document.getElementById('conn-status');
                statusSpan.innerText = (data.conn_status || "offline").toUpperCase();
                
                const dot = document.querySelector('.status-dot');
                if(data.conn_status === 'online') {
                    dot.classList.remove('offline');
                    dot.style.backgroundColor = '#23C48E';
                } else {
                    dot.classList.add('offline');
                    dot.style.backgroundColor = '#ff4d4d';
                }

                document.getElementById('temp-val').innerText = parseFloat(data.temperature || 0).toFixed(1);
                document.getElementById('hum-val').innerText = parseFloat(data.humidity || 0).toFixed(1);

                const pBtn = document.getElementById('pump-btn');
                if(data.pump_status == 1) {
                    pBtn.innerHTML = '<i class="fas fa-power-off"></i> STOP PUMP';
                    pBtn.classList.add('on');
                } else {
                    pBtn.innerHTML = '<i class="fas fa-bolt"></i> START PUMP';
                    pBtn.classList.remove('on');
                }

                const mBtn = document.getElementById('mode-btn');
                if(data.mode == 'auto') {
                    mBtn.innerHTML = 'AUTO MODE';
                    mBtn.classList.add('active-mode');
                } else {
                    mBtn.innerHTML = 'MANUAL MODE';
                    mBtn.classList.remove('active-mode');
                }
            } catch(e) {
                console.log("Error fetching data:", e);
            }
        }

        async function loadChart() {
            const res = await fetch(`api.php?action=get_history&id=${deviceId}`);
            const data = await res.json();
            
            // ดึงข้อมูลเวลา
            const labels = data.map(d => d.recorded_at.split(' ')[1]);
            // ดึงข้อมูลอุณหภูมิ
            const temps = data.map(d => d.temperature);
            // ดึงข้อมูลความชื้น (เพิ่มใหม่)
            const hums = data.map(d => d.humidity);

            if(myChart) myChart.destroy();
            myChart = new Chart(document.getElementById('myChart'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Temp (°C)', 
                            data: temps,
                            borderColor: '#FFC107', // สีเหลือง
                            backgroundColor: 'rgba(255, 193, 7, 0.1)',
                            tension: 0.4, 
                            fill: true
                        },
                        {
                            label: 'Humidity (%)', // เส้นกราฟที่ 2
                            data: hums,
                            borderColor: '#00BCD4', // สีฟ้า
                            backgroundColor: 'rgba(0, 188, 212, 0.1)',
                            tension: 0.4, 
                            fill: true
                        }
                    ]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    scales: { 
                        x: {display:false}, 
                        y: {grid:{color:'#333'}}
                    },
                    plugins: {
                        legend: {
                            labels: { color: '#ccc' } // สีตัวหนังสือ Legend
                        }
                    }
                }
            });
        }

        async function togglePump() {
            const btn = document.getElementById('pump-btn');
            const newStatus = btn.classList.contains('on') ? 0 : 1;
            await fetch(`api.php?action=toggle_pump&id=${deviceId}&status=${newStatus}`);
            showToast(newStatus ? 'Pump ON' : 'Pump OFF');
            updateDashboard();
        }

        async function toggleMode() {
            const btn = document.getElementById('mode-btn');
            const newMode = btn.innerText.includes('AUTO') ? 'manual' : 'auto';
            await fetch(`api.php?action=toggle_mode&id=${deviceId}&mode=${newMode}`);
            showToast('Switched to ' + newMode.toUpperCase());
            updateDashboard();
        }

        async function simulateData() {
            await fetch(`api.php?action=simulate_data&id=${deviceId}`);
            showToast('Simulated Data Added!');
            updateDashboard();
            loadChart();
        }

        setInterval(updateDashboard, 2000);
        window.onload = () => { updateDashboard(); loadChart(); };
    </script>
</body>
</html>