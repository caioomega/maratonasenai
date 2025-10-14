<?php

// um programa em PHP que leia 5 números e calcule soma, média, maior e menor.

$numbers = [12, 45, 7, 23, 34];
$sum = array_sum($numbers);
$average = $sum / count($numbers);
$max = max($numbers);
$min = min($numbers);
echo "Números: " . implode(", ", $numbers) . "<br>";
echo "Soma: $sum<br>";
echo "Média: $average<br>";
echo "Maior: $max<br>";
echo "Menor: $min<br>";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soma e Média</title>
</head>
<body>
</body>
</html>