<?php 

/*
Pour manipuler les dates en PHP, la fonction principale est `date()`, qui permet de 
formater une date selon un format spécifié.
*/

$now = date('Y-m-d H:i:s'); // Format : Année-Mois-Jour Heure:Minute:Seconde
echo $now;

$year = date("Y"); // Année sur 4 chiffres
$month = date("m"); // Mois sur 2 chiffres
$day = date("d"); // Jour sur 2 chiffres
echo "<hr>$year-$month-$day. <br>";
// Pour les heures, minutes et secondes :
$hours = date("H"); // Heures sur 2 chiffres (format 24h)
$minutes = date("i"); // Minutes sur 2 chiffres
$second = date("s"); // Secondes sur 2 chiffres
echo " $hours:$minutes:$second. <br>";

// Formater la date au formart français
$frenchDate = date("d/m/Y H:i:s");
echo $frenchDate . "<br>";

// définir un fuseau horaire par défaut
date_default_timezone_set('America/New_York');
echo date("H:i:s") . "<br>";

//définir un fuseau horaire par défaut 
date_default_timezone_set('Europe/Paris');
echo date("H:i:s") . "<br>";

//Le timestamp Unix(aussi appelé "époque Unix") est le nombre de secondes
// écoulées depuis le 1er janvier 1970 à 00:00:00 UTC (Temps Universel Coordonné).

$timestamp = time(); // Récupère le timestamp actuel

echo "Timestamp actuel : " . $timestamp . "<br>";

// Dans 1h il sera :
$inOneHour = time() + 3600; // 3600 secondes = 1 heure
echo "Dans une heure, le timestamp sera : " . $inOneHour . "<br>";

// convertir un timestamp en date lisible
$readableDate = date("Y-m-d H:i:s", $timestamp);

// strtotime permet de convertir une chaine de cractères en timestamp Unix
$dateString = "2024-12-25";
$timestampFromString = strtotime($dateString);
echo "Le timestamp pour le $dateString est : " . $timestampFromString . "<br>";

// passer une chaine à strtotime
$tomorrowTimestamp = strtotime("tomorrow");
echo "Le timestamp pour demain est : " . $tomorrowTimestamp . "<br>";
$nextWeekTimestamp = strtotime("next week");
echo "Le timestamp pour la semaine prochaine est : " . $nextWeekTimestamp . "<br>";

// La classe IntlDateFormatter permet de formater les dates selon les conventions locales

//FULL => pour afficher la date complète
//LONG => pour afficher la date longue
//MEDIUM => pour afficher la date moyenne
//SHORT => pour afficher la date courte
//NONE => pour ne pas afficher la date

$formater = new IntlDateFormatter(
    'fr_FR', 
    IntlDateFormatter::FULL, 
    IntlDateFormatter::NONE,
    'Europe/Paris', // optionnel si vous voulez spécifier un fuseau horaire
);

echo $formater->format(new DateTime()); "<br>"; // Affiche la date complète en français 


?>