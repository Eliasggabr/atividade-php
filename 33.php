<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Triângulos</title>
</head>
<body>
    <h2>Informe os três lados do triângulo</h2>
    <form method="post" action="">
        Lado A: <input type="number" name="ladoA" required><br><br>
        Lado B: <input type="number" name="ladoB" required><br><br>
        Lado C: <input type="number" name="ladoC" required><br><br>
        <input type="submit" value="Verificar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = $_POST['ladoA'];
        $b = $_POST['ladoB'];
        $c = $_POST['ladoC'];

        
        if (($a + $b > $c) && ($a + $c > $b) && ($b + $c > $a)) {
            
            
            if ($a == $b && $b == $c) {
                echo "<h3>Triângulo Equilátero</h3>";
            } elseif ($a == $b || $a == $c || $b == $c) {
                echo "<h3>Triângulo Isósceles</h3>";
            } else {
                echo "<h3>Triângulo Escaleno</h3>";
            }
        } else {
            echo "<h3>Os valores informados não formam um triângulo.</h3>";
        }
    }
    ?>
</body>
</html>