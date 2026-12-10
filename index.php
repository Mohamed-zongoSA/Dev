<?php
// Récupération de la page demandée (accueil par défaut)
if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = "accueil";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion du personnel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("header.php"); ?>

<div id="conteneur">
    <?php include("menu.php"); ?>

    <!-- Corps (partie centrale) -->
    <div id="corps">
        <?php
        // Inclusion de la page selon le menu choisi
        if ($page == "accueil") {
            include("pages/accueil.php");
        } elseif ($page == "enregistrement") {
            include("pages/enregistrement.php");
        } elseif ($page == "modifier") {
            include("pages/modifier.php");
        } elseif ($page == "apropos") {
            include("pages/apropos.php");
        } elseif ($page == "contact") {
            include("pages/contact.php");
        } else {
            echo "<p>Page introuvable.</p>";
        }
        ?>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
