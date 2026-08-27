DROP DATABASE IF EXISTS mechabench;

CREATE DATABASE IF NOT EXISTS lightlab
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE lightlab;

CREATE TABLE IF NOT EXISTS light_sensors (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  dark_resistance_kohm INT UNSIGNED NOT NULL,
  bright_resistance_kohm DECIMAL(6,2) UNSIGNED NOT NULL,
  description TEXT NOT NULL,
  common_uses VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO light_sensors
  (name, full_name, dark_resistance_kohm, bright_resistance_kohm, description, common_uses)
VALUES
  (
    'LDR',
    'Light-dependent resistor',
    200,
    1.00,
    'An LDR is a resistor whose resistance changes with light. Its resistance is high in darkness and lower in bright light.',
    'Automatic lights, light meters, alarms and brightness controls'
  );

CREATE TABLE IF NOT EXISTS experiments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sensor_id INT UNSIGNED NOT NULL,
  title VARCHAR(80) NOT NULL,
  light_level TINYINT UNSIGNED NOT NULL,
  trigger_level TINYINT UNSIGNED NOT NULL DEFAULT 30,
  resistance_kohm DECIMAL(8,2) UNSIGNED NOT NULL,
  output_voltage DECIMAL(4,2) UNSIGNED NOT NULL,
  lamp_on BOOLEAN NOT NULL,
  notes VARCHAR(500) NOT NULL DEFAULT '',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_experiments_sensor
    FOREIGN KEY (sensor_id) REFERENCES light_sensors(id) ON DELETE RESTRICT,
  CONSTRAINT chk_light_level CHECK (light_level BETWEEN 0 AND 100),
  CONSTRAINT chk_trigger_level CHECK (trigger_level BETWEEN 10 AND 60)
) ENGINE=InnoDB;
