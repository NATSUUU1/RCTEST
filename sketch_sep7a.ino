#define BLYNK_TEMPLATE_ID "TMPL6WgUGGibf"
#define BLYNK_TEMPLATE_NAME "RC AUTOMATION"
#define BLYNK_AUTH_TOKEN "bg7SOJUwfndrGmrz4HgHKYc_MAakVX5H"

#include <WiFi.h>
#include <WiFiClient.h>
#include <FirebaseESP32.h>
#include <DHT.h>
#include <ESP32Servo.h>
#include <BlynkSimpleEsp32.h>

// ================= PENGATURAN WI-FI & FIREBASE =================
const char* ssid = "Kjiwonn";
const char* password = "geewonii28";

#define FIREBASE_HOST "rc-telementri-default-rtdb.asia-southeast1.firebasedatabase.app"
#define FIREBASE_AUTH "y4KdPtOZOokvMWl8qdZuSUpeOla0NAXgQsOW5a02"

FirebaseData fbdo;
FirebaseAuth auth;
FirebaseConfig config;
FirebaseJson sensorJson;

// ================= DEKLARASI PIN & SENSOR =================
#define DHTPIN 15
#define DHTTYPE DHT22
DHT dht(DHTPIN, DHTTYPE);

#define TRIG_PIN 5
#define ECHO_PIN 18
#define SERVO_PIN 19
#define BUZZER_PIN 21
#define MQ2_PIN 36

// Pin Motor L298N (Penggerak)
#define IN1 25
#define IN2 26
#define IN3 27
#define IN4 14
#define ENA_PIN 32 
#define ENB_PIN 33 

Servo radarServo;
BlynkTimer timer;

// ================= VARIABEL GLOBAL =================
float humidity = 0.0;
float temperature = 0.0;
int gasValue = 0;
long distance = 0;
bool isAlarm = false;

// Variabel Timer Real-Time (Millis)
unsigned long previousMillis = 0;
unsigned long buzzerMillis = 0;
unsigned long ultrasonicMillis = 0; 
bool buzzerState = LOW;

const int GAS_THRESHOLD = 2000;
const float HUMIDITY_THRESHOLD = 80.0;
const int OBSTACLE_DISTANCE = 25;  

const int thermistorPin = 34;  

// ================= FUNGSI KONTROL MOTOR =================
void maju() {
  digitalWrite(IN1, HIGH); digitalWrite(IN2, LOW);
  digitalWrite(IN3, HIGH); digitalWrite(IN4, LOW);
}
void mundur() {
  digitalWrite(IN1, LOW); digitalWrite(IN2, HIGH);
  digitalWrite(IN3, LOW); digitalWrite(IN4, HIGH);
}
void belokKiri() {
  digitalWrite(IN1, HIGH); digitalWrite(IN2, LOW);
  digitalWrite(IN3, LOW);  digitalWrite(IN4, HIGH);
}
void belokKanan() {
  digitalWrite(IN1, LOW);  digitalWrite(IN2, HIGH);
  digitalWrite(IN3, HIGH); digitalWrite(IN4, LOW);
}
void berhenti() {
  digitalWrite(IN1, LOW); digitalWrite(IN2, LOW);
  digitalWrite(IN3, LOW); digitalWrite(IN4, LOW);
}

// ================= FUNGSI BACA ULTRASONIK =================
long readUltrasonic() {
  digitalWrite(TRIG_PIN, LOW); delayMicroseconds(2);
  digitalWrite(TRIG_PIN, HIGH); delayMicroseconds(10);
  digitalWrite(TRIG_PIN, LOW);
  long duration = pulseIn(ECHO_PIN, HIGH, 10000); 
  long dist = duration * 0.034 / 2;
  return (dist == 0 || dist > 400) ? 400 : dist;
}

// ================= FUNGSI MENCARI JALAN =================
void hindariRintangan() {
  berhenti(); delay(300);
  mundur(); delay(500);
  berhenti();

  radarServo.write(180); delay(600);
  long jarakKiri = readUltrasonic();

  radarServo.write(0); delay(800);
  long jarakKanan = readUltrasonic();

  radarServo.write(90); delay(400);

  if (jarakKiri > jarakKanan && jarakKiri > OBSTACLE_DISTANCE) {
    belokKiri(); delay(500);
  } else if (jarakKanan > jarakKiri && jarakKanan > OBSTACLE_DISTANCE) {
    belokKanan(); delay(500);
  } else {
    mundur(); delay(600);
    belokKanan(); delay(800);
  }
  berhenti(); delay(200);
}

