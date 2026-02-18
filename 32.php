<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora PHP</title>
</head>
<body>
    <form method="post" action="">
        Número A: <input type="number" step="any" name="a" required><br><br>
        Número B: <input type="number" step="any" name="b" required><br><br>
        Operador (+, -, *, /): <input type="text" name="c" maxlength="1" required><br><br>
        <input type="submit" value="Calcular">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = floatval($_POST['a']);
        $b = floatval($_POST['b']);
        $c = $_POST['c'];
        $resultado = 0;
        $erro = "";

        switch ($c) {
            case '+':
                $resultado = $a + $b;
                break;
            case '-':
                $resultado = $a - $b;
                break;
            case '*':
                $resultado = $a * $b;
                break;
            case '/':
                if ($b != 0) {
                    $resultado = $a / $b;
                } else {
                    $erro = "Erro: Divisão por zero não permitida.";
                }
                break;
            default:
                $erro = "Operador não definido.";
                break;
        }

        if ($erro != "") {
            echo "<h3>$erro</h3>";
        } else {
            echo "<h3>Resultado ($a $c $b) = $resultado</h3>";
        }
    }
    ?>
</body>
</html>