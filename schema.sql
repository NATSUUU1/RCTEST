CREATE DATABASE IF NOT EXISTS monitor_rc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE monitor_rc;

CREATE TABLE IF NOT EXISTS telemetry_readings (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    device_id VARCHAR(64) NOT NULL,
    recorded_at DATETIME(3) NOT NULL,
    temperature DECIMAL(7,2) NULL,
    humidity DECIMAL(7,2) NULL,
    distance DECIMAL(9,2) NULL,
    gas DECIMAL(12,2) NULL,
    gas_status VARCHAR(20) NULL,
    battery DECIMAL(5,2) NULL,
    signal_strength DECIMAL(5,2) NULL,
    servo_direction DECIMAL(7,2) NULL,
    servo_steering DECIMAL(7,2) NULL,
    payload JSON NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_telemetry_device_time (device_id, recorded_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS control_commands (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    device_id VARCHAR(64) NOT NULL,
    command VARCHAR(32) NOT NULL,
    requested_by VARCHAR(80) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_commands_device_time (device_id, created_at)
) ENGINE=InnoDB;
