<?php 
//um programa em PHP que mostre a tabuada de um número de forma inversa com com o numero que o usuario escolher.
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada Inversa</title>
</head>
<body>
    <form method="post">
        <label for="number">Digite um número para ver a tabuada inversa:</label>
        <input type="number" id="number" name="number" required>
        <input type="submit" value="Ver Tabuada">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $number = intval($_POST['number']);
        echo "<h2>Tabuada de $number de forma inversa:</h2>";
        for ($i = 10; $i >= 1; $i--) {
            $result = $number * $i;
            echo "$number x $i = $result<br>";
        }
    }
    ?>