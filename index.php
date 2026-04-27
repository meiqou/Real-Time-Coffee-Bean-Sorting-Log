<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BeanLogic | Real-Time Console</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
    
    <style>
        :root {
            --bg-base: #f4ece6;
            --sidebar-frosted: rgba(234, 221, 211, 0.8);
            --card-frosted: rgba(255, 255, 255, 0.65);
            --accent-rich: #795548;
            --text-main: #2d241e;
            --text-muted: #8c7f73;
            --btn-primary: #a67c52;
            --btn-hover: #9c7348;
            --status-ok: #2e7d32;
            --status-err: #d32f2f;
            --status-info: #0288d1;
            --glass-border: 1px solid rgba(255, 255, 255, 0.4);
            --glass-shadow: 0 15px 35px rgba(0,0,0,0.03);
            --table-line: rgba(0,0,0,0.05);
        }

        [data-theme="dark"] {
            --bg-base: #1a1614;
            --sidebar-frosted: rgba(38, 30, 26, 0.95);
            --card-frosted: rgba(54, 45, 40, 0.7);
            --accent-rich: #d7ccc8;
            --text-main: #f5f0ed;
            --text-muted: #b0a49b;
            --btn-primary: #8d6e63;
            --btn-hover: #a1887f;
            --status-ok: #81c784;
            --glass-border: 1px solid rgba(255, 255, 255, 0.08);
            --glass-shadow: 0 15px 35px rgba(0,0,0,0.3);
            --table-line: rgba(255,255,255,0.08);
        }

        * { box-sizing: border-box; outline: none; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-base);
            background-image: 
                radial-gradient(at 10% 10%, rgba(166, 124, 82, 0.03) 0px, transparent 50%),
                radial-gradient(at 90% 90%, rgba(121, 85, 72, 0.03) 0px, transparent 50%);
            color: var(--text-main);
            margin: 0;
            display: flex;
            height: 100vh;
            overflow: hidden;
            letter-spacing: -0.2px;
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        nav { 
            width: 270px; background-color: var(--sidebar-frosted); padding: 50px 25px; 
            display: flex; flex-direction: column; gap: 12px;
            backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px);
            border-right: var(--glass-border);
            box-shadow: 10px 0 40px rgba(0,0,0,0.02);
            z-index: 10;
        }
        
        .nav-item { 
            padding: 16px 20px; border-radius: 18px; color: var(--text-muted); font-weight: 700; 
            text-decoration: none; transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; display: flex; align-items: center; gap: 12px;
        }
        .nav-item:hover { color: var(--text-main); background: rgba(255,255,255,0.4); transform: translateX(3px); }
        .nav-item.active { background-color: var(--btn-primary); color: white; box-shadow: 0 12px 30px rgba(166, 124, 82, 0.3); }

        .sidebar-tools { margin-top: auto; display: flex; flex-direction: column; gap: 10px; padding-top: 20px; border-top: 1px solid var(--table-line); }
        .tool-btn { 
            padding: 12px; border-radius: 12px; border: var(--glass-border); background: var(--card-frosted); 
            cursor: pointer; text-align: center; font-weight: 800; font-size: 11px; color: var(--text-main); 
            transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;
        }
        .tool-btn:hover { background: var(--btn-primary); color: white; }

        main { flex: 1; padding: 40px 50px; overflow-y: auto; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 45px; }
        h1 { margin: 0; font-size: 28px; font-weight: 800; letter-spacing: -1px; user-select: none; pointer-events: none; }
        
        .header-right { display: flex; align-items: center; gap: 25px; }
        .real-time-clock { 
            background: var(--card-frosted); padding: 16px 32px; border-radius: 40px; 
            font-weight: 800; color: var(--accent-rich); box-shadow: 0 10px 25px rgba(0,0,0,0.04); 
            letter-spacing: 0.5px; font-variant-numeric: tabular-nums; border: var(--glass-border);
        }

        .timer-container { position: relative; width: 46px; height: 46px; }
        .timer-svg { transform: rotate(-90deg); filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1)); }
        .timer-circle { fill: none; stroke: var(--btn-primary); stroke-width: 4; stroke-dasharray: 100; stroke-dashoffset: 0; transition: stroke-dashoffset 1s linear; stroke-linecap: round; }
        .timer-bg { fill: none; stroke: #e3d3c6; stroke-width: 4; }

        .sync-status { display: flex; align-items: center; gap: 8px; margin-top: 5px; }
        .pulse-dot { height: 8px; width: 8px; background-color: var(--status-ok); border-radius: 50%; display: inline-block; animation: pulse-animation 2s infinite; }
        @keyframes pulse-animation { 0% { box-shadow: 0 0 0 0px rgba(46, 125, 50, 0.6); } 100% { box-shadow: 0 0 0 12px rgba(46, 125, 50, 0); } }

        .filter-bar {
            display: flex; gap: 15px; margin-bottom: 25px; align-items: center;
            background: var(--card-frosted); padding: 15px 25px; border-radius: 20px; border: var(--glass-border);
            position: relative; z-index: 5;
        }

        .search-input {
            flex: 1; background: rgba(0,0,0,0.05); border: 1px solid var(--table-line);
            padding: 12px 20px; border-radius: 12px; color: var(--text-main);
            font-family: inherit; font-weight: 600; font-size: 14px; cursor: text;
        }

        [data-theme="dark"] .search-input { background: rgba(255,255,255,0.05); }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 30px; margin-bottom: 45px; }
        .stat-card { 
            background: var(--card-frosted); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            padding: 30px; border-radius: 30px; border: var(--glass-border); 
            box-shadow: var(--glass-shadow); position: relative; transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 25px 60px rgba(0,0,0,0.07); }
        .graph-container { grid-column: span 2; min-height: 340px; display: flex; flex-direction: column; }
        .stat-card small { color: var(--text-muted); font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; }
        .stat-card h2 { margin: 15px 0 10px 0; font-size: 40px; font-weight: 800; letter-spacing: -1.5px; }
        
        .progress-container { background: #e0d1c5; height: 12px; border-radius: 12px; margin-top: 20px; overflow: hidden; border: 1px solid rgba(0,0,0,0.03); }
        .progress-fill { background: var(--btn-primary); height: 100%; transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1); }

        .table-container { 
            background: var(--card-frosted); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            padding: 40px; border-radius: 30px; border: var(--glass-border); box-shadow: var(--glass-shadow); 
        }
        h3 { font-weight: 800; font-size: 20px; margin: 0 0 30px 0; letter-spacing: -0.5px; user-select: none; pointer-events: none; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 20px 15px; color: var(--text-muted); font-size: 13px; text-transform: uppercase; border-bottom: 2px solid var(--table-line); font-weight: 700; }
        td { padding: 24px 15px; border-bottom: 1px solid var(--table-line); font-size: 16px; font-weight: 600; color: var(--text-main); }
        
        .dropdown-btn { 
            background: var(--btn-primary); color: white; border: none; padding: 16px 32px; border-radius: 18px; 
            cursor: pointer; font-weight: 700; margin-top: 30px; transition: 0.2s;
        }

        .quality-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; }
        .quality-card {
            background: var(--card-frosted); padding: 40px 30px; border-radius: 24px; border: var(--glass-border);
            box-shadow: var(--glass-shadow); transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; text-align: center;
        }
        .quality-card:hover { transform: translateY(-8px); }
        
        .grade-icon {
            width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 24px; font-weight: 800; margin-bottom: 20px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
        }
        .grade-a { background: #e8f5e9; color: #49814c; border: 2px solid #c8e6c9; }
        .grade-b { background: #fff3e0; color: #ef6c00; border: 2px solid #ffe0b2; }
        .grade-r { background: #ffebee; color: #c62828; border: 2px solid #ffcdd2; }

        .status-badge { padding: 6px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; display: inline-block; text-transform: uppercase; margin-bottom: 15px; }
        .spec-list { width: 100%; text-align: left; background: rgba(0,0,0,0.05); padding: 15px; border-radius: 12px; font-size: 13px; margin-top: 10px; }
        .spec-item { display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid var(--table-line); }
        .spec-item:last-child { border-bottom: none; }

        .table-container, .dropdown-btn, .nav-item, .tool-btn { pointer-events: auto; }
    </style>
</head>
<body>

    <nav>
        <div class="logo">
            <img src="bean logo.png" alt="BeanLogic Logo" style="height: 125px; width: auto; object-fit: contain;">
        </div>
        <div class="nav-item active" onclick="changeView('dashboard', this)">Dashboard</div>
        <div class="nav-item" onclick="changeView('active', this)">Active Sorting</div>
        <div class="nav-item" onclick="changeView('history', this)">Batch History</div>
        <div class="nav-item" onclick="changeView('quality', this)">Quality Standards</div>
        <div class="nav-item" onclick="changeView('yield', this)">Yield Reports</div>

        <div class="sidebar-tools">
            <div class="tool-btn" onclick="exportToCSV()">Export CSV</div>
            <div class="tool-btn" onclick="exportToPDF()">Export PDF</div>
            <div class="tool-btn" id="theme-btn" onclick="toggleTheme()">Night Mode</div>
        </div>
    </nav>

    <main id="main-view"></main>

    <script>
        let sheetData = [];
        let currentView = 'dashboard';
        let logsExpanded = false;
        let searchQuery = ""; 
        let lastDeepRefresh = new Date().toLocaleTimeString();
        let secondsRemaining = 60;
        let throughputData = [450, 452, 449, 455, 458, 452, 450, 456, 453, 451];
        let massBalanceChart, throughputChart;

        function toggleTheme() {
            const body = document.documentElement;
            const btn = document.getElementById('theme-btn');
            const isDark = body.getAttribute('data-theme') === 'dark';
            
            if (isDark) {
                body.removeAttribute('data-theme');
                btn.innerHTML = 'Night Mode';
                localStorage.setItem('theme', 'light');
            } else {
                body.setAttribute('data-theme', 'dark');
                btn.innerHTML = 'Light Mode';
                localStorage.setItem('theme', 'dark');
            }
        }

        function exportToCSV() {
            if (sheetData.length < 2) return alert("No data to export");
            let csvContent = "data:text/csv;charset=utf-8," + sheetData.map(e => e.join(",")).join("\n");
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `BeanLogic_Report_${new Date().toLocaleDateString()}.csv`);
            document.body.appendChild(link);
            link.click();
        }

        function exportToPDF() {
            if (sheetData.length < 2) return alert("No data to export");
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            doc.setFontSize(18);
            doc.text("BeanLogic | Batch History Report", 14, 22);
            doc.setFontSize(11);
            doc.setTextColor(100);
            const dateStr = new Date().toLocaleString();
            doc.text(`Generated on: ${dateStr}`, 14, 30);
            doc.autoTable({
                startY: 35,
                head: [sheetData[0]],
                body: sheetData.slice(1),
                theme: 'striped',
                headStyles: { fillColor: [166, 124, 82] },
                styles: { font: 'helvetica', fontSize: 9 }
            });
            doc.save(`BeanLogic_Report_${new Date().toLocaleDateString()}.pdf`);
        }

        async function syncData() {
            try {
                const response = await fetch('fetch_data.php');
                const json = await response.json();
                if (!json.error) {
                    sheetData = json.tableData;
                    renderView();
                }
                const indicator = document.getElementById('sync-indicator');
                if(indicator) { indicator.style.opacity = '0.5'; setTimeout(() => indicator.style.opacity = '1', 300); }
            } catch (e) { console.error("Sync Error:", e); }
        }

        function changeView(view, el) {
            currentView = view;
            searchQuery = ""; 
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            el.classList.add('active');
            renderView();
        }

        function handleSearch(val) {
            searchQuery = val.toLowerCase();
            const tables = document.querySelectorAll('table');
            if (currentView === 'dashboard') {
                tables[0].innerHTML = getTableHTML(10, 0);
                const fullHistory = document.querySelector('#full-history table');
                if (fullHistory) fullHistory.innerHTML = getTableHTML(0, 10);
            } else if (currentView === 'history') {
                tables[0].innerHTML = getTableHTML(0, 0);
            }
        }

        function renderView() {
            const container = document.getElementById('main-view');
            const totalBatches = sheetData.length > 0 ? sheetData.length - 1 : 0;
            const totalWeightG = sheetData.length > 1 ? sheetData.slice(1).reduce((acc, row) => acc + (parseFloat(row[5]) || 0), 0) : 0;

            const headerHTML = (title) => `
                <header>
                    <div>
                        <h1>${title}</h1>
                        <div class="sync-status">
                            <span id="sync-indicator" style="display:flex; align-items:center; gap:8px;">
                                <span class="pulse-dot"></span>
                                <small style="color:var(--text-muted)">Station: Bacolod City | System Live</small>
                            </span>
                        </div>
                    </div>
                    <div class="header-right">
                        <div class="timer-container">
                            <svg class="timer-svg" width="46" height="46">
                                <circle class="timer-bg" cx="23" cy="23" r="19"></circle>
                                <circle id="timer-bar" class="timer-circle" cx="23" cy="23" r="19"></circle>
                            </svg>
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 5px;">
                            <div class="real-time-clock" id="live-clock">${new Date().toLocaleTimeString()}</div>
                            <small id="deep-refresh-note" style="font-size: 9px; color: var(--text-muted); font-weight: 700;">SYNCED: ${lastDeepRefresh}</small>
                        </div>
                    </div>
                </header>`;

            const searchBarHTML = `
                <div class="filter-bar">
                    <input type="text" class="search-input" placeholder="Search logs (Batch ID, Date, Status...)" 
                           value="${searchQuery}" oninput="handleSearch(this.value)">
                </div>`;

            if (currentView === 'dashboard') {
                container.innerHTML = `
                    ${headerHTML('Real-Time Coffee Bean Sorting Log')}
                    <div class="stats-grid">
                        <div class="stat-card"><small>Total Batches</small><h2>${totalBatches}</h2><div class="progress-container"><div class="progress-fill" style="width: 100%"></div></div></div>
                        <div class="stat-card"><small>Quality Score</small><h2 style="color:var(--status-ok)">96.5%</h2><div class="progress-container"><div class="progress-fill" style="width: 96%; background:var(--status-ok);"></div></div></div>
                        <div class="stat-card"><small>Accumulated Weight</small><h2>${totalWeightG.toFixed(2)}<span style="font-size:18px; color:var(--text-muted);"> g</span></h2><div class="progress-container"><div class="progress-fill" style="width: 80%"></div></div></div>
                    </div>
                    <div class="table-container">
                        <h3>Recent Sorting Logs</h3>
                        ${searchBarHTML}
                        <table>${getTableHTML(10, 0)}</table>
                        <div id="full-history" style="display: ${logsExpanded ? 'block' : 'none'}">
                            <table>${getTableHTML(0, 10)}</table>
                        </div>
                        <div style="text-align: center;">
                            <button class="dropdown-btn" onclick="logsExpanded = !logsExpanded; renderView();">${logsExpanded ? '▲ Show Less' : '▼ View Full History'}</button>
                        </div>
                    </div>`;
            } else if (currentView === 'active') {
                container.innerHTML = `
                    ${headerHTML('Active Sorting')}
                    <div class="stats-grid">
                        <div class="stat-card graph-container" style="height:360px;">
                            <h3>Throughput Velocity (g/min)</h3>
                            <canvas id="throughputChart"></canvas>
                        </div>
                    </div>`;
                initThroughputChart();
            } else if (currentView === 'history') {
                container.innerHTML = `
                    ${headerHTML('Full Batch History')}
                    <div class="table-container">
                        <h3>Historical CSV Data</h3>
                        ${searchBarHTML}
                        <table>${getTableHTML(0, 0)}</table>
                    </div>`;
            } else if (currentView === 'yield') {
                container.innerHTML = `
                    ${headerHTML('Yield Reports & Efficiency')}
                    <div class="stats-grid">
                        <div class="stat-card" style="display:flex; flex-direction:column; align-items:center;">
                            <small>Mass Balance Breakdown</small>
                            <div style="width:200px; height:200px; margin-top:20px;"><canvas id="massBalanceChart"></canvas></div>
                        </div>
                        <div class="stat-card">
                            <small>Overall Process Efficiency</small>
                            <h1 style="color:var(--status-ok); font-size:48px; margin:15px 0;">98.2%</h1>
                            <div class="progress-container"><div class="progress-fill" style="width: 98%"></div></div>
                        </div>
                        <div class="stat-card">
                            <small>Throughput Velocity</small>
                            <h2 style="margin:10px 0;">450g <span style="font-size:16px; color:var(--text-muted);">/ min</span></h2>
                        </div>
                    </div>`;
                initMassBalanceChart();
            } else if (currentView === 'quality') {
                container.innerHTML = `
                    ${headerHTML('Quality Standards & Classification')}
                    <div class="quality-grid">
                        <div class="quality-card" style="border-top: 6px solid #2e7d32;">
                            <div class="grade-icon grade-a">A</div>
                            <div class="status-badge" style="background:#c2e8c4; color:#2e7d32;">Export Grade</div>
                            <h3>Premium Selection</h3>
                            <p>The highest quality beans with uniform size and zero primary defects.</p>
                            <div class="spec-list">
                                <div class="spec-item"><span>Moisture</span> <strong>11-12%</strong></div>
                                <div class="spec-item"><span>Density</span> <strong>High</strong></div>
                                <div class="spec-item"><span>Sorting</span> <strong>Air-Jet</strong></div>
                            </div>
                        </div>

                        <div class="quality-card" style="border-top: 6px solid #a67c52;">
                            <div class="grade-icon grade-b">B</div>
                            <div class="status-badge" style="background:#fff3e0; color:#ef6c00;">Local Market</div>
                            <h3>Standard Commercial</h3>
                            <p>Good quality beans with minor secondary defects allowed for local consumption.</p>
                            <div class="spec-list">
                                <div class="spec-item"><span>Moisture</span> <strong>12-13%</strong></div>
                                <div class="spec-item"><span>Density</span> <strong>Medium</strong></div>
                                <div class="spec-item"><span>Sorting</span> <strong>Gravity</strong></div>
                            </div>
                        </div>

                        <div class="quality-card" style="border-top: 6px solid #d32f2f;">
                            <div class="grade-icon grade-r">✕</div>
                            <div class="status-badge" style="background:#ffebee; color:#c62828;">Discard</div>
                            <h3>Below Standard</h3>
                            <p>Broken, fermented, or insect-damaged beans removed during processing.</p>
                            <div class="spec-list">
                                <div class="spec-item"><span>Issue</span> <strong>Fermented</strong></div>
                                <div class="spec-item"><span>Removal</span> <strong>Auto-Eject</strong></div>
                                <div class="spec-item"><span>Yield Loss</span> <strong>&lt; 2%</strong></div>
                            </div>
                        </div>
                    </div>`;
            }
            updateTimerVisual();
        }

        function initMassBalanceChart() {
            const ctx = document.getElementById('massBalanceChart');
            if (!ctx) return;
            if (massBalanceChart) massBalanceChart.destroy(); 
            massBalanceChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Grade A', 'Grade B', 'Loss'],
                    datasets: [{ data: [85, 13.2, 1.8], backgroundColor: ['#2e7d32', '#a67c52', '#d32f2f'], borderWidth: 0 }]
                },
                options: { plugins: { legend: { display: false } }, cutout: '72%' }
            });
        }

        function initThroughputChart() {
            const ctx = document.getElementById('throughputChart');
            if (!ctx) return;
            if (throughputChart) throughputChart.destroy();
            throughputChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['', '', '', '', '', '', '', '', '', ''],
                    datasets: [{ data: throughputData, borderColor: '#0288d1', backgroundColor: 'rgba(2, 136, 209, 0.1)', fill: true, tension: 0.4, pointRadius: 0 }]
                },
                options: { 
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { display: false } }, 
                    scales: { y: { min: 440, max: 470, grid: { color: 'rgba(0,0,0,0.03)'} }, x: { display: false } }, 
                    animation: false 
                }
            });
        }

        function getTableHTML(limit = 0, offset = 0) {
            if (sheetData.length === 0) return '<tr><td colspan="100%">Initializing sorting database...</td></tr>';
            let dataRows = sheetData.slice(1).reverse();
            if (searchQuery !== "") {
                dataRows = dataRows.filter(row => row.some(cell => String(cell).toLowerCase().includes(searchQuery)));
            }
            let headers = (offset === 0) ? `<thead><tr>${sheetData[0].map(h => `<th>${h}</th>`).join('')}</tr></thead>` : "";
            let filtered = (limit > 0 && offset === 0) ? dataRows.slice(0, limit) : (offset > 0 ? dataRows.slice(offset) : dataRows);
            if (filtered.length === 0) return `${headers}<tbody><tr><td colspan="100%" style="text-align:center; padding:40px; color:var(--text-muted)">No matching records found.</td></tr></tbody>`;
            return `${headers}<tbody>${filtered.map(r => `<tr>${r.map(c => `<td>${c}</td>`).join('')}</tr>`).join('')}</tbody>`;
        }

        function updateTimerVisual() {
            const bar = document.getElementById('timer-bar');
            if (bar) bar.style.strokeDashoffset = 100 - ((secondsRemaining / 60) * 100);
        }

        if(localStorage.getItem('theme') === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            const btn = document.getElementById('theme-btn');
            if(btn) btn.innerHTML = 'Light Mode';
        }

        setInterval(() => { 
            const clock = document.getElementById('live-clock'); 
            if(clock) clock.innerText = new Date().toLocaleTimeString(); 
            secondsRemaining--;
            if (secondsRemaining < 0) {
                secondsRemaining = 60;
                lastDeepRefresh = new Date().toLocaleTimeString();
                if(currentView === 'yield' || currentView === 'history' || currentView === 'dashboard') renderView();
            }
            if(currentView === 'active' && throughputChart) {
                throughputData.push(450 + (Math.random() * 10 - 5));
                throughputData.shift();
                throughputChart.update();
            }
            updateTimerVisual();
        }, 1000);

        setInterval(syncData, 5000);
        syncData();
    </script>
</body>
</html>