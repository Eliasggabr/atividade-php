<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action = "q3.php" method = "post">
<p>Distancia total<p> : <input type = "number" name = "distancia"><br>
<p>Combustivel Gasto<p> : <input type = "number" nome = "combustivel"><br>
<input type = "submit" value = "enviar" nome= "operador">
</form>
<?php
if(isset($_POST["operador"])) {
    $distancia = $_POST["distancia"];
    $combustivel = $_POST["combustivel"];
 if ($combustivel > 0) {
            
            $consumoMedio = $distancia / $combustivel;
            echo "<h3>O consumo médio é: " . number_format($consumoMedio, 2, ',', '.') . " Km/l</h3>";
        } else {
            echo "<h3>O total de combustível deve ser maior que zero.</h3>";
        }
}





?>
</body>
</html>