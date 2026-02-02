<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Échiquier</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="board">
        <?php 
            $colonnes = 0;
            $lignes = 0;
            for ($lignes = 0; $lignes < 8; $lignes++) {
                for ($colonnes = 0; $colonnes < 8; $colonnes++) {
                    $total = $lignes + $colonnes;
                    if ($total % 2 == 0) {
                        echo "<div class='white_tile'></div>";
                    } else {
                        echo "<div class='black_tile'></div>";
                    }
                }
            }
        ?>
    </div>
</body>

</html>