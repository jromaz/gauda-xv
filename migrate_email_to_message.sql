-- Script para actualizar la base de datos existente de email a message
-- IMPORTANTE: Ejecuta este script SOLO si ya tenías la base de datos creada con la columna email

USE guada;

-- Verificar la estructura actual
DESCRIBE confirmations;

-- Renombrar la columna email a message (si existe)
ALTER TABLE confirmations 
CHANGE COLUMN email message TEXT DEFAULT NULL COMMENT 'Saludo o mensaje para la cumpleañera';

-- Eliminar el índice de email si existe
DROP INDEX IF EXISTS idx_email ON confirmations;

-- Verificar los cambios
DESCRIBE confirmations;

SELECT 'Migración completada exitosamente!' AS status;
