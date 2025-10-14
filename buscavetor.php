<?php
// programa em PHP que leia um vetor com 10 números e verifique se um número está presente.
$numbers = [3, 15, 27, 8, 42, 19, 5, 33, 10, 21];
$search = 19;
$found = false;
foreach ($numbers as $num) {
    if ($num == $search) {
        $found = true;
        break;
    }
}
if ($found) {
    echo "O número $search está presente no vetor.<br>";
} else {
    echo "O número $search não está presente no vetor.<br>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Busca em Vetor</title>
</head>
<body>
</body>
</html>