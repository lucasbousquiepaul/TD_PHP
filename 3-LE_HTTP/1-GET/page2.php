<?php 
/*
$_GEt est une superglobale qui permet de récupérer les paramétres passés dans l'URL
via la méthode GET.
Les paramètres sont accessibles sous forme de tableau associatif.
Les superglobales sont des variables prédéfinies par PHP et accessibles partout dans le script
Tous les superglobales commencent par un underscore $_ suivi du nom de la variable en majuscule et sont tous des tableaux associatifs
 */

if(isset($_GET)){
    var_dump($_GET);

    "La couleur est : $_GET[color] <br>";
    "L'article est : $_GET[article] <br>";
    "Le prix est : $_GET[prix] <br>";
} else {
    echo "Aucun paramètre dans l'URL";
}

$color = isset($_GET['color']) ? $_GET['color'] : '';

echo "<div style=\"width: 100; height: 100; background-color: $color;\"></div>";


?>


<h1>Page 2</h1>

<a href="./page1.php">Aller page 1</a>