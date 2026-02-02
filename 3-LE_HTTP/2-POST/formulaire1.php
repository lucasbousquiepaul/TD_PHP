<?php 

if(isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST'){

$nom = isset($_POST['nom']) ? $_POST['nom'] : '';
$prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$message = isset($_POST['message']) ? $_POST['message'] : '';
} 

if(strlen($message) > 10){
    echo "Bonjour <strong>$prenom $nom</strong> !";
    echo "<strong>$email</strong>";
    echo "<strong>$message</strong> !";
} else {
    $errormessage = "Le message doit contenir plus de 10 caractères.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form {
            display: flex;
            flex-direction: column;
            width: 200px;
            margin: 50px auto;
        }

        label, input {
            margin-bottom: 10px;
            font-size: 1.2em;
        }

        input {
            padding: 5px;
        }

        in_array[type="submit"] {
            width: 100px;
            align-self: center;
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <form action="" method="post">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" placeholder="votre nom" name="nom">

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" placeholder="votre prénom" name="prenom">

        <label for="email">Email :</label>
        <input type="text" id="email" placeholder="votre email" name="email">

        <label for="message">Message :</label>
        <textarea type="message" id="message" placeholder="votre message" name="message"></textarea>

        <input type="submit" value="Envoyer">
    </form>
</body>
</html>