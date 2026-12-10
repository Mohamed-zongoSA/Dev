<?php
include("connexion.php");

// Récupération des données du formulaire de modification
$id = (int) $_POST['id'];
$nom = mysqli_real_escape_string($conn, $_POST['nom']);
$prenom = mysqli_real_escape_string($conn, $_POST['prenom']);
$date_naissance = mysqli_real_escape_string($conn, $_POST['date_naissance']);
$password = mysqli_real_escape_string($conn, $_POST['password']);
$montant = (int) $_POST['montant'];

// Le nom reste en minuscule dans la base
$nom = strtolower($nom);

// Mise à jour de l'employé
$sql = "UPDATE personnel SET nom = '$nom', prenom = '$prenom', date_naissance = '$date_naissance',
        password = '$password', montant = $montant WHERE id = $id";
mysqli_query($conn, $sql);

mysqli_close($conn);

// Retour à la page d'enregistrement
header("Location: index.php?page=enregistrement");
exit();
?>
