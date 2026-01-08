<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <?php
    include_once 'includes/header.php';
    include_once 'includes/menu.php';
    require_once 'data/recettes.php';
    ?>

    <div class="container">
        <h2>Bienvenue aux Palais des Délices</h2>
        <p>
            Les Délices Maison est un site proposant des recettes simples et gourmandes.
            Vous y trouverez des idées de plats, des desserts et des astuces de cuisine.
        </p>
    </div>

    <div class="banniere">
        <img src="images/Banniere-Nautilus-1.png" id="banniereImage" alt="Cette image est indisponible">
    </div>

    <?php
    $indexAleatoire = rand(0, count($recettes) - 1);
    $recetteAleatoire = $recettes[$indexAleatoire];
    ?>

    <!-- BONUS 3 - Affichage d'une recette aléatoire -->
    <div class="container">
        <h2>Recette du jour</h2>

        <div class="recette">
            <?php if (!empty($recetteAleatoire['images'])) { ?>
                <img
                    src="images/recettes/<?= $recetteAleatoire['images']; ?>"
                    alt="Illustration de <?php echo $recetteAleatoire['titre']; ?>"
                    class="recette-image">
            <?php } ?>

            <div class="recette-contenu">
                <h3><?php echo $recetteAleatoire['titre']; ?></h3>
                <p><strong>Temps :</strong> <?php echo $recetteAleatoire['temps']; ?></p>
                <p><strong>Difficulté :</strong> <?php echo $recetteAleatoire['difficulte']; ?></p>
                <a href="recettes.php?categorie=<?php echo $recetteAleatoire['categorie']; ?>">
                    Voir toutes les recettes <?php echo strtolower($recetteAleatoire['categorie']); ?>s
                </a>
            </div>
        </div>
    </div>

    <footer>
        <?php include_once 'includes/footer.php'; ?>
    </footer>

</body>
</html>