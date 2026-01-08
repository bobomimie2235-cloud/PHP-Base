<!-- MENU TP CLASSIQUE -->

<!-- <nav>
    <ul>
        <li><a href="index.php">Accueil</a></li>
        <li><a href="recettes.php">Recettes</a></li>
        <li><a href="astuces.php">Astuces</a></li>
        <li><a href="apropos.php">À propos</a></li>
    </ul>
</nav>
<hr> -->


<!-- BONUS 5 : Système de navigation active -->

<?php
$pageCourante = basename($_SERVER['PHP_SELF']);
?>

<nav>
    <ul>
        <li>
            <a href="index.php"
                class="<?= ($pageCourante === 'index.php') ? 'active' : '' ?>">
                Accueil
            </a>
        </li>

        <li>
            <a href="recettes.php"
                class="<?= ($pageCourante === 'recettes.php') ? 'active' : '' ?>">
                Recettes
            </a>
        </li>

        <li>
            <a href="astuces.php"
                class="<?= ($pageCourante === 'astuces.php') ? 'active' : '' ?>">
                Astuces
            </a>
        </li>

        <li>
            <a href="apropos.php"
                class="<?= ($pageCourante === 'apropos.php') ? 'active' : '' ?>">
                À propos
            </a>
        </li>
    </ul>
</nav>