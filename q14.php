<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Maior Valor</title>
</head>
<body>
    <h2>Informe dois números distintos</h2>
    <form method="POST" action="">
        <input type="number" name="num1" placeholder="Número 1" required>
        <input type="number" name="num2" placeholder="Número 2" required>
        <button type="submit">Verificar Maior</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $num1 = intval($_POST['num1']);
        $num2 = intval($_POST['num2']);

        if ($num1 == $num2) {
            echo "<p>Os números devem ser distintos (diferentes).</p>";
        } else {
            
            $maior = ($num1 > $num2) ? $num1 : $num2;
            echo "<p>O maior número entre $num1 e $num2 é: <strong>$maior</strong></p>";
        }
    }
    ?>
</body>
</html>