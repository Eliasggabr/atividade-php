<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h2> Os 4 operadores Aritiméticos:</h2>
<form action="q2.php" method="post">
numero1: <input type = "number" name="num1"><br>
numero2:  <input type = "number" name="num2"><br>
<input type ="submit" name="operador" value="enviar">
<p> 4 operadores aqui <p>
</form>
<?php
if(isset($_POST["operador"])) {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    echo "Número 1: $num1 <br>";
    echo "Número 2: $num2 <br>";
    echo "Soma: " . ($num1 + $num2) . "<br>";
    echo "Subtração: " . ($num1 - $num2) . "<br>";
    echo "Multiplicação: " . ($num1 * $num2) . "<br>";
    echo "Divisão: " . ($num1 / $num2) . "<br>";
}
?>
</body>
</html>