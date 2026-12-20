DROP DATABASE IF EXISTS minilab; -- repartir de zéro à chaque essai
CREATE DATABASE minilab CHARACTER SET utf8mb4;
USE minilab;
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    categorie ENUM('epicerie', 'boissons', 'frais', 'hygiene') NOT NULL,
    prix DECIMAL(10,2) NOT NULL CHECK (prix > 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produits (nom, categorie, prix, stock) VALUES
('Thé vert', 'epicerie', 18.50, 12),
('Sucre', 'epicerie', 15.00, 20),
('Farine', 'epicerie', 10.00, 0),
('Eau minérale', 'boissons', 6.00, 30),
('Jus orange', 'boissons', 12.50, 0),
('Soda', 'boissons', 9.00, 15),
('Lait frais', 'frais', 8.00, 10),
('Yaourt', 'frais', 3.50, 0),
('Savon', 'hygiene', 7.00, 25),
('Shampooing', 'hygiene', 22.00, 8);