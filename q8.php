<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor Dólar para Real</title>
</head>
<body>
    <h2>Conversor de Moeda (US$ para R$)</h2>
    <form method="post" action="">
        <label>Cotação do Dólar (R$):</label><br>
        <input type="number" step="0.01" name="cotacao" required><br><br>
        
        <label>Quantidade de Dólares (US$):</label><br>
        <input type="number" step="0.01" name="dolar" required><br><br>
        
        <input type="submit" name="converter" value="Converter">
    </form>

    <?php

if (isset($_POST['converter'])) {      
$cotacao = $_POST['cotacao'];
 $dolar = $_POST['dolar'];
$real = $dolar * $cotacao;
 echo "<h3>Resultado:</h3>";
 echo "US$ " . number_format($dolar, 2, ',', '.') . " equivale a <strong>R$ " . number_format($real, 2, ',', '.') . "</strong>";
    }
?>
</body>
</html>