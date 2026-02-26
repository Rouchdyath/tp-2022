
<?php
include 'connexion.php';

// Récupération sécurisée de l'ID passé en paramètre GET
$idOeuvre = (int) $_GET['id'];

echo "ID reçu : " . $idOeuvre; // Debug: Vérification de l'ID reçu
if ($idOeuvre > 0) {
    $requete = "DELETE FROM oeuvre WHERE idOeuvre = $idOeuvre";
    $execution = mysqli_query($connexion, $requete);

    if ($execution) {
        header("location: index.php?delete=1");
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($connexion);
    }
} else {
        echo "ID de l'œuvre invalide.";
}
?>
