
CREATE DATABASE IF NOT EXISTS veillehub;
USE veillehub;

-- Table formateurs
CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

-- Table sujets
CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    categorie ENUM('front', 'back', 'bdd', 'outils', 'soft_skills') NOT NULL,
    difficulte INT NOT NULL CHECK (difficulte BETWEEN 1 AND 3),
    description TEXT,
    date_creation DATE DEFAULT (CURRENT_DATE),
    formateur_id INT NOT NULL,
    FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE RESTRICT
);

-- Table apprenants
CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    classe VARCHAR(50) DEFAULT 'A1'
);

-- Table presentations
CREATE TABLE presentations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE NOT NULL,
    note DECIMAL(4,2) CHECK (note BETWEEN 0 AND 20),
    feedback TEXT,
    UNIQUE (apprenant_id, sujet_id),
    FOREIGN KEY (apprenant_id) REFERENCES apprenants(id) ON DELETE CASCADE,
    FOREIGN KEY (sujet_id) REFERENCES sujets(id) ON DELETE RESTRICT
);
