<?php
session_start();

if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · RC Sentinel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-visual">
            <div class="brand-mark"><span>RC</span><i></i></div>
            <div class="visual-copy">
                <p class="eyebrow">REMOTE VEHICLE SYSTEM</p>
                <h1>Drive with<br><em>awareness.</em></h1>
                <p class="muted">Pantau lingkungan mobil RC secara real-time. Data sensor, peringatan, dan kendali dalam satu layar.</p>
            </div>
            <div class="telemetry-orbit">
                <span class="orbit-dot dot-one"></span>
                <span class="orbit-dot dot-two"></span>
                <span class="orbit-line"></span>
                <div class="orbit-core"><b>RC</b><small>ONLINE</small></div>
            </div>
            <div class="visual-footer"><span>ESP32 READY</span><span>v1.0.0</span></div>
        </section>
        <section class="auth-card-wrap">
            <div class="auth-card">
                <div class="mobile-brand"><div class="brand-mark"><span>RC</span><i></i></div></div>
                <p class="eyebrow">WELCOME BACK</p>
                <h2>Masuk ke panel<br>kendali Anda.</h2>
                <p class="auth-intro">Gunakan akun operator untuk mengakses telemetry.</p>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <form action="auth.php" method="post" class="auth-form">
                    <label for="username">Username</label>
                    <div class="input-wrap"><span class="input-icon">@</span><input id="username" name="username" type="text" autocomplete="username" placeholder="Masukkan username" required></div>
                    <label for="password">Password</label>
                    <div class="input-wrap"><span class="input-icon">••</span><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password" required><button class="password-toggle" type="button" aria-label="Tampilkan password">◉</button></div>
                    <button type="submit" class="button button-primary button-full">Masuk ke dashboard <span>→</span></button>
                </form>
                <p class="demo-hint">Akun demo <strong>user</strong> / <strong>123</strong></p>
            </div>
            <p class="auth-copyright">© <?= date('Y') ?> RC Sentinel · Telemetry control center</p>
        </section>
    </main>
    <script>
        document.querySelector('.password-toggle').addEventListener('click', function () {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
            this.classList.toggle('is-active');
        });
    </script>
</body>
</html>
