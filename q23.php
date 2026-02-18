<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Números</title>
</head>
<body>
    <h2>Informe um número</h2>
    <form method="POST" action="">
        <input type="number" name="numero" required>
        <input type="submit" value="Verificar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $numero = $_POST['numero'];

        echo "<h3>Resultado:</h3>";
        
        if ($numero > 80) {
            echo "O número $numero é maior que 80.";
        } elseif ($numero < 25) {
            echo "O número $numero é menor que 25.";
        } elseif ($numero == 40) {
            echo "O número $numero é igual a 40.";
        } else {
            echo "O número $numero não atende aos critérios (não é >80, <25 ou 40).";
        }
    }
    ?>
</body>
</html>