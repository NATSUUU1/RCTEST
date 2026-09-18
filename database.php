<?php

function monitor_config(): array
{
    static $config;
    if ($config === null) {
        $config = require __DIR__ . '/config.php';
    }
    return $config;
}

function monitor_db(): PDO
{
    static $pdo;
    if (!$pdo instanceof PDO) {
        $database = monitor_config()['mysql'];
        $pdo = new PDO($database['dsn'], $database['username'], $database['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function firebase_write(string $path, array $payload): void
{
    $firebase = monitor_config()['firebase'];
    if ($firebase['url'] === '') {
        throw new RuntimeException('Firebase belum dikonfigurasi.');
    }

    $url = $firebase['url'] . '/' . trim($path, '/') . '.json';
    if ($firebase['token'] !== '') {
        $url .= '?auth=' . rawurlencode($firebase['token']);
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_SLASHES),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 8,
    ]);
    $response = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $status < 200 || $status >= 300) {
        throw new RuntimeException('Firebase gagal menerima data' . ($error ? ': ' . $error : '.'));
    }
}
