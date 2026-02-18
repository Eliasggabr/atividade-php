<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ordenar 3 Números</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .result { margin-top: 20px; padding: 10px; background-color: #f0f0f0; border-left: 5px solid #333; }
    </style>
</head>
<body>

    <h2>Digite três números distintos</h2>
    <form method="post" action="">
        <input type="number" name="n1" placeholder="Número 1" required>
        <input type="number" name="n2" placeholder="Número 2" required>
        <input type="number" name="n3" placeholder="Número 3" required>
        <input type="submit" name="ordenar" value="Ordenar">
    </form>

<?php
if (isset($_POST['ordenar'])) {
    
    $n1 = (int)$_POST['n1'];
    $n2 = (int)$_POST['n2'];
    $n3 = (int)$_POST['n3'];

   
    $numeros = array($n1, $n2, $n3);

    
    sort($numeros);

   
    echo "<div class='result'>";
    echo "<h3>Ordem Crescente:</h3>";
    echo $numeros[0] . " < " . $numeros[1] . " < " . $numeros[2];
    echo "</div>";
}
?>

</body>
</html>