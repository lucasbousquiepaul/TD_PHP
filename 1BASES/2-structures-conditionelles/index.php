<?php 
echo "<h2>if/else et operateurs de comparaison</h2>";

/*
isset() : permet de vérifier si une variable est définie et n'est pas nulle
empty() : permet de vérifier si une variable est vide
*/

$var1 = 0;
$var2 = "";

if (empty($var1)){
    echo 'La variable var1 est vide<br>';
} 
if (isset($var2)){
    echo 'La variable var2 est définie<br>';
}

// if/else

$a = 10;
$b = 5;
$c = 2;

if ($a > $b) {
    echo "$a est plus grand que $b<br>";
} else { // sinon
    echo "$a n'est pas plus grand que $b<br>";
}

// Condition avec && (ET logique)

if ($a > $b && $b > $c) {
    echo "$a est plus grand que $b ET $b est plus grand que $c<br>";
} else {
    echo "La condition avec ET logique n'est pas remplie<br>";
}

// Condition avec || (OU logique)
if ($a < $b || $b > $c) {
    echo "$a est plus petit que $b OU $b est plus grand que $c<br>";
} else {
    echo "La condition avec OU logique n'est pas remplie<br>";
}

$isAdmin = true;
if (!$isAdmin) {
    echo "Accès refusé : L'utilisateur est un administrateur<br>";
} else {
    echo "Bienvenue, administrateur !<br>";
}

$age = 18;
if ($age >= 18) {
    echo "Vous êtes majeur.<br>";
} else {
    echo "Vous êtes mineur.<br>";
}

// if ternaire
echo ($age >= 18) ? "Vous êtes majeur (ternaire).<br>" : "Vous êtes mineur (ternaire).<br>";

// ?? coalescent null
$nom = null;
$user = $nom ?? "Invité"; // si $nom est null, alors "Invité"
echo "Bonjour, $user !<br>";

$message = isset($message) ? $message : "Pas de message";
echo $message . "<br>";

// switch
$couleur = "rouge";
switch ($couleur) {
    case "rouge":
        echo "La couleur est rouge.<br>";
        break;
    case "bleu":
        echo "La couleur est bleu.<br>";
        break;
    case "vert":
        echo "La couleur est vert.<br>";
        break;
    default:
        echo "Couleur inconnue.<br>";
        break;
}

//match expression (PHP 8.0+)

$message = match($couleur) {
    "rouge" => "La couleur est rouge (match).<br>",
    "bleu" => "La couleur est bleu (match).<br>",
    "vert" => "La couleur est vert (match).<br>",
    default => "Couleur inconnue (match).<br>",
};

// XOR (OU exclusif)


?>