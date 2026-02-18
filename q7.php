<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Temperatura</title>
</head>
<body>
    <h2>Conversor Celsius para Fahrenheit</h2>
    <form action="q7.php" method="post">
        <label>Temperatura em Celsius:</label>
        <input type="number" step="0.1" name="celsius" required>
        <input type="submit" value="Converter">
    </form>
    <?php
 if ($_SERVER["REQUEST_METHOD"] == "POST") {
$celsius = $_POST['celsius'];
$fahrenheit = ($celsius * 1.8) + 32;   
echo "<h3>Resultado: " . $celsius . "°C é igual a " . number_format($fahrenheit, 2, ',', '.') . "°F</h3>";
    }
    ?>
</body>
</html>