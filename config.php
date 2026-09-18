<?php
/**
 * Konfigurasi lokal. Untuk produksi, isi melalui environment variable.
 * Jangan commit kredensial Firebase atau password database ke repository.
 */

return [
    'api_key' => getenv('MONITOR_API_KEY') ?: 'ganti-dengan-api-key-arduino',
    'mysql' => [
        'dsn' => getenv('MONITOR_DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=monitor_rc;charset=utf8mb4',
        'username' => getenv('MONITOR_DB_USER') ?: 'root',
        'password' => getenv('MONITOR_DB_PASSWORD') ?: '',
    ],
    'firebase' => [
        'url' => rtrim(getenv('FIREBASE_DATABASE_URL') ?: '', '/'),
        'token' => getenv('FIREBASE_DATABASE_TOKEN') ?: '',
    ],
];
