<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Loja Mamão com Açúcar</title>
</head>
<body>
    <h2>Calculadora de Prestações</h2>
    <form method="post" action="">
        Valor da Compra: R$ <input type="number" name="valor_compra" step="0.01" required>
        <input type="submit" value="Calcular">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $valorCompra = $_POST['valor_compra'];
        $numPrestacoes = 5;
        
        
        $valorPrestacao = $valorCompra / $numPrestacoes;
        
        echo "<h3>Resultado:</h3>";
        echo "Valor da compra: R$ " . number_format($valorCompra, 2, ',', '.') . "<br>";
        echo "5 prestações de: R$ " . number_format($valorPrestacao, 2, ',', '.');
    }
    ?>
</body>
</html>