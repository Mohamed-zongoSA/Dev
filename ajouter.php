<?php
include("connexion.php");

// Récupération des données du formulaire
$nom = mysqli_real_escape_string($conn, $_POST['nom']);
$prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
$date_naissance = mysqli_real_escape_string($conn, $_POST['date_naissance']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$montant = (int) $_POST['montant'];

// Le nom est enregistré en minuscule
$nom = strtolower($nom);

// Insertion dans la table
$sql = "INSERT INTO personnel (nom, prenom, date_naissance, password, montant)
        VALUES ('$nom', '$prenom', '$date_naissance', '$password', $montant)";
mysqli_query($conn, $sql);

mysqli_close($conn);

// Retour à la page d'enregistrement
header("Location: index.php?page=enregistrement");
exit();
?>
