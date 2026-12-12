
#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <ESP32Servo.h>

// =====================================
// SMARTFEEDER - ESP32 CONFIGURATION
// =====================================

// WiFi credentials
const char* WIFI_SSID = "LOL";
const char* WIFI_PASSWORD = "64944LOL";

// IMPORTANT: Use your laptop's LAN IPv4 address.
// Do NOT use 127.0.0.1 or localhost.
const char* SERVER_URL = "http://192.168.3.107:8000/api";

// Device
const char* DEVICE_NAME = "SmartFeeder-ESP32";

// Hardware pins
#define IR_SENSOR_PIN 33
#define SERVO_PIN 26

// Configured from the supplied working sketch. Verify the module's actual
// output polarity on the assembled hardware before uploading this copy.
#define IR_DETECTED_LEVEL LOW

// Servo positions - adjust after testing your feeder
#define SERVO_CLOSED_ANGLE 90
#define SERVO_OPEN_ANGLE 45

Servo feederServo;

// Timing
unsigned long lastHeartbeat = 0;
unsigned long lastSensorUpdate = 0;
unsigned long lastCommandPoll = 0;

const unsigned long HEARTBEAT_INTERVAL = 10000;
const unsigned long SENSOR_INTERVAL = 2000;
const unsigned long POLL_INTERVAL = 1500;

// A feed decision is accepted only when every closely spaced sample agrees.
const int FEED_SENSOR_SAMPLE_COUNT = 5;
const unsigned long FEED_SENSOR_SAMPLE_INTERVAL_MS = 20;

String lastFeedingFailureReason = "";

// =====================================
// WIFI CONNECTION
// =====================================

void connectWiFi() {
  Serial.println();
  Serial.println("Connecting to WiFi...");

  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println();
  Serial.println("WiFi Connected!");
  Serial.print("ESP32 IP: ");
  Serial.println(WiFi.localIP());
}

// =====================================
// HTTP POST HELPER
// =====================================

int postJSON(String endpoint, String payload) {
  if (WiFi.status() != WL_CONNECTED) {
    return -1;
  }

  HTTPClient http;
  String url = String(SERVER_URL) + endpoint;

  http.begin(url);
  http.addHeader("Content-Type", "application/json");

  int responseCode = http.POST(payload);

  Serial.print("POST ");
  Serial.print(endpoint);
  Serial.print(" -> ");
  Serial.println(responseCode);

  if (responseCode > 0) {
    Serial.println(http.getString());
  }

  http.end();
  return responseCode;
}

// =====================================
// HEARTBEAT
// =====================================

void sendHeartbeat() {
  StaticJsonDocument<256> doc;

  doc["device_name"] = DEVICE_NAME;
  doc["device_status"] = "online";
  doc["ip_address"] = WiFi.localIP().toString();
  doc["remarks"] = "ESP32 connected and operational";

  String payload;
  serializeJson(doc, payload);

  postJSON("/machine-status", payload);
}

// =====================================
// IR SENSOR MONITORING
// =====================================

void sendSensorReading() {
  int sensorValue = digitalRead(IR_SENSOR_PIN);

  bool detected = (sensorValue == IR_DETECTED_LEVEL);

  StaticJsonDocument<128> doc;

  doc["feed_status"] = detected ? "DETECTED" : "NOT_DETECTED";

  String payload;
  serializeJson(doc, payload);

  Serial.print("Feed Sensor: ");
  Serial.println(detected ? "FEED DETECTED" : "NO FEED");

  postJSON("/sensor-readings", payload);
}

// =====================================
// SERVO FEEDING
// =====================================

bool isFeedAvailable() {
  int firstReading = digitalRead(IR_SENSOR_PIN);
  bool allReadingsDetected = (firstReading == IR_DETECTED_LEVEL);
  bool readingsConsistent = true;

  for (int sample = 1; sample < FEED_SENSOR_SAMPLE_COUNT; sample++) {
    delay(FEED_SENSOR_SAMPLE_INTERVAL_MS);

    int reading = digitalRead(IR_SENSOR_PIN);

    if (reading != firstReading) {
      readingsConsistent = false;
    }

    if (reading != IR_DETECTED_LEVEL) {
      allReadingsDetected = false;
    }
  }

  if (!readingsConsistent || !allReadingsDetected) {
    Serial.println("Feed availability check failed: NO_FEED_AVAILABLE");
    return false;
  }

  return true;
}

