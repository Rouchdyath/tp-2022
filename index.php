<?php
include "connexion.php";

// Récupérer tout les nom des villes 
$requete = "SELECT o.idOeuvre, o.nom_oeuvre, o.description, o.annee, o.idArtiste, o.idCategorie ,c.nomCategorie, a.nom
            FROM oeuvre o
            LEFT JOIN artiste a ON o.idArtiste = a.idArtiste
            LEFT JOIN categories c ON o.idCategorie = c.idCategorie
            ORDER BY o.annee ASC";

// Exécuter la requête
$execution = mysqli_query($connexion, $requete);

// Vérifier si la requête a échoué
if (!$execution) {
    die("Erreur dans la requête SQL : " . mysqli_error($connexion));
}

// Vérifier s'il y a des résultats
if (mysqli_num_rows($execution) == 0) {
    echo "<p>Aucune œuvre trouvée.</p>";
} else {
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des œuvres</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include ('menu.php'); ?>
    </div>
    <div class="container mt-5 pt-5">
        <h3 class="pt-3 mb-3 text-primary fw-bold">Liste de toutes les œuvres</h3>

        <!-- Alerte de succès pour suppression -->
        <?php if (isset($_GET['delete'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            Œuvre supprimée avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <table class="table table-bordered table-hover mt-4">
            <thead class="table-primary">
                <tr>
                   
                    <th>Oeuvre </th>
                    <th>Auteur</th>
                    <th>Année</th>
                    <th>Catégorie</th>
                    <th colspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($oeuvre= mysqli_fetch_assoc($execution)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($oeuvre['nom_oeuvre']); ?></td>
                    <td><?php echo htmlspecialchars($oeuvre['nom']); ?></td>
                    <td><?php echo htmlspecialchars($oeuvre['annee']); ?></td>
                    <td><?php echo htmlspecialchars($oeuvre['nomCategorie']); ?></td>
                  
                    
                    <td>
                        <a class="btn btn-warning btn-sm" href="modifier_oeuvre.php?id=<?php echo $oeuvre['idOeuvre']; ?>">
                            Modifier
                        </a>
                    </td>
                    <td>
                        <a class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de supprimer?')" href="supprimer_oeuvre.php?id=<?php echo $oeuvre['idOeuvre']; ?>">
                            Supprimer
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}
?>