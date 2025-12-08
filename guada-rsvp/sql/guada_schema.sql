CREATE DATABASE IF NOT EXISTS guada;

USE guada;

-- Original RSVP table (keeping for reference/migration)
CREATE TABLE IF NOT EXISTS rsvps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    guests INT NOT NULL CHECK (guests >= 1 AND guests <= 4),
    details TEXT,
    table_number INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- New asistentes table for XV años invitation
CREATE TABLE IF NOT EXISTS asistentes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    saludo TEXT,
    acompanantes INT NOT NULL DEFAULT 0 CHECK (acompanantes >= 0),
    detalles TEXT,
    fecha_confirmacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);