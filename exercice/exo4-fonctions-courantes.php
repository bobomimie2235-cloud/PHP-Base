<?php

// PARTIE 1 : Fonctions sur les chaines de caractères

echo "<p style='color: red'>PARTIE 1 : Fonctions sur les chaines de caractères</p>";

// EXO 1.1 : Longueur d'une chaine

echo "<p style='color: blue'>EXO 1.1 : Longueur d'une chaine</p>";

$texte = "Le soleil est une étoile";

echo "dans cette chaine de caractère : $texte. Il y a " . strlen($texte) . " caractères.";

// EXO 1.2 : Mise en majuscule et minuscule
echo "<p style='color: blue'>EXO 1.2 : Mise en majuscule et minuscule</p>";

echo strtoupper($texte);
echo "<br>";
echo strtolower($texte);

// EXO 1.3 Rechercher un mot
echo "<p style='color: blue'>EXO 1.3 Rechercher un mot</p>";

$phrase = "cette phrase sert pour l'exercice 1.3 et je recherche ce mot en particulier qui est caché dedans.";

$motCherche = "mot";

$position = strpos($phrase, $motCherche);

if ($position === false) {
    echo "La chaîne : $motCherche - ne se trouve pas dans la chaine : $phrase";
} else {
    echo "La chaine : $motCherche - a été trouvée dans la chaine : $phrase - et se trouve à la position $position";
};

echo "<br>";
echo "<br>";
$motCherche = "trésor";
$position = strpos($phrase, $motCherche);

if ($position === false) {
    echo "La chaîne : $motCherche - ne se trouve pas dans la chaine : $phrase";
} else {
    echo "La chaine : $motCherche - a été trouvée dans la chaine : $phrase - et se trouve à la position $position";
};

// EXO 1.4 : Remplacer un mot
echo "<p style='color: blue'>EXO 1.4 : Remplacer un mot</p>";

$phrase = "la vie est difficile quand on a beaucoup d'amis";

echo $phrase;
echo "<br>";

$phrase = str_replace("difficile", "facile", $phrase);

echo $phrase;

// PARTIE 2 : Fonctions sur les nombres
echo "<p style='color: red'>PARTIE 2 : Fonctions sur les nombres</p>";
// EXO 2.1 : Arrondi d'un nombre
echo "<p style='color: blue'>EXO 2.1 : Arrondi d'un nombre</p>";

$nombre = "3.14181";

echo $nombre;
echo "<br>";
echo "arrondi mathématique : " . round($nombre);
echo "<br>";
echo "arrondi inferieur : " . floor($nombre);
echo "<br>";
echo "arrondi superieur : " . ceil($nombre);

// EXO 2.2 : Nombre aléatoire
echo "<p style='color: blue'>EXO 2.2 : Nombre aléatoire</p>";

echo rand(1, 100);

// EXO 2.3 Formater un prix
echo "<p style='color: blue'>EXO 2.3 Formater un prix</p>";

$prix = 1415.456;

echo "Prix de départ : $prix suivi du prix formaté : " . number_format($prix, 2, ",", " ") . " €";

// PARTIE 3 : Fonctions sur les booléens
echo "<p style='color: red'>PARTIE 3 : Fonctions sur les booléens</p>";
// EXO 3.1 : Tester une variable vide
echo "<p style='color: blue'>EXO 3.1 : Tester une variable vide</p>";

$valeur = 0;

if(empty($valeur)) {
    echo "La variable $valeur est vide";
};

// EXO 3.2 : Tester si une variable existe
echo "<p style='color: blue'>EXO 3.2 : Tester si une variable existe</p>";

if (isset($nom)) {
    echo "La variable existe";
} else {
    echo "La variable n'existe pas";
};

// EXO 3.3 : Forcer un type booléen
echo "<p style='color: blue'>EXO 3.3 : Forcer un type booléen</p>";

$valeur1 = "chaine";
$valeur2 = "";
$valeur3 = 0;
$valeur4 = 2;

$resultat1 = (bool) $valeur1;
echo "la valeur 1 : $valeur1 - a pour résultat : ";
var_dump($resultat1);
echo "<br>";
$resultat2 = boolval($valeur2);
echo "la valeur 2 : $valeur2 - a pour résultat : ";
var_dump($resultat2);
echo "<br>";
$resultat3 = boolval($valeur3);
echo "la valeur 3 : $valeur3 - a pour résultat : ";
var_dump($resultat3);
echo "<br>";
$resultat4 = boolval($valeur4);
echo "la valeur 4 : $valeur4 - a pour résultat : ";
var_dump($resultat4);

// PARTIE 4 : Fonctions sur les tableaux
echo "<p style='color: red'>PARTIE 4 : Fonctions sur les tableaux</p>";
// EXO 4.1 : Compter les éléments
echo "<p style='color: blue'>EXO 4.1 : Compter les éléments</p>";

$tableau = ["julien", "emilie", "alicia", "louna", "mauricette"];

foreach ($tableau as $table) {
    echo "$table ";
};
echo "<br>";
echo "il y a " . count($tableau) . " éléments dans le tableau";

// EXO 4.2 : Ajouter et supprimer
echo "<p style='color: blue'>EXO 4.2 : Ajouter et supprimer</p>";

echo "ajouter le prénom paulette au tableau : ";
echo "<br>";

array_push($tableau, "paulette");

foreach ($tableau as $table) {
    echo "$table ";
};
echo "<br>";
echo "supprimer le dernier élément du tableau : ";
echo "<br>";

array_pop($tableau);

foreach ($tableau as $table) {
    echo "$table ";
};
echo "<br>";


// EXO 4.3 : Trier un tableau
echo "<p style='color: blue'>EXO 4.3 : Trier un tableau</p>";

echo "trier le tableau dans l'ordre alphabétique";
echo "<br>";

sort($tableau);

echo "affichage avecprint_r : ";
echo "<br>";
echo "<br>";

print_r($tableau);

echo "<br>";
echo "<br>";
echo "affichage dans balise pre : ";
echo "<br>";

echo "<pre>";
print_r($tableau);
echo "</pre>";

echo "<br>";


// EXO 4.4 : Rechercher dans un tableau
echo "<p style='color: blue'>EXO 4.4 : Rechercher dans un tableau</p>";

if(in_array("marie", $tableau)) {
    echo "marie a été trouvée dans le tableau";
} else {
    echo "marie n'a pas été trouvée dans le tableau";
};

echo "<br>";

if(in_array("louna", $tableau)) {
    echo "louna a été trouvée dans le tableau";
} else {
    echo "louna n'a pas été trouvée dans le tableau";
};

// PARTIE
echo "<p style='color: red'>Titre</p>";
// EXO 1
echo "<p style='color: blue'>Exo 1.1 : </p>";
echo "<br>";
?>