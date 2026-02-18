<?php
session_start();


if (!isset($_SESSION['ate_2000'])) {
    $_SESSION['ate_2000'] = 0;
    $_SESSION['total_geral'] = 0;
}

$resultado = "";


if (isset($_POST['calcular'])) {
    $valorVeiculo = (float)$_POST['valor'];
    $anoVeiculo = (int)$_POST['ano'];

    
    if ($anoVeiculo <= 2000) {
        $percentual = 0.12; 
        $_SESSION['ate_2000']++;
    } else {
        $percentual = 0.07; 
    }

    $valorDesconto = $valorVeiculo * $percentual;
    $valorFinal = $valorVeiculo - $valorDesconto;
    $_SESSION['total_geral']++;

    $resultado = "
        <div style='background: #e1f5fe; padding: 15px; border-radius: 5px; margin-top: 10px;'>
            <p>Valor do Desconto: <strong>R$ " . number_format($valorDesconto, 2, ',', '.') . "</strong></p>
            <p>Valor a ser Pago: <strong>R$ " . number_format($valorFinal, 2, ',', '.') . "</strong></p>
        </div>";
}


if (isset($_POST['limpar'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Concessionária Carango Velho</title>
    <style>
        body { font-family: sans-serif; max-width: 500px; margin: 20px auto; line-height: 1.6; }
        form { border: 1px solid #ccc; padding: 20px; border-radius: 10px; }
        .estatisticas { background: #f4f4f4; padding: 15px; margin-top: 20px; border-left: 5px solid #333; }
    </style>
</head>
<body>

    <h2> Carango Velho - Cálculo de Desconto</h2>
    
    <form method="POST">
        <label>Valor do Veículo (R$):</label><br>
        <input type="number" name="valor" step="0.01" required><br><br>

        <label>Ano do Veículo:</label><br>
        <input type="number" name="ano" required><br><br>

        <button type="submit" name="calcular">Calcular Desconto</button>
        <button type="submit" name="limpar" style="background: #ffcdd2; border: 1px solid #ef9a9a;">(N) Encerrar e Limpar Totais</button>
    </form>

    <?php echo $resultado; ?>

    <div class="estatisticas">
        <h3>Resumo Acumulado:</h3>
        <p>Carros até o ano 2000: <strong><?php echo $_SESSION['ate_2000']; ?></strong></p>
        <p>Total geral de carros: <strong><?php echo $_SESSION['total_geral']; ?></strong></p>
    </div>

</body>
</html>