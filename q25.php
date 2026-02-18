<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Comparador de Números</title>
</head>
<body>
    <h2>Informe dois números</h2>
    <form method="POST" action="">
        <label>Número 1:</label>
        <input type="number" name="num1" required><br><br>
        <label>Número 2:</label>
        <input type="number" name="num2" required><br><br>
        <input type="submit" value="Comparar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];

        echo "<h3>Resultado:</h3>";

        
        if ($num1 == $num2) {
            echo "Os números são iguais.";
        } else {
            echo "Os números são diferentes. <br>";
            
            if ($num1 > $num2) {
                echo "O primeiro número ($num1) é o maior.";
            } else {
                echo "O segundo número ($num2) é o maior.";
            }
        }
    }
    ?>
</body>
</html>