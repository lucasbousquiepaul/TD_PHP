<?php   

echo "<h2>Structures itératives</h2>";

echo "<h3>La boucle while</h3>";

/*
while permet d'exécuter un bloc d'instructions tant qu'une condition est vraie.
*/

$i = 0;
while ($i < 5) { // condition de la boucle
    echo "la valeur de i est : $i---";
    $i++; // incrémentation de i pour éviter une boucle infinie
}

while ($i < 5) {
    if ($i == 4) {
        echo "$i";
    }
    else {
        echo "$i--";
    }

    $i++;
}

$nombre = 0;
$total = 0;
while ($nombre <= 100) {
    $total += $nombre;
    $nombre++;
}

echo "La somme des nombres de 1 à 100 est : $total";
echo "<h3>La boucle do...while</h3>";

/*
do ... while permet d'exécuter un bloc d'instructions au moins une fois, puis de répéter ce bloc tant qu'une condition est vraie.
*/

// Exemple simple(générateur de nombre random pair entre 1 et 100)

do {
    $nombreRandom = rand(1, 100);

} while ($nombreRandom % 2 != 0);

echo "Le nombre pair est généré est : $nombreRandom";

echo "<h3>La boucle for</h3>";

/*
for est utilisé lorsque le nombre d'itérations est connu à l'avance. il combine l'initialisation, la condition et l'incrémentation en une seule ligne.

on lui passe trois paramètres :
1. initialisation de la variable de contrôle
2. condition de continuation de la boucle
3. Sens (l'incrémentation ou la décrémentation) de la variable de contrôle
*/

for ($j = 1; $j <= 31; $j++) {
    echo "<option value=\"$j\">$j</option>";
}
echo "</select>";

echo "<h3>La boucle foreach</h3>";

/*
foreach est utilisé pour parcourir les éléments d'un tableau ou d'un objet. Il itère automatiquement sur chaque élément sans avoir besoin d'une variable de contrôle explicite.
*/

$fruits = ["pomme", "banane", "orange", "raisin"];

foreach ($fruits as $fruit) {
    echo "J'aime les $fruit.<br>";
}

// Ou avec les clés /index représente la clé de l'élément courant

foreach ($fruits as $index => $fruit) {
    echo "L'index $index contient le fruit : $fruit.<br>";
}





?>