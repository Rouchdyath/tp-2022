<?php include 'connexion.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une œuvre</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include ('menu.php'); ?>
    </div>
    <div class="container mt-5 pt-5">
        <h4 class="pt-3 mb-3 text-primary fw-bold">Ajouter une nouvelle œuvre</h4>

        <!-- Alerte de succès -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Œuvre ajoutée avec succès.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Alerte d'erreur -->
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                Une erreur est survenue. Veuillez réessayer.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Formulaire d'ajout -->
        <form action="tr_create_oeuvre.php" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label fw-bold">Nom de l'œuvre</label>
                <input type="text" class="form-control" name="nom_oeuvre" placeholder="Ex : Œuvre de ..." required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <input type="text" class="form-control" name="description" placeholder="Ex : Description de l'œuvre" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Année</label>
                <input type="number" class="form-control" name="annee" placeholder="Ex : 1990" required>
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

            <button type="submit" class="btn btn-primary" name="submit">Ajouter l'œuvre</button>

        </form>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>     
</body>
</html>