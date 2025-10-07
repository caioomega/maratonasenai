<?php

    $numero = isset($_GET['numero']) ? (int)$_GET['numero'] : 1;
    $fatorial = 1;
    for ($i = 1; $i <= $numero; $i++) {
        $fatorial *= $i;
        
    }
    echo "Fatorial de $numero é $fatorial<br>";
?>
</body>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatorial</title>
</head>
<body>
    <form method="get" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" value="<?php echo $numero; ?>">
        <button type="submit">Calcular Fatorial</button>
    </form>
</html>