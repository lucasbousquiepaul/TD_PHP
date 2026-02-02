<?php 
echo "<h2>Les array</h2>";

// Déclaration d'un tableau
$fruits = array("Pomme", "Banane", "Orange");
$legumes = ["Carotte", "Brocoli", "Épinard"];

// on ne peut pas afficher directement un tableau avec echo $fruits;

echo "<pre>";
print_r($fruits);
echo "</pre>";

/* On peut utiliser var_dump pour afficher un tableau ou un autre type de donnée
L'avantage de var_dump est qu'il donne des informations supplémentaires comme le type de donnée et la taille
NB: var_dump est souvent utilisé pour le débogage
*/
var_dump($legumes);

echo "<h2>Quelques fonctions utiles pour les tableaux</h2>";

//count() - Compte le nombre d'éléments dans un tableau
//sizeof() - Alias de count()
echo "Il y a " . count($fruits) . " fruits dans le tableau.<br>";
echo "Il y a " . sizeof($legumes) . " légumes dans le tableau.<br>";

//implode() - Convertit un tableau en une chaîne de caractères. On lui passe en 1er argument le séparateur et en second le tableau

$fruits_string = implode(", ", $fruits); // le séparateur est "\"
echo "Les fruits sont : " . $fruits_string . "<br>";

//explode() - Convertit une chaîne de caractères en un tableau. On lui passe en 1er argument le séparateur et en second la chaîne de caractères
$liste = "PHP, JavaScript, HTML, CSS, SQL, Python";

$technologies = explode(", ", $liste); // le séparateur est " "
echo "<pre>";
print_r($technologies);
echo "</pre>";

//sort() - Trie un tableau en ordre croissant
sort($technologies);
echo "<pre>";
print_r($technologies);
echo "</pre>";
//rsort() - Trie un tableau en ordre décroissant
rsort($technologies);
echo "<pre>";
print_r($technologies);
echo "</pre>";

//array_merge() - Fusionne deux ou plusieurs tableaux
$aliments = array_merge($fruits, $legumes);
echo "<pre>";
print_r($aliments);
echo "</pre>";

//in_array() - Vérifie si une valeur existe dans un tableau
if (in_array("Banane", $fruits)) {
    echo "La banane est dans le tableau des fruits.<br>";
} else {
    echo "La banane n'est pas dans le tableau des fruits.<br>";
}

//unset() - Supprime un élément d'un tableau
unset($fruits[1]); // Supprime "Banane"

$user = [
    "nom" => "Doe",
    "prenom" => "John",
    "age" => 30
];

unset($user["age"]); // Supprime l'élément avec la clé "age"


?>