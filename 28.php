<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Reajuste Salarial</title>
</head>
<body>
    <h2>Cálculo de Reajuste Funcional</h2>
    <form method="post" action="">
        <label>Salário Atual (R$):</label>
        <input type="number" step="0.01" name="salario" required>
        <input type="submit" value="Calcular Reajuste">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $salario = $_POST['salario'];
        $salarioMinimo = 1412.00; 
        $reajuste = 0;
        $novoSalario = 0;

        
        if ($salario < ($salarioMinimo * 3)) {
            $reajuste = $salario * 0.50; 
        } elseif ($salario >= ($salarioMinimo * 3) && $salario <= ($salarioMinimo * 10)) {
            $reajuste = $salario * 0.20; 
        } elseif ($salario > ($salarioMinimo * 10) && $salario <= ($salarioMinimo * 20)) {
            $reajuste = $salario * 0.15; 
        } else {
            $reajuste = $salario * 0.10; 
        }

        $novoSalario = $salario + $reajuste;

        echo "<h3>Resultado:</h3>";
        echo "Salário Atual: R$ " . number_format($salario, 2, ',', '.') . "<br>";
        echo "Aumento: R$ " . number_format($reajuste, 2, ',', '.') . "<br>";
        echo "<strong>Novo Salário: R$ " . number_format($novoSalario, 2, ',', '.') . "</strong>";
    }
    ?>
</body>
</html>
