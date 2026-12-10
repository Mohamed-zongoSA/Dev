<?php
include("connexion.php");

// Récupération de l'id à supprimer
$id = (int) $_GET['id'];

// Suppression de l'employé
$sql = "DELETE FROM personnel WHERE id = $id";
mysqli_query($conn, $sql);

mysqli_close($conn);

// Retour à la page d'enregistrement
header("Location: index.php?page=enregistrement");
exit();
?>
