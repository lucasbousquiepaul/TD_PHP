<?php 

/*3.1. Vérification de l'âge*/
$age = 18;

if ($age >= 18) {
    echo  "Vous êtes majeur";
} else {
    echo "Vous êtes mineur";
}

/*3.2. Catégorisation de l'âge*/
if ($age < 12) {
    echo "Vous êtes un enfant";
} elseif ($age >= 12 && $age <= 17) {
    echo "Vous êtes un adolescent";
} else {
    echo "Vous êtes un adulte";
}

/*3.3. Vérification du sexe*/
$sexe = "homme";

if ($sexe === "homme") {
    echo "Bienvenue, vous êtes un homme";
} else {
    echo "Bienvenue, vous êtes un femme";
}

/*3.4. Combinaison de conditions*/
if ($sexe === "femme" && $age >=18) {
    echo "Vous êtes une femme majeure";
} elseif ($sexe === "femme" && $age <=18) {
    echo "Vous êtes une femme mineur";
} elseif ($sexe === "homme" && $age >=18) {
    echo "Vous êtes une homme majeure";
} elseif ($sexe === "homme" && $age <=18) {
    echo "Vous êtes une homme mineur";
} 

if ($sexe === "femme") {
    if ($age >= 18) {
        echo "Vous êtes une femme majeure";
    } else {
        echo "Vous êtes une femme mineur";
    }
} else {
    if ($sexe === "homme") {
        if ($age >= 18) {
            echo "Vous êtes un homme majeur";
        } else {
            echo "Vous êtes un homme mineur";
        }
    }
}

/*3.5. Simplification d'une condition*/
echo ($sexe === "femme")
    ? (($age >= 18) ? "Vous êtes une femme majeure" : "Vous êtes une femme mineur")
    : (($sexe === "homme")
        ? (($age >= 18) ? "Vous êtes un homme majeur" : "Vous êtes un homme mineur")
        : "");

/*3.6. Affichage conditionnel*/
$connecte = true;

echo $connecte ? "Bienvenue !" : "Veuillez-vous connecter";

?>