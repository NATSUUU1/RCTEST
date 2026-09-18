<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method POST diperlukan.']);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);
$command = $payload['command'] ?? '';
$allowed = ['forward', 'backward', 'left', 'right', 'stop', 'servo_left', 'servo_right'];

if (!in_array($command, $allowed, true)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Perintah tidak dikenali.']);
    exit;
}

// TODO: teruskan perintah ke ESP32 melalui MQTT/HTTP setelah file firmware tersedia.
echo json_encode(['ok' => true, 'command' => $command, 'message' => 'Perintah diterima.']);
