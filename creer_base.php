<?php
// Fonction qui crée la base, la table et insère une ligne à la création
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

    // Insertion d'une seule ligne (nom en minuscule)
    $sql = "INSERT INTO personnel (nom, prenom, date_naissance, password, montant)
            VALUES ('zongo', 'Mohamed', '2000-05-12', 'pass01', 150000)";
    mysqli_query($conn, $sql);
}
?>
