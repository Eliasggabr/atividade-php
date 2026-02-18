<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Salário</title>
    <style>
        table { border-collapse: collapse; width: 50%; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2>Formulário de Funcionário</h2>
<form method="post" action="">
    <label>Nome:</label><br>
    <input type="text" name="nome" required><br><br>
    
    <label>Idade:</label><br>
    <input type="number" name="idade" required><br><br>
    
    <label>Sexo:</label><br>
    <input type="radio" name="sexo" value="M" checked> Masculino
    <input type="radio" name="sexo" value="F"> Feminino<br><br>
    
    <label>Salário Fixo (R$):</label><br>
    <input type="number" step="0.01" name="salario" required><br><br>
    
    <input type="submit" value="Calcular Salário Líquido">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $sexo = $_POST['sexo'];
    $salarioFixo = $_POST['salario'];
    
    
    $desconto = $salarioFixo * 0.10;
    $salarioLiquido = $salarioFixo - $desconto;
    
   
    echo "<h3>Resultado</h3>";
    echo "<table>";
    echo "<tr><th>Nome</th><td>$nome</td></tr>";
    echo "<tr><th>Idade</th><td>$idade</td></tr>";
    echo "<tr><th>Sexo</th><td>$sexo</td></tr>";
    echo "<tr><th>Salário Fixo</th><td>R$ " . number_format($salarioFixo, 2, ',', '.') . "</td></tr>";
    echo "<tr><th>Desconto (10%)</th><td>R$ " . number_format($desconto, 2, ',', '.') . "</td></tr>";
    echo "<tr><th>Salário Líquido</th><td><strong>R$ " . number_format($salarioLiquido, 2, ',', '.') . "</strong></td></tr>";
    echo "</table>";
}
?>

</body>
</html>