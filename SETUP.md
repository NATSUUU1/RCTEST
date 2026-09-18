# Setup database RC Sentinel

## 1. MySQL/phpMyAdmin

1. Jalankan Apache dan MySQL dari XAMPP.
2. Buka `http://localhost/phpmyadmin`, pilih menu **Import**, lalu pilih `database/schema.sql`.
3. Jika user MySQL bukan `root` tanpa password, isi environment variable `MONITOR_DB_USER` dan `MONITOR_DB_PASSWORD`.

## 2. Firebase Realtime Database

1. Buat project di Firebase Console dan aktifkan **Realtime Database**.
2. Salin URL database, misalnya `https://nama-project-default-rtdb.asia-southeast1.firebasedatabase.app`.
3. Atur `FIREBASE_DATABASE_URL` dan token akses server pada `FIREBASE_DATABASE_TOKEN`.
4. Untuk penggunaan produksi, gunakan token/service account yang dikelola server dan aturan Firebase yang tidak membuka database ke publik.

## 3. Konfigurasi API

Atur `MONITOR_API_KEY` pada konfigurasi PHP dan gunakan nilai yang sama pada header Arduino:

```http
POST http://localhost/Monitor1/api/telemetry.php
Content-Type: application/json
X-API-Key: ganti-dengan-api-key-arduino
```

Contoh payload:

```json
{
  "device_id": "RC-ESP32-01",
  "vehicle": { "battery": 87, "signal": 92 },
  "sensors": {
    "temperature": 28.6,
    "humidity": 64,
    "distance": 84,
    "gas": 126,
    "gas_status": "safe"
  },
  "servo": { "direction": 0, "steering": 0 }
}
```

Dashboard membaca data terbaru dari MySQL melalui GET, sedangkan setiap POST juga dikirim ke Firebase pada path `telemetry/{device_id}`.
