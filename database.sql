-- Créer la base de données
CREATE DATABASE IF NOT EXISTS gestion_taches;

-- Utiliser cette base
USE gestion_taches;

-- Créer la table principale
CREATE TABLE taches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    description TEXT,
    statut ENUM('en_attente', 'en_cours', 'terminee') DEFAULT 'en_attente',
    priorite ENUM('basse', 'moyenne', 'haute') DEFAULT 'moyenne',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_echeance DATE
);

-- Quelques données de test
INSERT INTO taches (titre, description, statut, priorite, date_echeance) VALUES
('Faire les courses', 'Acheter fruits et légumes', 'en_attente', 'basse', '2025-05-20'),
('Réviser PHP', 'Relire les requêtes préparées', 'en_cours', 'haute', '2025-05-15'),
('Rendre le projet', 'Compresser et envoyer le dossier', 'en_attente', 'haute', '2025-06-01');