<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Calcular Baskhara</h2>
    
        <form action="bhaskara.php" method = "post">
            <label for="a">Valor A:</label>
            <input type="float" name= "a" id = "a" step = "any" required> <br> <br>
            <label for="b">Valor b:</label>
            <input type="float" name= "b" id = "b" step = "any" required> <br> <br>
            <label for="c">Valor c:</label>
            <input type="float" name= "c" id = "c" step = "any" required> <br> <br>

            <button type="submit">Calcular</button>
        </form>
</body>
</html>

<?php

    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];

if ($a == 0) {  
    echo "Não é uma equação do segundo grau";
}

$delta = delta($a, $b, $c);

if($delta < 0) {
    $x1 = x1 ($a, $b, $delta);
    $x1f = number_format ($x1,2,',','.');
    $x2 = x2 ($a, $b, $delta);
    $x2f = number_format($x2,2,',','.');

    echo "Os valores digitados foram $a, $b, e $c, e as raizes são $x1f e$x2f.";

    function media($n1, $n2, $n3, $n4, $n5){
        return ($n1 +$n2 + $n3 + $n4 + $n5 / 5);
    }
    function soma($n1, $n2, $n3, $n4, $n5){
        return ($n1 +$n2 + $n3 + $n4 + $n5 / 5);
    }

    function delta($a, $b, $c) {
        $delta = ($b **2 - 4 *$a *$c);
        return $delta;
    }

    function x1($a, $b, $delta) {
        return (-$b + $delta**0.5)/(2*$a);
    }

    function x2($a, $b, $delta) {
        return (-$b - $delta**0.5)/(2*$a);
    }

}

?>

