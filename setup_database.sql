-- Setup completo de la base de datos para el sistema de confirmaciones
CREATE DATABASE IF NOT EXISTS guada CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE guada;

-- Eliminar tabla si existe (solo para desarrollo, comentar en producción)
-- DROP TABLE IF EXISTS confirmations;

-- Crear tabla con todas las columnas necesarias
CREATE TABLE IF NOT EXISTS confirmations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    message TEXT DEFAULT NULL COMMENT 'Saludo o mensaje para la cumpleañera',
    guests INT NOT NULL DEFAULT 0,
    details TEXT DEFAULT NULL,
    table_number INT DEFAULT NULL,
    family_json JSON DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Crear índices para mejorar el rendimiento
CREATE INDEX idx_name ON confirmations(name);
CREATE INDEX idx_created_at ON confirmations(created_at);

-- Verificar que la tabla se creó correctamente
SHOW TABLES;
DESCRIBE confirmations;
