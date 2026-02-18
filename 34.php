<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Salário - Escola Aprender</title>
</head>
<body>
    <h2>Cálculo de Salário de Professor</h2>
    <form method="post" action="">
        <label>Nível do Professor:</label><br>
        <select name="nivel">
            <option value="1">Nível 1 (R$ 12,00/h)</option>
            <option value="2">Nível 2 (R$ 17,00/h)</option>
            <option value="3">Nível 3 (R$ 25,00/h)</option>
        </select><br><br>
        
        <label>Horas/Aula Trabalhadas:</label><br>
        <input type="number" name="horas" required step="0.1"><br><br>
        
        <input type="submit" name="calcular" value="Calcular Salário">
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $nivel = $_POST['nivel'];
        $horas = $_POST['horas'];
        $valorHora = 0;

        
        switch ($nivel) {
            case 1: $valorHora = 12.00; break;
            case 2: $valorHora = 17.00; break;
            case 3: $valorHora = 25.00; break;
        }

        $salario = $horas * $valorHora;
        echo "<h3>Resultado:</h3>";
        echo "Nível: $nivel <br>";
        echo "Horas: $horas <br>";
        echo "Salário Total: R$ " . number_format($salario, 2, ',', '.');
    }
    ?>
</body>
</html>