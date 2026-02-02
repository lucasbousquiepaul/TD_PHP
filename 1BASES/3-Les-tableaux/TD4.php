<?php 

$password = "mot2Passe";
$message = "";

if (strlen($password) < 8) {
    $message = "Mot de passe est trop court, le mot de passe doit contenir au moins 8 caractères";
} else if (!preg_match('/[A-Z]/', $password)) {
    $message = "Le mot de passe doit comporter au moins une majuscule";
} else if (!preg_match('/[a-z]/', $password)) {
    $message = "Le mot de passe doit comporter au moins une minuscule";
} else if (!preg_match('/[0-9]/', $password)) {
    $message = "Le mot de passe doit comporter au moins un chiffre";
} else {
    $message = "Le mot de passe est valide";
}

?>