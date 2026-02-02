<?php

/*1.1. Déclaration des variables*/
$age = 18;
$taille = 1.90;
$nom = "Paul Lucas-Bousquié";

/*1.2. Opérations arithmétiques*/
$a = 5;
$b = 2;
$somme = $a + $b;

/*1.3. Opération de concaténation*/
$phrase ="Je m'appelle $nom et j'ai $age ans.<br>";
echo $phrase;

/*1.4. Opérations d'affectation*/


/*1.5. Conversion de types*/
$age_str = "18";
$aget_int = intval($age_str);
echo $aget_int;
var_dump($aget_int);
$age_str2 = (strval($age));
var_dump($age_str2);

/*1.6. Affichage des résultats*/


?>