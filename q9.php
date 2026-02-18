<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Poupança</title>
</head>
<body>
    <h2>Calculadora de Rendimento (1 mês)</h2>
    <form action="q9.php" method="post">
        <label>Valor do Depósito (R$):</label>
        <input type="number" step="0.01" name="deposito" required>
        <input type="submit" value="Calcular">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $deposito = $_POST['deposito'];
        
    
        $taxa = 0.007;
        
        
        $rendimento = $deposito * $taxa;
        $total = $deposito + $rendimento;
        
        
        echo "<h3>Resultado:</h3>";
        echo "Valor depositado: R$ " . number_format($deposito, 2, ',', '.') . "<br>";
        echo "Rendimento (0,70%): R$ " . number_format($rendimento, 2, ',', '.') . "<br>";
        echo "<strong>Total após um mês: R$ " . number_format($total, 2, ',', '.') . "</strong>";
    }
    ?>
</body>
</html>