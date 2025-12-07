CREATE DATABASE guada;

USE guada;

CREATE TABLE rsvps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    guests INT NOT NULL CHECK (guests >= 1 AND guests <= 4),
    details TEXT,
    table_number INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);