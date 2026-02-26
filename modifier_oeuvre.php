<?php

include 'connexion.php';

// Si l'id est présent dans l'URL, on récupère le marché
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($connexion, $_GET['id']);
    $query = "SELECT * FROM oeuvre WHERE idOeuvre = '$id'";
    $resultat = mysqli_query($connexion, $query);
    $marche = mysqli_fetch_assoc($resultat);
} else {
    header("Location: index.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'œuvre</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="fixed-top mb-3">
        <?php include ('menu.php'); ?>
    </div>
     <div class="container mt-5 pt-5">
        <h3 class="pt-3 mb-3 text-primary fw-bold">Modifier les informations de l'œuvre</h3>
        <div class="card shadow">
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" action="tr_modifier.php">
                    <input type="hidden" name="idOeuvre" value="<?php echo $marche['idOeuvre']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nom de l'œuvre</label>
                        <input type="text" name="nom_oeuvre" class="form-control" value="<?php echo $marche['nom_oeuvre']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" value="<?php echo $marche['description']; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Année</label>
                        <input type="text" name="annee" class="form-control" value="<?php echo $marche['annee']; ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Artiste</label>
                        <select class="form-control" name="idArtiste" required>
                    <option value="">-- Choisir un artiste --</option>
                    <?php
                    $resultArtistes = mysqli_query($connexion, "SELECT idArtiste, nom, prenom FROM artiste");
                    while ($artiste = mysqli_fetch_assoc($resultArtistes)) {
                        echo "<option value='{$artiste['idArtiste']}'>{$artiste['nom']} {$artiste['prenom']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Catégorie</label>
                <select class="form-control" name="idCategorie" required>
                    <option value="">-- Choisir une catégorie --</option>
                    <?php
                    $resultCategories = mysqli_query($connexion, "SELECT idCategorie, nomCategorie FROM categories");
                    while ($categorie = mysqli_fetch_assoc($resultCategories)) {
                        echo "<option value='{$categorie['idCategorie']}'>{$categorie['nomCategorie']}</option>";
                    }
                    ?>
                </select>
            </div>
            </div>

                    <button type="submit" name="modifier" class="btn btn-info w-100">Enregistrer les modifications</button>
                    <a href="index.php" class="btn btn-secondary w-100 mt-2">Annuler</a>
                </form>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>