<?php

// PARTIE 1 : Tableaux indexés (ordonnés)

// EXO 1.1 : Création et affichage

echo ("Exo 1.1 : Création et affichage");
echo "<br>";

$fruits = ["pomme", "banane", "orange"];

foreach ($fruits as $fruit) {
    echo ($fruit);
    echo "<br>";
};

// EXO 1.2 : Accès par index :

echo "<br>";
echo ("Exo 1.2 : Accès par index");
echo "<br>";

// afficher premier et dernier fruit du tableau :

echo ("Le premier fruit est $fruits[0] et le dernier fruit du tableau est $fruits[2]");

// EXO 1.3 : Ajout d'éléments

echo "<br>";
echo ("Exo 1.3 : ajout élément");
echo "<br>";

$fruits[] = "kiwi";

array_push($fruits, "abricot");

foreach ($fruits as $fruit) {
    echo "$fruit ";
};

// EXO 1.4 Compter les éléments

echo "<br>";
echo ("Exo 1.4 : compter les éléments");
echo "<br>";

$longueurFruits = count($fruits);

echo "La longueur du tableau fruits est de $longueurFruits";

// PARTIE 2 : Tableaux Associatifs

// Exo 2.1 : Création et lecture

echo "<br>";
echo ("Exo 2.1 : Création et lecture");
echo "<br>";

$personne = [
    "nom" => "Durand",
    "prenom" => "Alice",
    "age" => 28
];

echo "{$personne["prenom"]} {$personne["nom"]} a {$personne["age"]} ans";

// EXO 2.2 : Boucle sur le tableau Associatif

echo "<br>";
echo ("Exo 2.2 : Boucle sur le tableau associatif");
echo "<br>";

foreach ($personne as $cle => $val) {
    echo "$cle : $val - ";
}

// EXO 2.3 : Modification de valeurs

echo "<br>";
echo ("Exo 2.3 : Modification de valeurs");
echo "<br>";

$personne["age"] = 30;

foreach ($personne as $cle => $val) {
    echo "$cle : $val - ";
}

// EXO 2.4 : Ajout de nouvelle entrée

echo "<br>";
echo ("Exo 2.4 : ajout entrée");
echo "<br>";

$personne["Ville"] = "paris";

foreach ($personne as $cle => $val) {
    echo "$cle : $val - ";
}

// PARTIE 3 : Applications combinées

// Exo 3.1 : Liste de prénoms

echo "<br>";
echo ("Exo 3.1 : Liste de prénom");
echo "<br>";

$prenoms = ["Julien", "Emilie", "Alicia", "Louna", "Mauricette"];

foreach ($prenoms as $prenom) {
    echo "Bonjour, $prenom";
    echo "<br>";
};

// forEach ($prenoms as $prenom) {
//     echo "Bonjour, $prenom";
//     echo "<br>";
// };

// EXO 3.2 Afficher une fiche utilisateur

echo "<br>";
echo ("Exo 3.2 : Afficher une fiche utilisateur");
echo "<br>";

$utilisateur = [
    [
        "Nom" => "Bonnier",
        "Prenom" => "Julien",
        "Email" => "julien@orange.fr",
        "Age" => "40"
    ],
    [
        "Nom" => "Rio",
        "Prenom" => "Emilie",
        "Email" => "emilie@orange.fr",
        "Age" => "37"
    ]
];

foreach ($utilisateur as $utilisat) {
echo "Utilisateur : {$utilisat["Nom"]} {$utilisat["Prenom"]}, son mail est {$utilisat["Email"]} et il a {$utilisat["Age"]} ans";
echo "<br>";
};

// EXO 3.3 : Déboguer un tableau

echo "<br>";
echo ("Exo 3.3 : Déboguer un tableau");
echo "<br>";

$livre = [
    "titre" => "1984",
    "auteur" => "George Orwell",
    "annee" => 1949
];

echo "<pre>";
var_dump($livre);
echo "</pre>";