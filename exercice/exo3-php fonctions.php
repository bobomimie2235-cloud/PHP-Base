<?php

// PARTIE 1 : Fonctions sans paramètres

echo "<p style='color: red'>PARTIE 1 : Fonctions sans paramètres</p>";

// EXO 1.1 : Message simple

echo "<p style='color: blue'>exo 1.1 : Message Simple</p>";

function saluer() {
    echo "Bonjour et bienvenue";
};

saluer ();
echo "<br>";
saluer ();
echo "<br>";

// EXO 1.2 : Ligne séparative

echo "<p style='color: blue'>exo 1.2 : Ligne séparative</p>";

function ligne() {
    echo "<br>";
    echo"--------------------------";
    echo "<br>";
};

echo "texte du dessus";
ligne ();
echo "texte du dessous";

echo "<br>";

// PARTIE 2 : Fonctions avec paramètres

echo "<p style='color: red'>PARTIE 2 : Fonctions avec paramètres</p>";

// EXO 2.1 : Bonjour personnalisé

echo "<p style='color: blue'>exo 2.1 : Bonjour personnalisé</p>";

function direBonjour ($prenom) {
    echo "Bonjour, $prenom";
};

direBonjour ("Julien");
echo "<br>";
direBonjour ("Emilie");
echo "<br>";
direBonjour ("Alicia");
echo "<br>";

// EXO 2.2 : Multiplication
echo "<p style='color: blue'>exo 2.2 : Multiplication</p>";

function multiplier($a, $b) {
    $somme = $a * $b;
    echo "Le produit de $a et $b est : $somme";
};

multiplier(3, 4);

// PARTIE 3 : Fonctions avec valeur de retour
echo "<p style='color: red'>PARTIE 3 : Fonctions avec valeur de retour</p>";
// EXO 3.1 : Calcul du carré
echo "<p style='color: blue'>EXO 3.1 : Calcul du carré</p>";

function carre($nombre) {
    $somme = $nombre * $nombre;
    echo "Le carré du nombre $nombre est $somme";
};

carre(56);

// EXO 3.2 : Année de Naissance
echo "<p style='color: blue'>EXO 3.2 : Année de Naissance</p>";

function anneeNaissance($age) {
    $annee = 2025 - $age;
    echo "Si ton âge est $age alors ton année de naissance est $annee";
};

anneeNaissance(40);

// PARTIE 4 : Fonctions conditionnelles
echo "<p style='color: red'>PARTIE 4 : Fonctions conditionnelles</p>";
// EXO 4.1 : Majeur ou mineur
echo "<p style='color: blue'>EXO 4.1 : Majeur ou mineur</p>";

function estMajeur($age) {
    if($age < 18) {
        echo "vous avez $age, vous êtes mineur";
    } else {
        echo "vous avez $age, vous êtes majeur";
    }
};

estMajeur(16);
echo "<br>";
estMajeur(18);

// EXO 4.2 : Nombre pair
echo "<p style='color: blue'>EXO 4.2 : Nombre pair</p>";

function estPair($nombre) {
    if($nombre % 2 === 0) {
        echo "Le nombre $nombre est pair";
    } else {
        echo "Le nombre $nombre est impair";
    }
};

estPair(4);
echo "<br>";
estPair(7);

// PARTIE 5 : Exercices d'application
echo "<p style='color: red'>PARTIE 5 : Exercices d'application</p>";
// EXO 5.1 : Générateur de phrase complète
echo "<p style='color: blue'>EXO 5.1 : Générateur de phrase complète</p>";

function presentation($prenom, $nom, $age) {
    echo "Je m'appelle $prenom $nom et j'ai $age ans";
};

presentation("julien", "Bonnier", "40");

// EXO 5.2 : Calculatrice simple
echo "<p style='color: blue'>EXO 5.2 : Calculatrice simple</p>";

function calculer($a, $b, $operation) {
    // $operation = "+", "-", "*", "/";

if ($operation == "+") {
    $somme = $a + $b;
} elseif ($operation == "-") {
    $somme = $a - $b;
} elseif ($operation == "/") {
    $somme = $a / $b;
} else {
    $somme = $a * $b;
}

    echo "Le calcul $a $operation $b est égal à $somme";
};

calculer(5, 3, "*");
echo "<br>";
calculer(5, 3, "/");
echo "<br>";
calculer(5, 3, "-");
echo "<br>";
calculer(5, 3, "+");

// EXO 5.3 : Générations de lignes numérotées
echo "<p style='color: blue'>EXO 5.3 : Générations de lignes numérotées</p>";

function afficherLignes($n) {
    for ($i = 1; $i <= $n; $i++) {
        echo "ligne $i";
        echo "<br>";
    }
}

afficherLignes(5);




// PARTIE
echo "<p style='color: red'>Titre</p>";
// EXO 1
echo "<p style='color: blue'>Exo 1.1 : </p>";
echo "<br>";
?>

