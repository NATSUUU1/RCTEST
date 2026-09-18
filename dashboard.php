<?php
require __DIR__ . '/includes/auth-guard.php';
$username = htmlspecialchars($_SESSION['username'] ?? 'operator', ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard · RC Sentinel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="app-page">
    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-top">
                <a class="brand-link" href="dashboard.php"><div class="brand-mark"><span>RC</span><i></i></div><div><strong>RC Sentinel</strong><small>TELEMETRY OS</small></div></a>
                <nav class="main-nav">
                    <p class="nav-label">MONITORING</p>
                    <a class="nav-item active" href="dashboard.php"><span class="nav-icon">◈</span> Overview</a>
                    <a class="nav-item" href="#sensor-grid"><span class="nav-icon">⌁</span> Sensor data <b class="nav-count">4</b></a>
                    <a class="nav-item" href="#controls"><span class="nav-icon">⌘</span> Vehicle control</a>
                    <p class="nav-label nav-label-spaced">SYSTEM</p>
                    <a class="nav-item" href="#activity"><span class="nav-icon">◷</span> Activity log</a>
                    <a class="nav-item" href="#connection"><span class="nav-icon">⌁</span> Connection</a>
                </nav>
            </div>
            <div class="sidebar-bottom">
                <div class="device-mini"><span class="status-dot"></span><div><strong>RC-ESP32-01</strong><small>Connected · Wi-Fi</small></div><span class="signal">◔</span></div>
                <a class="user-row" href="logout.php"><span class="avatar"><?= strtoupper(substr($username, 0, 1)) ?></span><span><strong><?= $username ?></strong><small>Operator account</small></span><span class="logout-icon">↪</span></a>
            </div>
        </aside>
        <main class="main-content">
            <header class="topbar"><div class="breadcrumb"><span>Workspace</span><b>/</b><strong>Overview</strong></div><div class="top-actions"><span class="live-clock" id="live-clock">--:--:--</span><button class="icon-button" title="Notifications">♢<i></i></button><div class="top-avatar"><?= strtoupper(substr($username, 0, 1)) ?></div></div></header>
            <div class="content-wrap">
                <section class="page-heading"><div><p class="eyebrow">FRIDAY, 18 SEPTEMBER 2026</p><h1>Good afternoon, <?= $username ?> <span>✦</span></h1><p class="muted">Berikut ringkasan kondisi mobil RC Anda saat ini.</p></div><div class="connection-badge"><span class="status-dot"></span><div><strong>Vehicle online</strong><small>Last sync <span id="last-sync">just now</span></small></div><span class="refresh-icon">↻</span></div></section>
                <section class="stats-row">
                    <article class="stat-card"><div class="stat-head"><span>VEHICLE STATUS</span><span class="stat-icon green">◉</span></div><div class="stat-value status-value"><span class="pulse"></span>Operational</div><p class="stat-foot">ESP32 connected <span class="positive">● Stable</span></p></article>
                    <article class="stat-card"><div class="stat-head"><span>BATTERY LEVEL</span><span class="stat-icon blue">▰</span></div><div class="stat-value"><span id="battery-value">87</span><small>%</small></div><div class="progress"><span id="battery-bar" style="width:87%"></span></div><p class="stat-foot">Estimated range <strong>42 min</strong></p></article>
                    <article class="stat-card"><div class="stat-head"><span>WIFI SIGNAL</span><span class="stat-icon purple">⌁</span></div><div class="stat-value"><span id="signal-value">92</span><small>%</small></div><div class="progress purple-progress"><span id="signal-bar" style="width:92%"></span></div><p class="stat-foot">Latency <strong>24 ms</strong></p></article>
                    <article class="stat-card alert-stat"><div class="stat-head"><span>SAFETY STATUS</span><span class="stat-icon orange">!</span></div><div class="stat-value">All clear</div><p class="stat-foot">No obstacles detected <span class="positive">● Safe</span></p></article>
                </section>
                <section class="dashboard-grid">
                    <article class="panel sensor-panel" id="sensor-grid"><div class="panel-heading"><div><p class="eyebrow">LIVE TELEMETRY</p><h2>Sensor readings</h2></div><span class="live-tag"><i></i> LIVE</span></div><div class="sensor-grid">
                        <div class="sensor-tile"><div class="sensor-top"><span class="sensor-symbol temp-symbol">°</span><span class="trend up">↗ 1.2°</span></div><p>Temperature</p><strong><span id="temperature">28.6</span><small> °C</small></strong><div class="mini-chart temp-chart"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div><small class="sensor-note">DHT22 · Inside chassis</small></div>
                        <div class="sensor-tile"><div class="sensor-top"><span class="sensor-symbol humidity-symbol">≈</span><span class="trend neutral">— 0.4%</span></div><p>Humidity</p><strong><span id="humidity">64</span><small> %</small></strong><div class="mini-chart humidity-chart"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div><small class="sensor-note">DHT22 · Relative humidity</small></div>
                        <div class="sensor-tile distance-tile"><div class="sensor-top"><span class="sensor-symbol distance-symbol">⌁</span><span class="trend safe-trend">SAFE</span></div><p>Front distance</p><strong><span id="distance">84</span><small> cm</small></strong><div class="distance-bar"><span id="distance-bar" style="width:84%"></span><i></i></div><small class="sensor-note">HC-SR04 · No obstacle ahead</small></div>
                        <div class="sensor-tile"><div class="sensor-top"><span class="sensor-symbol gas-symbol">⌁</span><span class="trend safe-trend">SAFE</span></div><p>Gas / smoke level</p><strong><span id="gas">126</span><small> ppm</small></strong><div class="gas-scale"><span></span><span></span><span></span><span></span><span></span></div><small class="sensor-note">MQ-2 · Air quality good</small></div>
                    </div></article>
                    <article class="panel vehicle-panel" id="controls"><div class="panel-heading"><div><p class="eyebrow">REMOTE CONTROL</p><h2>Vehicle control</h2></div><span class="steering-status"><i></i> Steering centered</span></div><div class="control-layout"><div class="joystick"><div class="joystick-ring"><button class="joy-btn joy-up" data-command="forward">↑</button><button class="joy-btn joy-left" data-command="left">←</button><button class="joy-btn joy-stop" data-command="stop">■</button><button class="joy-btn joy-right" data-command="right">→</button><button class="joy-btn joy-down" data-command="backward">↓</button></div><small>WASD / ARROW KEYS</small></div><div class="control-actions"><button class="control-btn" data-command="servo_left"><span>↶</span><div><strong>Servo left</strong><small>Camera / sensor arm</small></div></button><button class="control-btn" data-command="servo_right"><span>↷</span><div><strong>Servo right</strong><small>Camera / sensor arm</small></div></button><div class="steering-range"><div><span>STEERING ANGLE</span><b id="steering-value">0°</b></div><input type="range" id="steering" min="-90" max="90" value="0"><div class="range-labels"><span>-90°</span><span>center</span><span>+90°</span></div></div></div></div></article>
                </section>
                <section class="bottom-grid"><article class="panel activity-panel" id="activity"><div class="panel-heading"><div><p class="eyebrow">SYSTEM EVENTS</p><h2>Recent activity</h2></div><a href="#activity" class="text-link">View all →</a></div><div class="activity-list"><div class="activity-item"><span class="activity-icon green">✓</span><div><strong>Telemetry connection established</strong><small>RC-ESP32-01 connected via Wi-Fi</small></div><time>Just now</time></div><div class="activity-item"><span class="activity-icon blue">⌁</span><div><strong>Sensor readings updated</strong><small>All 4 sensors reported successfully</small></div><time>2 min ago</time></div><div class="activity-item"><span class="activity-icon orange">!</span><div><strong>Obstacle scan completed</strong><small>Path clear · 84 cm ahead</small></div><time>5 min ago</time></div></div></article><article class="panel quick-panel" id="connection"><div class="panel-heading"><div><p class="eyebrow">DEVICE CONNECTION</p><h2>RC-ESP32-01</h2></div><span class="status-chip">CONNECTED</span></div><div class="device-visual"><div class="device-orbit"><div class="device-center">RC</div><span></span><span></span><span></span></div><div><strong>Ready for commands</strong><p>Firmware v2.4.1 · Uptime 04:32:18</p></div></div><div class="device-details"><span>IP address <b>192.168.4.1</b></span><span>Protocol <b>HTTP / JSON</b></span></div></article></section>
                <footer class="page-footer">RC SENTINEL <span>·</span> Monitoring mobil RC berbasis ESP32 <span>·</span> <a href="api/telemetry.php">API status</a></footer>
            </div>
        </main>
    </div>
    <div class="toast" id="toast"></div>
    <script src="assets/app.js"></script>
</body>
</html>
