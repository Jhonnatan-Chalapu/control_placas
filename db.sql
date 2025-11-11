-- db.sql
CREATE DATABASE IF NOT EXISTS control_placas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE control_placas;

-- Usuarios del sistema (login)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(25) NOT NULL,
  full_name VARCHAR(150),
  role ENUM('admin','operator','owner') NOT NULL DEFAULT 'operator',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Vehículos autorizados
CREATE TABLE IF NOT EXISTS vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  plate VARCHAR(15) NOT NULL UNIQUE,
  vehicle_type ENUM('auto','moto','camion','otro') DEFAULT 'auto',
  owner_name VARCHAR(150),
  owner_phone VARCHAR(50),
  authorized TINYINT(1) DEFAULT 1,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Registros de acceso (entradas, salidas y acciones manuales)
CREATE TABLE IF NOT EXISTS access_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NULL,
  plate VARCHAR(15) NOT NULL,
  event_type ENUM('entry','exit','manual_open','denied') NOT NULL,
  source VARCHAR(50) DEFAULT 'camera', -- ejemplo: camera, manual
  user_id INT NULL, -- quien realizó la acción manual
  timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Índices útiles
CREATE INDEX idx_plate ON vehicles(plate);
CREATE INDEX idx_access_plate ON access_logs(plate);
