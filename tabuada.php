<?php

$numero = isset($_GET['numero']) ? (int)$_GET['numero'] : 1;
echo "Tabuada do $numero:<br>";
for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    echo "$numero x $i = $resultado<br>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabuada</title>
</head>
<body>
    <form method="get" action="">
        <label for="numero">Digite um número:</label>
        <input type="number" id="numero" name="numero" value="<?php echo $numero; ?>">
        <button type="submit">Calcular Tabuada</button>
    </form>
