<?php
// Paramètres de connexion à la base
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$base = "entreprise";

// Connexion à MySQL
$conn = mysqli_connect($serveur, $utilisateur, $motdepasse, $base);

// Vérification de la connexion
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
?>
