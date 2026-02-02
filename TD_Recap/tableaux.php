<?php 

/*2.1. Tableau indexé*/
$couleurs = array("Rouge", "Vert", "Bleu");
echo "<pre>";
print_r($couleurs);
echo "</pre>";

echo "<pre>";
print_r($couleurs[1]);
echo "</pre>";

$couleurs[0]= "Violet";

array_push($couleurs, "Marron");
print_r($couleurs);

unset($couleurs[1]);


/*2.2. Tableau associatif*/
$personne = [
    "nom" => "Dupont",
    "age" => 30,
    "ville" => "Paris"
];

print_r($personne);

echo "<pre>";
print_r($personne["age"]);
echo "</pre>";

$personne["age"] = 35;

$personne["pays"] = "France";
print_r($personne);

unset($personne["ville"]);

/*2.3. Parcours de tableaux*/
foreach($couleurs as $value1) {
    echo "<br> $value1 <br>";
}

foreach($personne as $value2) {
    echo "<br> $value2 <br>";
}

/*2.4. Tableaux multidimensionnels*/
$famille = [
    $famille1 = ["prenom" => "Bastien",
    "age" => 19,
    "ville" => "Saint-Prest"
    ],
    $famille2 = ["prenom" => "Erwan",
    "age" => 18,
    "ville" => "Dreux"
    ],
    $famille3 = ["prenom" => "Ange",
    "age" => 18,
    "ville" => "Chartres"
    ],
];

foreach($famille as $value3) {
    print_r($famille) . "<br>";
}

?>