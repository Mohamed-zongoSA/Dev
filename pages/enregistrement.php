<?php
// Connexion et fonctions
include("connexion.php");
include("fonctions.php");
?>

<!-- Menu 2 : formulaire d'enregistrement -->
<h2>ENREGISTREMENT PERSONNEL</h2>

<!-- autocomplete="off" : le navigateur ne remplit pas les champs automatiquement -->
<form action="ajouter.php" method="post" autocomplete="off">
    <table class="formulaire">
        <tr>
            <td>Saisir votre nom :</td>
            <td><input type="text" name="nom" required></td>
        </tr>
        <tr>
            <td>Saisir votre Prénom(s) :</td>
            <td><input type="text" name="prenom" required></td>
        </tr>
        <tr>
            <td>Date de naissance :</td>
            <td><input type="date" name="date_naissance" required></td>
        </tr>
        <tr>
            <td>Saisir votre Password :</td>
            <td><input type="password" name="password" autocomplete="new-password" required></td>
        </tr>
        <tr>
            <td>Saisir Montant Contribution :</td>
            <td><input type="number" name="montant" min="0" required></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" value="Soumettre"></td>
        </tr>
    </table>
</form>

<!-- Tableau des données -->
<h2>DONNEES PERSONNEL DE L'ENTREPRISE</h2>

<table class="liste">
    <tr>
        <th>N°</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Date de Naissance</th>
        <th>Password</th>
        <th>Mt Rémunéré</th>
        <th colspan="2">ACTION</th>
    </tr>
    <?php
    // Liste triée par ordre alphabétique
    $resultat = listePersonnelTriee($conn);
    $numero = 1;

    // Affichage de chaque ligne
    while ($ligne = mysqli_fetch_assoc($resultat)) {
        echo "<tr>";
        echo "<td>" . $numero . "</td>";
        echo "<td>" . nomEnMajuscule($ligne['nom']) . "</td>";
        echo "<td>" . $ligne['prenom'] . "</td>";
        echo "<td>" . $ligne['date_naissance'] . "</td>";
        echo "<td>" . $ligne['password'] . "</td>";
        echo "<td>" . $ligne['montant'] . "</td>";
        echo "<td><a href='index.php?page=modifier&id=" . $ligne['id'] . "'>MODIFIER</a></td>";
        echo "<td><a href='supprimer.php?id=" . $ligne['id'] . "' onclick=\"return confirm('Voulez-vous supprimer ?');\">SUPPRIMER</a></td>";
        echo "</tr>";
        $numero++;
    }
    ?>
</table>

<!-- Montant total calculé par une fonction -->
<p class="total">
    Le montant total des rémunérations s'élève à <b><?php echo montantTotal($conn); ?></b> FCFA
</p>

<?php
// Fermeture de la connexion
mysqli_close($conn);
?>
