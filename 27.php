<?php
session_start();


if (!isset($_SESSION['totalDesconto'])) {
    $_SESSION['totalDesconto'] = 0;
    $_SESSION['totalPago'] = 0;
}

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valorVeiculo = floatval($_POST['valorVeiculo']);
    $combustivel = $_POST['combustivel'];
    $desconto = 0;

    
    if ($valorVeiculo == 0) {
        $resultado = "<h3>Resumo Final</h3>";
        $resultado .= "Total de Desconto: R$ " . number_format($_SESSION['totalDesconto'], 2, ',', '.') . "<br>";
        $resultado .= "Total Pago pelos Clientes: R$ " . number_format($_SESSION['totalPago'], 2, ',', '.') . "<br>";
        
        
        session_destroy();
        exit($resultado);
    }

    
    switch ($combustivel) {
        case 'alcool':
            $desconto = $valorVeiculo * 0.25;
            break;
        case 'gasolina':
            $desconto = $valorVeiculo * 0.21;
            break;
        case 'diesel':
            $desconto = $valorVeiculo * 0.14;
            break;
    }

    $valorFinal = $valorVeiculo - $desconto;

    
    $_SESSION['totalDesconto'] += $desconto;
    $_SESSION['totalPago'] += $valorFinal;

    $resultado = "<h3>Resultado</h3>";
    $resultado .= "Valor do Desconto: R$ " . number_format($desconto, 2, ',', '.') . "<br>";
    $resultado .= "Valor a Pagar: R$ " . number_format($valorFinal, 2, ',', '.') . "<br>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Concessionária CARANGO</title>
</head>
<body>
    <h2>Concessionária CARANGO - Cadastro de Veículo</h2>
    <form method="post" action="">
        <label>Valor do Veículo (R$):</label><br>
        <input type="number" name="valorVeiculo" step="0.01" required><br><br>
        
        <label>Combustível:</label><br>
        <select name="combustivel">
            <option value="alcool">Álcool (25%)</option>
            <option value="gasolina">Gasolina (21%)</option>
            <option value="diesel">Diesel (14%)</option>
        </select><br><br>
        
        <input type="submit" value="Calcular">
    </form>

    <?php echo $resultado; ?>
    <p><i>Nota: Digite 0 no valor do veículo para encerrar e ver o total.</i></p>
</body>
</html>