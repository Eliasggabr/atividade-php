<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Peso Ideal</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 50%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-group { margin-bottom: 15px; }
        label { display: inline-block; width: 100px; }
    </style>
</head>
<body>

<h2>Calculadora de Peso Ideal</h2>

<form method="post" action="">
    <div class="form-group">
        <label>Nome:</label>
        <input type="text" name="nome" required>
    </div>
    <div class="form-group">
        <label>Sexo:</label>
        <select name="sexo" required>
            <option value="M">Masculino</option>
            <option value="F">Feminino</option>
        </select>
    </div>
    <div class="form-group">
        <label>Altura (m):</label>
        <input type="number" name="altura" step="0.01" placeholder="Ex: 1.75" required>
    </div>
    <div class="form-group">
        <label>Idade:</label>
        <input type="number" name="idade" required>
    </div>
    <button type="submit" name="calcular">Calcular Peso Ideal</button>
</form>

<?php
if (isset($_POST['calcular'])) {
    $nome = $_POST['nome'];
    $sexo = $_POST['sexo'];
    $altura = floatval($_POST['altura']);
    $idade = intval($_POST['idade']);
    $pesoIdeal = 0;

    
    if ($sexo == 'M') {
        $pesoIdeal = (72.7 * $altura) - 58;
    } else {
        $pesoIdeal = (62.1 * $altura) - 44.7;
    }

    echo "<h3>Resultado</h3>";
    echo "<table>";
    echo "<tr><th>Nome</th><td>$nome</td></tr>";
    echo "<tr><th>Sexo</th><td>" . ($sexo == 'M' ? 'Masculino' : 'Feminino') . "</td></tr>";
    echo "<tr><th>Altura</th><td>" . number_format($altura, 2, ',', '.') . " m</td></tr>";
    echo "<tr><th>Idade</th><td>$idade anos</td></tr>";
    echo "<tr><th>Peso Ideal</th><td><strong>" . number_format($pesoIdeal, 2, ',', '.') . " kg</strong></td></tr>";
    echo "</table>";
}
?>

</body>
</html>