<?php
// Fonction qui crée la base, la table et insère 10 lignes à la création
function creerBase($conn, $base)
{
    // Création de la base de données
    mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $base");

    // Sélection de la base
    mysqli_select_db($conn, $base);

    // On vérifie si la table personnel existe déjà
    $resultat = mysqli_query($conn, "SHOW TABLES LIKE 'personnel'");

    // Si la table existe déjà, on ne fait rien de plus
    if (mysqli_num_rows($resultat) > 0) {
        return;
    }

    // Création de la table personnel
    $sql = "CREATE TABLE personnel (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nom VARCHAR(50) NOT NULL,
                prenom VARCHAR(100) NOT NULL,
                date_naissance DATE NOT NULL,
                password VARCHAR(50) NOT NULL,
                montant INT NOT NULL
            )";
    mysqli_query($conn, $sql);

    // Insertion de 10 lignes une seule fois (noms en minuscule)
    $sql = "INSERT INTO personnel (nom, prenom, date_naissance, password, montant) VALUES
            ('zongo', 'Mohamed', '2000-05-12', 'pass01', 150000),
            ('ouedraogo', 'Awa', '1998-03-25', 'pass02', 200000),
            ('kabore', 'Issa', '1995-11-02', 'pass03', 175000),
            ('sawadogo', 'Fatimata', '1999-07-18', 'pass04', 120000),
            ('traore', 'Adama', '1997-01-30', 'pass05', 250000),
            ('compaore', 'Salif', '1996-09-14', 'pass06', 90000),
            ('ilboudo', 'Mariam', '2001-04-08', 'pass07', 130000),
            ('nikiema', 'Boukary', '1994-12-21', 'pass08', 300000),
            ('diallo', 'Aminata', '2002-06-05', 'pass09', 110000),
            ('bationo', 'Paul', '1993-08-27', 'pass10', 180000)";
    mysqli_query($conn, $sql);
}
?>
