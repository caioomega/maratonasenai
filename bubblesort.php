<?php
//um programa em PHP que ordene um vetor de 5 números em ordem crescente.
$numbers = [34, 12, 5, 67, 23];
$size = count($numbers);
for ($i = 0; $i < $size - 1; $i++) {
    for ($j = 0; $j < $size - $i - 1; $j++) {
        if ($numbers[$j] > $numbers[$j + 1]) {
            // Troca os elementos
            $temp = $numbers[$j];
            $numbers[$j] = $numbers[$j + 1];
            $numbers[$j + 1] = $temp;
        }
    }
}
echo "Números em ordem crescente:<br>";
foreach ($numbers as $num) {
    echo $num . "<br>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bubble Sort</title>
</head>
<body>
</body>
</html>