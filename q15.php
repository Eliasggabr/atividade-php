<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Intervalo</title>
</head>
<body>

    <h2>Digite um número (100-200)</h2>
    <form method="POST" action="">
        <label>Número:</label>
        <input type="number" name="numero" required>
        <input type="submit" value="Verificar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $numero = $_POST['numero'];

        
        if ($numero >= 100 && $numero <= 200) {
            echo "<p style='color: green;'>O número $numero está no intervalo entre 100 e 200.</p>";
        } else {
            echo "<p style='color: red;'>O número $numero NÃO está no intervalo entre 100 e 200.</p>";
        }
    }
    ?>

</body>
</html>