<?php
include_once("creer_base.php");

// Paramètres de connexion
$serveur = "localhost";
$utilisateur = "root";
$motdepasse = "";
$base = "entreprise";

// Connexion à MySQL (sans choisir de base)
$conn = mysqli_connect($serveur, $utilisateur, $motdepasse);

// Vérification de la connexion
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Création automatique de la base et de la table
creerBase($conn, $base);
?>
