<?php
/*
Ceci est un commentaire sur plusieurs lignes
*/
// Ceci est un commentaire sur une seule ligne.

echo "Bonjour tout le monde !";

echo "<H1>LES BASES DE PHP 8.5</H1>";

$nom = "Alice"; // variable de type chaine de caractère

echo $nom; // Affiche la variable

// Les nomes de variables en PHP sont sensibles à la case.

$prenomUtilisateur = "Bob";
$prenomutilisateur = "Charlie";

echo "<br>";
echo $prenomUtilisateur; // Affiche Bobo 
echo "<br>";
echo $prenomutilisateur; // Affiche Charlie

echo "<h2>Types de Variables</h2>";
// Types de variables en PHP

$age = 20;

echo(gettype($age)); // affiche integer
echo "<br>";

$mot = "Bonjour";
echo(gettype($mot)); // affiche string
echo "<br>";

$prix = "19.99";
echo(gettype($prix)); // affiche string
echo "<br>";

$taille = 1.75;
echo(gettype($taille)); // affiche double

$isAdmin  = true;
echo "<br>";
echo(gettype($isAdmin)); // affiche boolean

$notes = [15, 12, 67];
echo "<br>";
echo(gettype($notes)); // affiche array

// ASSIGNATION PAR RÉFÉRENCE
$promo1 ="B1";
$promo2 = &$promo1; // assignation par référence

echo "<br>";
echo $promo1; //affiche B1

$promo2 = "LA MANU B2";

echo "<br>";
echo $promo1; // affiche LA MANU B2

echo "<h2>La concaténation</h2>";

// La concaténation en PHP se fait avec le point (.)
$nom = "DOE";
$prenom = "John";
//concaténationc avec '' les simples quotes

echo 'Bonjour' . $prenom . '' . $nom .'!';

echo "<br>";
// concaténation avec les "" doubles quotes

echo "Bonjour $prenom $nom !";
echo "<br>";

// concaténation avec accolades {}
echo "Bonjour {$prenom} {$nom} !";
echo "<br>";

echo 'Bonjour $prenom $nom !'; // les simples quotes n'interprètent pas les variables

echo "<br>";
echo 'Aujourd\'hui, nous sommes le ' .date('d/m/y') . '.'; // utilisation de l'antislash pour échapper l'apostrophe

echo "<br>";
echo "Aujourd'hui, nous sommes le " .date('d/m/y') . ".";

//concaténation avec l'opérateur d'affectation .=

$nomComplet = "JOHN DOE";
$nomComplet .= "Développeur Web";
echo "<br>";
echo $nomComplet; // affiche John DOe Développeur Web

//hEREDOCS permet de fciliter l'affichage de texte sur plusieurs lignes.On peut inclure des variables sans avoir besoin de concaténer
echo "<h2>Heredoc</h2>";

$heredocExample = <<<E0D
Ceci est un exemple de 
texte utilisant la syntaxe Heredoc.
Il permet d'inclure des variables
comme $prenom et $nom
sans avoir besoin de concaténer.
E0D;

echo $heredocExample;

echo "<h2>Les Constantes</h2>";

define("MA_VILLE", "Chartres");
echo "Je vis à ". MA_VILLE . "."; // affiche Je vis à Chartres

echo "<br>";

const PAYS = "France";
echo "Je vis en " . PAYS . "."; // affiche Je vie en France

// Les constantes magiques: Une constante magique est une constante prédéfinie en PHP qui fournit des informations spécifiques sur le code source.

echo __LINE__; // affiche le numéro de la ligne actuelle
echo "<br>";

echo __FILE__; // affiche le chemin complet du fichier actuel
echo "<br>";

echo __DIR__; // affiche le répertoire du fichier actuel
echo "<br>";

echo "<h2>Quelques fonctions de manipulation de chaînes</h2>";
$maNouvelleChaine = "Bonjour tout le monde";

//strtoupper : met en maj tous les caractères d'une chaîne.
echo strtoupper($maNouvelleChaine) . "<br>";

// strtolower : met en min tous les caractères d'une chaîne.
echo strtolower($maNouvelleChaine) . "<br>";

//trim : suppr les espaces en début et fin de chaîne.
echo trim($maNouvelleChaine) . "<br>";

//strlen : retourne la longueur d'une chaîne.
echo strlen($maNouvelleChaine) . "<br>";

//ucfirst : met en maj le premier caractère d'une chaîne.
echo ucfirst($maNouvelleChaine) . "<br>";

//ucwords : met en maj le premier caractère de chaque mot dans uen chaîne.
echo ucwords($maNouvelleChaine) . "<br>";

//substr : extrait une partie d'une chaîne.
echo substr($maNouvelleChaine, 5, 7) . "<br>";

//strpos : trouve la position de la première occurence d'une sous chaîne dans une chaîne.
echo ucfirst($maNouvelleChaine, "tout") . "<br>"; // affiche l'index où "tout" commence 

//str_replace : met en maj le premier caractère d'une chaîne.
echo str_replace("monde", "PHP", $maNouvelleChaine) . "<br>"; //remplace "monde" par "PHP"

echo "<h2>Les opérateurs arithmétiques</h2>";

// opérateur lors de l'affectation

$montant = 100;
$montant += 50; // équivaut à $montant = $montant + 50

$ristourne = 20;
$ristourne -= $5;

$facteur = 4;
$facteur *= 2;

$dividende = 40;
$dividende /= 4;

$reste = 10;
$reste %= 3; // le reste de la division de 10 par 3




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <strong>
        <?php echo $nom; ?>
    </strong>

    <em>

    </em>

</body>
</html>