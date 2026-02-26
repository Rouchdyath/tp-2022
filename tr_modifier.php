
<?php
include 'connexion.php';


if (isset($_POST['modifier'])) {
    $id = $_POST['idOeuvre'];
    $nom = mysqli_real_escape_string($connexion, $_POST['nom_oeuvre']);
    $description = mysqli_real_escape_string($connexion, $_POST['description']);
    $annee = $_POST['annee'];
    $idArtiste = $_POST['idArtiste'];
    $idCategorie = $_POST['idCategorie'];

    
    
    
        $sql = "UPDATE oeuvre SET nom_oeuvre='$nom', description='$description', annee='$annee', idArtiste='$idArtiste', idCategorie='$idCategorie' WHERE idOeuvre=$id";
    } else {
        // Mise à jour sans changer l'image existante
        $sql = "UPDATE oeuvre SET nom_oeuvre='$nom', description='$description', annee='$annee', idArtiste='$idArtiste', idCategorie='$idCategorie' WHERE idOeuvre=$id";
    }

    if (mysqli_query($connexion, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>