bool executeFeeding(float durationSeconds) {
  if (durationSeconds <= 0 || durationSeconds > 30) {
    Serial.println("Invalid feeding duration!");
    lastFeedingFailureReason = "INVALID_FEEDING_DURATION";
    return false;
  }

  unsigned long feedingDuration =
      (unsigned long)(durationSeconds * 1000.0);

  Serial.println("Starting feeding operation...");

  // This single execution path is used for MANUAL, SCHEDULED, and AUTOMATIC
  // commands. Check the local sensor immediately before opening the servo.
  if (!isFeedAvailable()) {
    lastFeedingFailureReason = "NO_FEED_AVAILABLE";
    return false;
  }

  lastFeedingFailureReason = "";
  feederServo.write(SERVO_OPEN_ANGLE);
  delay(feedingDuration);

  feederServo.write(SERVO_CLOSED_ANGLE);
  delay(500);

  Serial.println("Servo feeding operation finished.");

  return true;
}

// =====================================
// REPORT COMMAND COMPLETION
// =====================================

void completeCommand(
  int commandId,
  String commandUUID,
  bool success
) {
  StaticJsonDocument<256> doc;

  doc["command_uuid"] = commandUUID;
  doc["feeding_status"] = success ? "completed" : "failed";
  doc["actual_feed_grams"] = nullptr;
  doc["result_message"] = success
      ? "Servo operation finished."
      : (lastFeedingFailureReason.length() > 0
          ? lastFeedingFailureReason
          : "SERVO_OPERATION_FAILED");

  String payload;
  serializeJson(doc, payload);

  String endpoint =
      "/feeding-commands/" + String(commandId) + "/complete";

  postJSON(endpoint, payload);
}

// =====================================
// POLL FEEDING COMMANDS
// =====================================

void pollFeedingCommands() {
  if (WiFi.status() != WL_CONNECTED) {
    return;
  }

  HTTPClient http;

  String url =
      String(SERVER_URL) + "/feeding-commands/next";

  http.begin(url);

  int responseCode = http.GET();

  if (responseCode != 200) {
    Serial.print("Command polling error: ");
    Serial.println(responseCode);
    http.end();
    return;
  }

  String response = http.getString();
  http.end();

  StaticJsonDocument<1024> doc;

  DeserializationError error =
      deserializeJson(doc, response);

  if (error) {
    Serial.print("JSON error: ");
    Serial.println(error.c_str());
    return;
  }

  if (doc["command"].isNull()) {
    return;
  }

  JsonObject command = doc["command"];

  int commandId = command["id"] | 0;
  String commandUUID =
      command["command_uuid"] | "";

  String feedingMode =
      command["feeding_mode"] | "";

  float durationSeconds =
      command["duration_seconds"].as<String>().toFloat();

  Serial.println();
  Serial.println("FEEDING COMMAND RECEIVED");

  Serial.print("Command ID: ");
  Serial.println(commandId);

  Serial.print("Mode: ");
  Serial.println(feedingMode);

  Serial.print("Duration: ");
  Serial.println(durationSeconds);

  if (commandId <= 0 || commandUUID.length() == 0) {
    Serial.println("Invalid command information.");
    return;
  }

  bool success = executeFeeding(durationSeconds);

  completeCommand(commandId, commandUUID, success);
}

// =====================================
// SETUP
// =====================================

void setup() {
  Serial.begin(115200);

  pinMode(IR_SENSOR_PIN, INPUT);

  feederServo.setPeriodHertz(50);
  feederServo.attach(SERVO_PIN, 500, 2400);

  feederServo.write(SERVO_CLOSED_ANGLE);

  delay(1000);

  connectWiFi();

  sendHeartbeat();
  sendSensorReading();

  Serial.println();
  Serial.println("SMARTFEEDER ESP32 READY");
}

// =====================================
// MAIN LOOP
// =====================================

void loop() {
  unsigned long currentMillis = millis();

  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("WiFi disconnected. Reconnecting...");
    WiFi.reconnect();
    delay(1000);
    return;
  }

  if (currentMillis - lastHeartbeat >= HEARTBEAT_INTERVAL) {
    lastHeartbeat = currentMillis;
    sendHeartbeat();
  }

  if (currentMillis - lastSensorUpdate >= SENSOR_INTERVAL) {
    lastSensorUpdate = currentMillis;
    sendSensorReading();
  }

  if (currentMillis - lastCommandPoll >= POLL_INTERVAL) {
    lastCommandPoll = currentMillis;
    pollFeedingCommands();
  }
}
