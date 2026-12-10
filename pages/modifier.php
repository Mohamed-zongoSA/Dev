<?php
include("connexion.php");

// Récupération de l'id envoyé dans l'URL
$id = (int) $_GET['id'];

// Récupération des valeurs de l'employé
$sql = "SELECT * FROM personnel WHERE id = $id";
$resultat = mysqli_query($conn, $sql);
$ligne = mysqli_fetch_assoc($resultat);

// Si l'employé n'existe pas
if (!$ligne) {
    echo "<p>Employé introuvable.</p>";
} else {
?>

<h2>MODIFIER UN EMPLOYE</h2>

<!-- Formulaire pré-rempli avec les valeurs de l'employé -->
<form action="mettre_a_jour.php" method="post">
    <input type="hidden" name="id" value="<?php echo $ligne['id']; ?>">
    <table class="formulaire">
        <tr>
            <td>Nom :</td>
            <td><input type="text" name="nom" value="<?php echo $ligne['nom']; ?>" required></td>
        </tr>
        <tr>
            <td>Prénom(s) :</td>
            <td><input type="text" name="prenom" value="<?php echo $ligne['prenom']; ?>" required></td>
        </tr>
        <tr>
            <td>Date de naissance :</td>
            <td><input type="date" name="date_naissance" value="<?php echo $ligne['date_naissance']; ?>" required></td>
        </tr>
        <tr>
            <td>Password :</td>
            <td><input type="text" name="password" value="<?php echo $ligne['password']; ?>" required></td>
        </tr>
        <tr>
            <td>Montant Contribution :</td>
            <td><input type="number" name="montant" min="0" value="<?php echo $ligne['montant']; ?>" required></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="MIS A JOUR"></td>
        </tr>
    </table>
</form>

<?php
}
mysqli_close($conn);
?>
