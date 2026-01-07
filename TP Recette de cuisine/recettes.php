<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recettes</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<?php
include 'includes/header.php';
include 'includes/menu.php';
require_once 'data/recettes.php';
?>

<!-- Bonus 2 – Filtres par catégorie via URL ($_GET) -->

<?php
$categorieFiltre = null;

if (isset($_GET['categorie'])) {
    $categorieFiltre = $_GET['categorie'];
}
?>

<!-- TITRE -->

<div class="container">
    <h2>Nos recettes</h2>

<!-- Bonus 1 – Ajout d’un système de catégories de recettes -->

<div class="filtres">
    <a href="recettes.php">Toutes</a>
    <a href="recettes.php?categorie=Plat">Plats</a>
    <a href="recettes.php?categorie=Dessert">Desserts</a>
    <a href="recettes.php?categorie=Entrée">Entrées</a>
</div>

    <?php
    $categorie = null;

    foreach ($recettes as $recette) {
        // Filtre des catégories
        if ($categorieFiltre !== null && $recette['categorie'] !== $categorieFiltre) {
        continue;
    }

        // Organisation des recettes par catégories
        if ($categorie !== $recette['categorie']) {
            $categorie = $recette['categorie'];
            echo "<h2 class='categorie-titre'>" . $categorie . "</h2>";
        }
    ?>
        <!-- VIGNETTE RECETTE -->
        <div class="recette">
            <?php if (!empty($recette['images'])) { ?>
                <img
                    src="images/recettes/<?php echo $recette['images']; ?>"
                    alt="Illustration de <?php echo $recette['titre']; ?>"
                    class="recette-image">
            <?php } ?>

            <div class="recette-contenu">
                <h3><?php echo $recette['titre']; ?></h3>
                <p><strong>Temps :</strong> <?php echo $recette['temps']; ?></p>
                <p><strong>Difficulté :</strong> <?php echo $recette['difficulte']; ?></p>

                <p><strong>Ingrédients :</strong></p>
                <ul>
                    <?php foreach ($recette['ingredients'] as $ingredient) { ?>
                        <li><?php echo $ingredient; ?></li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    <?php } ?>
</div>

<!-- // BONUS 4 – Gestion d’un ID invalide -->

<?php

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    if (!isset($recettes[$id])) {
        echo '<div class="container">';
        echo '<h2>Recette introuvable</h2>';
        echo '<p>Cette recette n\'existe pas ou a été supprimée.</p>';
        echo '<a href="recettes.php">← Retour aux recettes</a>';
        echo '</div>';
        include_once 'includes/footer.php';
        exit;
    }
}
?>

<!-- FOOTER -->

<footer>
    <?php
    include_once 'includes/footer.php';
    ?>
</footer>