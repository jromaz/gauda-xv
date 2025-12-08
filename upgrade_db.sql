-- Script para actualizar la tabla confirmations
-- Agrega las columnas 'message' y 'family_json' que faltan

ALTER TABLE confirmations
ADD COLUMN message TEXT DEFAULT NULL COMMENT 'Saludo o mensaje para la cumpleañera' AFTER name,
ADD COLUMN family_json JSON DEFAULT NULL AFTER table_number;
