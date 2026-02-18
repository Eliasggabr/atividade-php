<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Custo do Carro</title>
</head>
<body>
    <form method="post">
        <label>Custo de Fábrica (R$):</label>
        <input type="number" step="0.01" name="custo_fabrica" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $custo_fabrica = $_POST['custo_fabrica'];
        
        
        $valor_com_impostos = $custo_fabrica * 1.45;
        
        
        $custo_consumidor = $valor_com_impostos * 1.28;

        echo "<h3>Resultado:</h3>";
        echo "Custo de Fábrica: R$ " . number_format($custo_fabrica, 2, ',', '.') . "<br>";
        echo "Custo ao Consumidor: <strong>R$ " . number_format($custo_consumidor, 2, ',', '.') . "</strong>";
    }
    ?>
</body>
</html>