// ================= FUNGSI PENGIRIMAN BLYNK =================
void sendSensorData() {
  Blynk.virtualWrite(V1, WiFi.RSSI());               
  Blynk.virtualWrite(V2, millis() / 1000);           
  Blynk.virtualWrite(V6, WiFi.localIP().toString()); 

  int thermistorValue = analogRead(thermistorPin);
  Blynk.virtualWrite(V8, map(thermistorValue, 0, 4095, 32, 212));  

  int mq2Value = analogRead(MQ2_PIN);
  Blynk.virtualWrite(V7, map(mq2Value, 0, 4095, 0, 500)); 
  Blynk.virtualWrite(V10, map(mq2Value, 0, 4095, 400, 5000));         
}

// ================= SETUP =================
void setup() {
  Serial.begin(115200);

  pinMode(BUZZER_PIN, OUTPUT);
  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);
  
  pinMode(IN1, OUTPUT); pinMode(IN2, OUTPUT);
  pinMode(IN3, OUTPUT); pinMode(IN4, OUTPUT);
  pinMode(ENA_PIN, OUTPUT); pinMode(ENB_PIN, OUTPUT);

  digitalWrite(ENA_PIN, HIGH);
  digitalWrite(ENB_PIN, HIGH);

  dht.begin();
  radarServo.setPeriodHertz(50);
  radarServo.attach(SERVO_PIN, 500, 2400);
  radarServo.write(90); 

  // --- HACK SOFTWARE: MENURUNKAN DAYA WI-FI ---
  Serial.println("\nMempersiapkan Wi-Fi dengan daya rendah...");
  WiFi.mode(WIFI_STA);
  // Default daya adalah WIFI_POWER_19_5dBm. Kita turunkan ke 8.5dBm 
  // agar arus tidak melonjak drastis dan USB PC sanggup menyalakannya.
  WiFi.setTxPower(WIFI_POWER_8_5dBm); 
  
  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) { 
    delay(500); 
    Serial.print("."); 
  }
  Serial.println("\nWi-Fi Terhubung!");

  config.database_url = FIREBASE_HOST;
  config.signer.tokens.legacy_token = FIREBASE_AUTH;
  Firebase.begin(&config, &auth);
  Firebase.reconnectWiFi(true);

  Blynk.config(BLYNK_AUTH_TOKEN);
  timer.setInterval(1000L, sendSensorData); 
}

// ================= LOOP UTAMA =================
void loop() {
  unsigned long currentMillis = millis();

  if (currentMillis - ultrasonicMillis >= 100) {
    ultrasonicMillis = currentMillis;
    distance = readUltrasonic();
    
    if (distance < OBSTACLE_DISTANCE) {
      hindariRintangan(); 
    } else {
      maju();
      radarServo.write(90); 
    }
  }

  static unsigned long dhtMillis = 0;
  if (currentMillis - dhtMillis >= 2000) {
    dhtMillis = currentMillis;
    float h = dht.readHumidity();
    float t = dht.readTemperature();
    if (!isnan(h)) humidity = h;
    if (!isnan(t)) temperature = t;
  }

  if (currentMillis - previousMillis >= 1000) {
    previousMillis = currentMillis;
    
    gasValue = analogRead(MQ2_PIN);
    isAlarm = (gasValue > GAS_THRESHOLD || humidity > HUMIDITY_THRESHOLD);

    sensorJson.clear(); 
    sensorJson.set("suhu", temperature);
    sensorJson.set("kelembapan", humidity);
    sensorJson.set("gas", gasValue);
    sensorJson.set("jarak", distance);

    if (Firebase.ready()) {
      Firebase.updateNode(fbdo, "/monitoring", sensorJson);
    }
  }

  if (isAlarm) {
    if (currentMillis - buzzerMillis >= 300) {
      buzzerMillis = currentMillis;
      buzzerState = !buzzerState;
      digitalWrite(BUZZER_PIN, buzzerState);
    }
  } else {
    digitalWrite(BUZZER_PIN, LOW);
    buzzerState = LOW;
  } 

  Blynk.run();
  timer.run();
}
