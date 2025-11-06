-- Script SQL per crear la base de dades i la taula de jocs
-- Executar aquest script a phpMyAdmin o des de la línia de comandes de MySQL

-- Crear la base de dades
CREATE DATABASE IF NOT EXISTS jocs_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Seleccionar la base de dades
USE jocs_db;

-- Crear la taula jocs
CREATE TABLE IF NOT EXISTS jocs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    plataforma VARCHAR(100) NOT NULL,
    any INT NOT NULL,
    genre VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir dades d'exemple (opcional)
INSERT INTO jocs (nom, plataforma, any, genre) VALUES
('The Legend of Zelda: Breath of the Wild', 'Nintendo Switch', 2017, 'Aventura'),
('God of War', 'PlayStation 4', 2018, 'Acció'),
('Minecraft', 'PC', 2011, 'Sandbox'),
('Red Dead Redemption 2', 'PlayStation 4', 2018, 'Acció-Aventura'),
('The Witcher 3: Wild Hunt', 'PC', 2015, 'RPG');
