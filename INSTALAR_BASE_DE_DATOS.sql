-- ====================================================================
-- INSTALACIÓN COMPLETA DE BASE DE DATOS PARA GAUDA XV
-- ====================================================================
-- INSTRUCCIONES:
-- 1. Abrí phpMyAdmin en http://localhost/phpmyadmin
-- 2. Hacé clic en la pestaña "SQL" arriba
-- 3. Copiá y pegá TODO este archivo
-- 4. Hacé clic en "Continuar" para ejecutar
-- ====================================================================

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS guada CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Seleccionar la base de datos
USE guada;

-- Eliminar la tabla si ya existe (para empezar limpio)
-- ADVERTENCIA: Esto borrará todos los datos existentes
DROP TABLE IF EXISTS confirmations;

-- Crear la tabla con TODAS las columnas necesarias
CREATE TABLE confirmations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL COMMENT 'Nombre completo de quien confirma',
    message TEXT DEFAULT NULL COMMENT 'Saludo o mensaje para Guadalupe',
    guests INT NOT NULL DEFAULT 0 COMMENT 'Cantidad de acompañantes (sin contar al titular)',
    details TEXT DEFAULT NULL COMMENT 'Alergias, celíaco, etc.',
    table_number INT DEFAULT NULL COMMENT 'Número de mesa asignado',
    family_json JSON DEFAULT NULL COMMENT 'Datos de la familia en formato JSON',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Fecha y hora de confirmación'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Crear índices para mejorar el rendimiento
CREATE INDEX idx_name ON confirmations(name);
CREATE INDEX idx_created_at ON confirmations(created_at);

-- ====================================================================
-- VERIFICACIÓN: Ver la estructura de la tabla creada
-- ====================================================================
DESCRIBE confirmations;

-- Mostrar mensaje de éxito
SELECT '✅ Base de datos instalada correctamente!' AS Estado,
       'Ahora podés probar el formulario de confirmación' AS Mensaje;
