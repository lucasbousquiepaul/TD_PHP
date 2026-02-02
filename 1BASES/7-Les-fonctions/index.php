<?php 

// Déclaration d'une fonction simple

function sayHello() {
    echo "Hello World <br>";
}
// Appel de la fonction
sayHello();

//fonction avec paramètres

function direBonjour($nom) {
    echo "Bonjour, " . $nom . "! <br>";
}

// Appel de la fonction avec différents arguments(une variable ou une valeur directe)

$nom = "Jean";
direBonjour("Alice");
direBonjour($nom);

// Fonction avec param par défaut

function presentation($nom, $prenom, $age="inconnu") {
    echo "Je m'appele $prenom $nom, j'ai $age ans.<br>";
}

presentation("Dupont", "Marie", 30);
presentation("Martin", "Paul");

//fonction avec valeur de retour
//On utilise le mot-clé return pour renvoyer une valeur depuis une fonction
//Tout code après un return dans une fonction ne sera pas exécuté

function calculTVA($montantHT, $tauxTVA = 20) {
    $montantTTC = $montantHT * (1 + $tauxTVA / 100);
    return $montantTTC;
}

calculTVA(100); // Appel de la fonction sans stocker le résultat
echo "Montant TTC : " . $result . "€<br>"; // Affiche le résultat

// La portée des variables

function jourSemaine() {
    $jour = "Mardi"; // Variable locales
    return "Jour de la semaine à l'intérieur de la fonction : " . $jour . "<br>";
    echo "à ne pas faire : Ceci ne sera pas exécuté.<br>";
}

echo $jour; // Erreur : $jour n'existe que dans la fonction jourSemaine
echo jourSemaine(); // Appel de la fonction pour afficher le jour

function showCity() {
    global $ville; // Utilisation du mot-clé global pour accéder à une variable globale
    echo "Ville à l'intérieur de la fonction : " . $ville . "<br>";
}
showCity();

// Le typage en PHP

function showUser($nom, $age){
    return "Nom : $nom, Age : $age<br>";
}

echo showUser("Sophie", 25); // Appel correct

function isAdult(int $age): bool {
    return $age >= 18;
}


?>