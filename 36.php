<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Conta de Luz</title>
</head>
<body>
    <h2>Cálculo de Fatura de Energia</h2>
    
    <form method="POST" action="">
        <label for="consumo">Consumo (KW/h):</label>
        <input type="number" step="0.01" name="consumo" required><br><br>

        <label for="tipo">Tipo de Cliente:</label>
        <select name="tipo" required>
            <option value="1">1 - Residência (R$ 0,60)</option>
            <option value="2">2 - Comércio (R$ 0,48)</option>
            <option value="3">3 - Indústria (R$ 1,29)</option>
        </select><br><br>

        <button type="submit" name="calcular">Calcular Valor</button>
    </form>

    <hr>

    <?php
    if (isset($_POST['calcular'])) {
        $consumo = $_POST['consumo'];
        $tipo = $_POST['tipo'];
        $valor_total = 0;
        $categoria = "";

        
        switch ($tipo) {
            case '1':
                $valor_total = $consumo * 0.60;
                $categoria = "Residencial";
                break;
            case '2':
                $valor_total = $consumo * 0.48;
                $categoria = "Comercial";
                break;
            case '3':
                $valor_total = $consumo * 1.29;
                $categoria = "Industrial";
                break;
            default:
                echo "<p style='color:red;'>Tipo inválido!</p>";
                exit;
        }

        
        echo "<h3>Resultado:</h3>";
        echo "Tipo: <strong>$categoria</strong><br>";
        echo "Consumo: " . number_format($consumo, 2, ',', '.') . " KW/h<br>";
        echo "Total a pagar: <strong>R$ " . number_format($valor_total, 2, ',', '.') . "</strong>";
    }
    ?>
</body>
</html>