<?php
include 'connexion.php';

if (isset($_POST['submit'])) {
    $nom_oeuvre = mysqli_real_escape_string($connexion, trim($_POST['nom_oeuvre']));
    $description = mysqli_real_escape_string($connexion, trim($_POST['description']));
    $annee       = (int) $_POST['annee'];
    $idArtiste  = (int) $_POST['idArtiste'];
    $idCategorie = (int) $_POST['idCategorie'];

    if (!empty($nom_oeuvre) && !empty($annee)) {
        $requete = "INSERT INTO oeuvre (nom_oeuvre, description, annee, idArtiste, idCategorie)
                    VALUES ('$nom_oeuvre', '$description', '$annee', $idArtiste, $idCategorie)";
        $execution = mysqli_query($connexion, $requete);

        if ($execution) {
            header("location: index.php");
        } else {
            echo "Erreur lors de l'insertion : " . mysqli_error($connexion);
        }
    } else {
        echo "Le nom de l'œuvre et l'année sont obligatoires.";
    }
} else {
    header("location: create.php");
}
?>