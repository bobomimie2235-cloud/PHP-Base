<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recettes</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <?php
    include 'includes/header.php';
    include 'includes/menu.php';
    require_once 'data/recettes.php';
    require_once 'fonctions/utils.php';

    // BONUS 4 – Gestion d’un ID invalide

    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];

        if (!isset($recettes[$id])) {
            echo '<h2>Recette introuvable</h2>';
            echo '<a href="recettes.php">← Retour aux recettes</a>';
            exit;
        }
    }

    // Bonus 2 – Filtres par catégorie via URL ($_GET)

    $categorieFiltre = null;

    if (isset($_GET['categorie'])) {
        $categorieFiltre = $_GET['categorie'];
    }

    // BONUS 7 – Tri par difficulté
    $triDifficulte = null;
    if (isset($_GET['tri'])) {
        $triDifficulte = $_GET['tri'];
    }

    // Tableau de correspondance des difficultés
    $difficulteOrdre = [
        'Facile' => 1,
        'Moyen' => 2,
        'Difficile' => 3
    ];

    // Trier le tableau si nécessaire
    if ($triDifficulte !== null) {
        /** @var array $recettes */
        usort($recettes, function ($a, $b) use ($difficulteOrdre, $triDifficulte) {
            $valA = $difficulteOrdre[$a['difficulte']];
            $valB = $difficulteOrdre[$b['difficulte']];
            return $triDifficulte === 'asc' ? $valA - $valB : $valB - $valA;
        });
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

        <!-- Organisation par difficulté -->
        <div class="filtres-tri" style="margin-bottom:20px;">
            <strong>Trier par difficulté :</strong>
            <a href="recettes.php?tri=asc<?php echo $categorieFiltre ? '&categorie=' . $categorieFiltre : ''; ?>">Facile → Difficile</a> |
            <a href="recettes.php?tri=desc<?php echo $categorieFiltre ? '&categorie=' . $categorieFiltre : ''; ?>">Difficile → Facile</a>
        </div>

        <?php
        $categorie = null;

        /** @var array $recettes */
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

                    <!-- BONUS 6 – Temps converti en minutes -->
                    <p>
                        <strong>Temps :</strong> <?php echo $recette['temps']; ?>
                        (<?php echo tempsEnMinutes($recette['temps']); ?> minutes)
                    </p>

                    <p><strong>Difficulté :</strong> <?php echo $recette['difficulte']; ?></p>

                    <p><strong>Ingrédients :</strong></p>
                    <ul>
                        <?php foreach ($recette['ingredients'] as $ingredient): ?>
                            <li><?php echo $ingredient; ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- Lien vers la page détail si nécessaire -->
                    <p><a href="recette.php?id=<?php echo array_search($recette, $recettes); ?>">Voir la recette</a></p>
                </div>
            </div>
        <?php } // fin foreach 
        ?>
    </div>

<!-- BONUS 8 : compter recettes -->

<?php
// Nombre total de recettes
$totalRecettes = count($recettes);

// Nombre de recettes par difficulté
$recettesParDifficulte = [
    'Facile' => 0,
    'Moyen' => 0,
    'Difficile' => 0
];

// Temps total pour calculer la moyenne
$totalMinutes = 0;

foreach ($recettes as $recette) {
    // Compter la difficulté
    $recettesParDifficulte[$recette['difficulte']]++;
    
    // Ajouter le temps converti en minutes
    $totalMinutes += tempsEnMinutes($recette['temps']);
}

// Temps moyen arrondi
$tempsMoyen = round($totalMinutes / $totalRecettes);
?>

<div class="stats-recettes" style="margin-top:30px; padding:15px; background-color:#f4f4f4; border-radius:8px;">
    <h3>Statistiques des recettes</h3>
    <p><strong>Nombre total de recettes :</strong> <?php echo $totalRecettes; ?></p>
    <p><strong>Nombre de recettes par difficulté :</strong></p>
    <ul>
        <li>Facile : <?php echo $recettesParDifficulte['Facile']; ?></li>
        <li>Moyen : <?php echo $recettesParDifficulte['Moyen']; ?></li>
        <li>Difficile : <?php echo $recettesParDifficulte['Difficile']; ?></li>
    </ul>
    <p><strong>Temps moyen de préparation :</strong> <?php echo $tempsMoyen; ?> minutes</p>
</div>


    <!-- FOOTER -->
    <footer>
        <?php include_once 'includes/footer.php'; ?>
    </footer>

</body>

</html>