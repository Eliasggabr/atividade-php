<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Números</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .resultado { margin-top: 15px; padding: 10px; border: 1px solid #ccc; width: 300px; }
        .positivo { color: green; }
        .negativo { color: red; }
        .zero { color: blue; }
    </style>
</head>
<body>

    <h2>Verificador de Números (Positivo/Negativo/Zero)</h2>
    <form method="post" action="">
        <label for="numeros">Digite os números separados por vírgula:</label><br><br>
        <input type="text" id="numeros" name="numeros" placeholder="ex: 10, -5, 0, 8" required>
        <input type="submit" value="Verificar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $input = $_POST['numeros'];
        $arrayNumeros = explode(',', $input);

        echo "<div class='resultado'>";
        echo "<h3>Resultados:</h3>";

        foreach ($arrayNumeros as $num) {
            $num = trim($num);

            if ($num !== '' && is_numeric($num)) {
                $num = floatval($num);

                if ($num > 0) {
                    echo "<strong>$num</strong>: <span class='positivo'>Positivo</span><br>";
                } elseif ($num < 0) {
                    echo "<strong>$num</strong>: <span class='negativo'>Negativo</span><br>";
                } else {
                    echo "<strong>$num</strong>: <span class='zero'>Zero</span><br>";
                }
            } elseif ($num !== '') {
                echo "<strong>$num</strong>: <span style='color:orange;'>Não é um número válido</span><br>";
            }
        }
        echo "</div>";
    }
    ?>

</body>
</html>