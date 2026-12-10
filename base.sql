-- Création de la base de données
CREATE DATABASE IF NOT EXISTS entreprise;
USE entreprise;

-- Création de la table personnel
CREATE TABLE IF NOT EXISTS personnel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NOT NULL,
    password VARCHAR(50) NOT NULL,
    montant INT NOT NULL
);

-- Insertion de 10 lignes (noms en minuscule)
INSERT INTO personnel (nom, prenom, date_naissance, password, montant) VALUES
('zongo', 'Mohamed', '2000-05-12', 'pass01', 150000),
('ouedraogo', 'Awa', '1998-03-25', 'pass02', 200000),
('kabore', 'Issa', '1995-11-02', 'pass03', 175000),
('sawadogo', 'Fatimata', '1999-07-18', 'pass04', 120000),
('traore', 'Adama', '1997-01-30', 'pass05', 250000),
('compaore', 'Salif', '1996-09-14', 'pass06', 90000),
('ilboudo', 'Mariam', '2001-04-08', 'pass07', 130000),
('nikiema', 'Boukary', '1994-12-21', 'pass08', 300000),
('diallo', 'Aminata', '2002-06-05', 'pass09', 110000),
('bationo', 'Paul', '1993-08-27', 'pass10', 180000);
