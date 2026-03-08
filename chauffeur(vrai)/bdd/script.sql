CREATE DATABASE ctv;

USE ctv;

CREATE TABLE chauffeur (
    ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    Prenom VARCHAR(50) NOT NULL,
    Age INT,
    Experience INT DEFAULT 0,
    Disponibilite BOOLEAN DEFAULT TRUE
);

CREATE TABLE vehicule (
    ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    model VARCHAR (50) NOT NULL,
    immatriculation VARCHAR (50) NOT NULL UNIQUE,
    couleur VARCHAR (50) NOT NULL,
    nbplace INT,
);

CREATE TABLE utilisateur(
    ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Nom VARCHAR(50) NOT NULL,
    Prenom VARCHAR(50) NOT NULL,
    Email VARCHAR(50) UNIQUE NOT NULL,
    Passwrd VARCHAR(25) NOT NULL
);

INSERT INTO vehicule (model, immatriculation, couleur, nbplace) 
VALUES
('Peugeot 208', 'AB-123-CD', 'Rouge', 5),
('Renault Clio', 'BC-234-DE', 'Bleu', 5),
('Tesla Model 3', 'CD-345-EF', 'Noir', 5),
('Citroën C3', 'DE-456-FG', 'Blanc', 4),
('Volkswagen Golf', 'EF-567-GH', 'Gris', 5);