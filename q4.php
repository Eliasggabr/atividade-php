<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="q4.php" method="post">
        Nome do Vendedor: <input type="text" name="nome" required><br><br>
        Salário Fixo (R$): <input type="number" step="0.01" name="salarioFixo" required><br><br>
        Total de Vendas (R$): <input type="number" step="0.01" name="totalVendas" required><br><br>
        <input type="submit" name="operador" value="Calcular Salário Final">
    </form>

    <?php
    if (isset($_POST["operador"])) {
        $nome = $_POST["nome"];
        $salarioFixo = $_POST["salarioFixo"];
        $totalVendas = $_POST["totalVendas"];
        
        
        $comissao = $totalVendas * 0.15;
        $salarioFinal = $salarioFixo + $comissao;
        
        echo "<h3>Resultado:</h3>";
        echo "Vendedor: " . htmlspecialchars($nome) . "<br>";
        echo "Salário Fixo: R$ " . number_format($salarioFixo, 2, ',', '.') . "<br>";
        echo "Comissão (15%): R$ " . number_format($comissao, 2, ',', '.') . "<br>";
        echo "<strong>Salário Final: R$ " . number_format($salarioFinal, 2, ',', '.') . "</strong>";
    }
    ?>

</body>
</html>