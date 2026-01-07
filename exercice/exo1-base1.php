<?php

// EXO 1.1 : declaration variable et phrase

echo("exo 1.1 : ");

$prenom = "julien";

echo ("Bonjour, " . $prenom . "! ");

echo "<br>";

// EXO 1.2 : Addition de 2 nombres

echo(" exo 1.2 : ");

$a = 4;
$b = 7;

$somme = $a + $b;

echo("Voici le resultat : " . $somme);

echo "<br>";

// EXO 1.3 : Présentation personnelle

echo (" Exo 1.3 : ");

$prenom = "julien";
$nom = "bonnier";
$age = 40;

echo(" Je m'appelle " . $prenom . " " . $nom . " et j'ai " . $age . " ans. ");

echo "<br>";

// EXO 2.1 Majeur ou mineur

echo ("Exo 2.1 ");

$age = 17;

if ($age >= 18) {
    echo "vous êtes majeur";
} else {
    echo "vous êtes mineur";
}

echo "<br>";

// EXO 2.2 : Pair ou impair

echo (" Exo 2.2 ");

$nombre = 33;

if ($nombre % 2 === 0) {
    echo "Le nombre " . $nombre . " est pair";
} else {
    echo "Le nombre " . $nombre . " est impair";
}

echo "<br>";

// EXO 2.3 : Appréciation d'une note

echo (" exo 2.3 : ");

$note = 17;

if ($note <= 10) {
    echo " La note " . $note . " est insuffisante";
} elseif ($note <= 13) {
    echo " La note " . $note . " est passable";
} elseif ($note <= 16) {
    echo " La note " . $note . " est bien";
} else {
    echo " La note " . $note . " est Très bien";
}

echo "<br>";

// EXO 3.1 Boucles - Compter de 1 à 10

echo (" exo 3.1 : ");
echo "<br>";

$nombres = [];

for ($i = 1; $i <= 10; $i++) {
    echo $i;
    echo "<br>";
}

echo "<br>";

// EXO 3.2 Nombre pair jusqu'à 20

echo ("Exo 3.2 :");
echo "<br>";

$i = 0;

while ($i <= 20) {
    if($i % 2 === 0) {
        echo "$i";
        echo "<br>";
    } 
    $i++;
}

// EXO 3.3 Table de multiplication

echo ("Exo 3.3 :");
echo "<br>";

$n = 4;

for ($i = 1; $i <= 10; $i++) {
    $somme = $i * $n;
    echo $i . " x " . $n . " = " . $somme;
    echo "<br>"; 
};

echo "<br>"; 

// 4 Deboggage avec var_dump

// $dev = array(
// 	'id' => 64,
// 	'username' => 'Athios',
// 	'languages' => ['HTML', 'CSS', 'JavaScript', 'PHP'],
// 	'openToWork' => false
// );
// var_dump($dev);

// 4 Deboggage avec var_dump

// EXO 4.1 : var_dump

echo ("Exo 4.1 :");
echo "<br>";

$nombre1 = 5;
$nombre2 = 3;
$somme = $nombre1 + $nombre2;
echo "La somme est :" . $somme;

var_dump($somme);

// EXO 4.2 : Problème de condition

echo ("Exo 4.2 :");
echo "<br>";

$age = 18;

if($age == 21) {
echo "Vous avez 21 ans.";
} else {
echo "Vous n'avez pas 21 ans.";
}

echo "<br>";

// EXO 5 Exo d'applications

// Exo 5.1 : Générateur de mot de passe simplifié

echo ("Exo 5.1 :");
echo "<br>";

$motDePasse = [];

for ($i = 0; $i < 9; $i++) {

    // Choisir aléatoirement le type de caractère
    $type = rand(1, 3);

    if ($type == 1) {
        // Lettre majuscule A-Z
        $nombre = rand(65, 90);
        $caractere = chr($nombre);

    } elseif ($type == 2) {
        // Lettre minuscule a-z
        $nombre = rand(97, 122);
        $caractere = chr($nombre);

    } else {
        // Chiffre 0-9
        $caractere = rand(0, 9);
    }

    $motDePasse[] = $caractere;
}

// Transformer le tableau en chaîne
$motDePasseFinal = implode("", $motDePasse);

var_dump($motDePasseFinal);

echo "<br>";

// Exo 5.2 Calculatrice simple

echo ("Exo 5.2 :");
echo "<br>";

$a = 5;
$b = 7;
$operation = "*";

if ($operation == "+") {
    $somme = $a + $b;
} elseif ($operation == "-") {
    $somme = $a - $b;
} elseif ($operation == "/") {
    $somme = $a / $b;
} else {
    $somme = $a * $b;
}

// echo("le calcul est : " . $a . " " . $operation . " " . $b . " = " . $somme);

echo "<p style='color: red'>Le calcul est $a $operation $b = $somme</p>";

?>