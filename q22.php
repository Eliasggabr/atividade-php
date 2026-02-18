<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Produtos</title>
</head>
<body>
    <h2>Cadastro de 40 Produtos</h2>
    <form method="post" action="">
        <table border="1">
            <tr>
                <th>Produto</th>
                <th>Preço de Custo (R$)</th>
                <th>Preço de Venda (R$)</th>
            </tr>
            <?php for ($i = 1; $i <= 40; $i++): ?>
                <tr>
                    <td>Produto <?php echo $i; ?></td>
                    <td><input type="number" step="0.01" name="custo[]" required></td>
                    <td><input type="number" step="0.01" name="venda[]" required></td>
                </tr>
            <?php endfor; ?>
        </table>
        <br>
        <input type="submit" name="calcular" value="Calcular Resultados">
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $custos = $_POST['custo'];
        $vendas = $_POST['venda'];
        $totalCusto = 0;
        $totalVenda = 0;
        $numProdutos = count($custos);

        echo "<h3>Resultados:</h3><table border='1'><tr><th>Produto</th><th>Situação</th></tr>";

        for ($i = 0; $i < $numProdutos; $i++) {
            $c = (float)$custos[$i];
            $v = (float)$vendas[$i];
            $totalCusto += $c;
            $totalVenda += $v;

            if ($v > $c) {
                $status = "<span style='color:green'>Lucro</span>";
            } elseif ($v < $c) {
                $status = "<span style='color:red'>Prejuízo</span>";
            } else {
                $status = "<span style='color:blue'>Empate</span>";
            }
            echo "<tr><td>Produto ".($i+1)."</td><td>$status (Custo: R$".number_format($c,2).", Venda: R$".number_format($v,2).")</td></tr>";
        }
        echo "</table>";

        $mediaCusto = $totalCusto / $numProdutos;
        $mediaVenda = $totalVenda / $numProdutos;

        echo "<h4>Médias:</h4>";
        echo "Preço de Custo Médio: R$ " . number_format($mediaCusto, 2) . "<br>";
        echo "Preço de Venda Médio: R$ " . number_format($mediaVenda, 2) . "<br>";
    }
    ?>
</body>