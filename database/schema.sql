CREATE DATABASE IF NOT EXISTS pulseops CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pulseops;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE incidents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(180) NOT NULL,
  service_name VARCHAR(120) NOT NULL,
  severity ENUM('SEV-1','SEV-2','SEV-3') NOT NULL,
  status ENUM('investigating','monitoring','resolved') NOT NULL DEFAULT 'investigating',
  impact_summary TEXT NOT NULL,
  opened_at DATETIME NOT NULL,
  resolved_at DATETIME NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE timeline_events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  incident_id INT NOT NULL,
  event_type VARCHAR(60) NOT NULL,
  note TEXT NOT NULL,
  happened_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE
);

CREATE TABLE action_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  incident_id INT NOT NULL,
  owner VARCHAR(120) NOT NULL,
  task VARCHAR(220) NOT NULL,
  due_date DATE NULL,
  status ENUM('open','done') DEFAULT 'open',
  FOREIGN KEY (incident_id) REFERENCES incidents(id) ON DELETE CASCADE
);

