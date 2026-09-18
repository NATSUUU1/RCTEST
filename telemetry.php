<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

require __DIR__ . '/../includes/database.php';

function respond(array $body, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES);
    exit;
}

function number_or_null($value): ?float
{
    return is_numeric($value) ? (float) $value : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    require __DIR__ . '/../includes/auth-guard.php';
    try {
        $row = monitor_db()->query(
            'SELECT device_id, recorded_at, temperature, humidity, distance, gas, gas_status,
                    battery, signal_strength, servo_direction, servo_steering
             FROM telemetry_readings ORDER BY recorded_at DESC, id DESC LIMIT 1'
        )->fetch();
        if (!$row) {
            respond(['ok' => true, 'source' => 'empty', 'timestamp' => date(DATE_ATOM)]);
        }
        respond([
            'ok' => true,
            'source' => 'mysql',
            'timestamp' => $row['recorded_at'],
            'device_id' => $row['device_id'],
            'vehicle' => [
                'status' => 'online',
                'battery' => number_or_null($row['battery']),
                'signal' => number_or_null($row['signal_strength']),
            ],
            'sensors' => [
                'temperature' => number_or_null($row['temperature']),
                'humidity' => number_or_null($row['humidity']),
                'distance' => number_or_null($row['distance']),
                'gas' => number_or_null($row['gas']),
                'gas_status' => $row['gas_status'],
            ],
            'servo' => [
                'direction' => number_or_null($row['servo_direction']),
                'steering' => number_or_null($row['servo_steering']),
            ],
        ]);
    } catch (Throwable $error) {
        error_log('Telemetry GET: ' . $error->getMessage());
        respond(['ok' => false, 'message' => 'Database telemetry tidak tersedia.'], 503);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['ok' => false, 'message' => 'Gunakan GET atau POST.'], 405);
}

$config = monitor_config();
$providedKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
if (!hash_equals($config['api_key'], $providedKey)) {
    respond(['ok' => false, 'message' => 'API key tidak valid.'], 401);
}

$payload = json_decode(file_get_contents('php://input'), true);
if (!is_array($payload)) {
    respond(['ok' => false, 'message' => 'Payload JSON tidak valid.'], 422);
}

$deviceId = trim((string) ($payload['device_id'] ?? ''));
if ($deviceId === '' || strlen($deviceId) > 64) {
    respond(['ok' => false, 'message' => 'device_id wajib diisi dan maksimal 64 karakter.'], 422);
}

$sensors = is_array($payload['sensors'] ?? null) ? $payload['sensors'] : [];
$vehicle = is_array($payload['vehicle'] ?? null) ? $payload['vehicle'] : [];
$servo = is_array($payload['servo'] ?? null) ? $payload['servo'] : [];
$recordedAt = date('Y-m-d H:i:s.v');

try {
    $db = monitor_db();
    $statement = $db->prepare(
        'INSERT INTO telemetry_readings
        (device_id, recorded_at, temperature, humidity, distance, gas, gas_status, battery,
         signal_strength, servo_direction, servo_steering, payload)
        VALUES (:device_id, :recorded_at, :temperature, :humidity, :distance, :gas, :gas_status,
                :battery, :signal_strength, :servo_direction, :servo_steering, :payload)'
    );
    $statement->execute([
        ':device_id' => $deviceId,
        ':recorded_at' => $recordedAt,
        ':temperature' => number_or_null($sensors['temperature'] ?? null),
        ':humidity' => number_or_null($sensors['humidity'] ?? null),
        ':distance' => number_or_null($sensors['distance'] ?? null),
        ':gas' => number_or_null($sensors['gas'] ?? null),
        ':gas_status' => isset($sensors['gas_status']) ? (string) $sensors['gas_status'] : null,
        ':battery' => number_or_null($vehicle['battery'] ?? null),
        ':signal_strength' => number_or_null($vehicle['signal'] ?? null),
        ':servo_direction' => number_or_null($servo['direction'] ?? null),
        ':servo_steering' => number_or_null($servo['steering'] ?? null),
        ':payload' => json_encode($payload, JSON_UNESCAPED_SLASHES),
    ]);

    $firebasePayload = $payload;
    $firebasePayload['device_id'] = $deviceId;
    $firebasePayload['timestamp'] = date(DATE_ATOM);
    firebase_write('telemetry/' . rawurlencode($deviceId), $firebasePayload);
    respond(['ok' => true, 'message' => 'Data tersimpan di MySQL dan Firebase.', 'timestamp' => $recordedAt]);
} catch (Throwable $error) {
    error_log('Telemetry POST: ' . $error->getMessage());
    respond(['ok' => false, 'message' => 'Data gagal disimpan ke dua database.'], 503);
}
