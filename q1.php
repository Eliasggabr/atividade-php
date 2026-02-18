<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action ="test.php" method = "post">
numero 1: <input type = "number" name = "num1"><br>
numero 2: <input type = "number" name = "num2"><br>
<input type = "submit" value = "enviar">
</form>
<?php
if(isset($_POST["num1"]) && isset($_POST["num2"])) {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $soma = $num1 + $num2 ; 
    echo $num1 . "+" . $num2 . "=" . $soma;

}  
?>
</body>
</html>