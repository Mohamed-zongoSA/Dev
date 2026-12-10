<?php
// Fonction qui convertit un nom en majuscule
function nomEnMajuscule($nom)
{
    return strtoupper($nom);
}

// Fonction qui récupère la liste du personnel triée par ordre alphabétique des noms
function listePersonnelTriee($conn)
{
    $sql = "SELECT * FROM personnel ORDER BY nom ASC";
    $resultat = mysqli_query($conn, $sql);
    return $resultat;
}

// Fonction qui calcule le montant total des contributions
function montantTotal($conn)
{
    $sql = "SELECT SUM(montant) AS total FROM personnel";
    $resultat = mysqli_query($conn, $sql);
    $ligne = mysqli_fetch_assoc($resultat);

    // Si la table est vide, le total vaut 0
    if ($ligne['total'] == null) {
        return 0;
    }
    return $ligne['total'];
}
?>
