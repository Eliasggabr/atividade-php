<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Seleção Militar</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .pessoa-item { border-bottom: 1px solid #ccc; padding: 10px 0; }
        .apto { color: green; font-weight: bold; }
        .inapto { color: red; font-weight: bold; }
        .resumo { margin-top: 20px; padding: 10px; background-color: #f4f4f4; }
    </style>
</head>
<body>

<h2>Cadastro de Seleção Militar</h2>

<?php

$n = 3; 


$totalAptos = 0;
$totalInaptos = 0;
$resultados = [];


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cadastrar'])) {
    for ($i = 0; $i < $n; $i++) {
        $nome = $_POST["nome"][$i];
        $sexo = $_POST["sexo"][$i];
        $idade = (int)$_POST["idade"][$i];
        $saude = $_POST["saude"][$i];

       
        if ($sexo == 'M' && $idade == 18 && $saude == 'boa') {
            $status = "<span class='apto'>Apto</span>";
            $totalAptos++;
        } else {
            $status = "<span class='inapto'>Inapto</span>";
            $totalInaptos++;
        }

        $resultados[] = "$nome: $status";
    }
}
?>


<form method="post" action="">
    <?php for ($i = 0; $i < $n; $i++): ?>
        <fieldset>
            <legend>Pessoa <?php echo $i + 1; ?></legend>
            <label>Nome:</label> <input type="text" name="nome[]" required><br><br>
            <label>Sexo:</label>
            <select name="sexo[]">
                <option value="M">Masculino</option>
                <option value="F">Feminino</option>
            </select>
            <label>Idade:</label> <input type="number" name="idade[]" required style="width:50px;">
            <label>Saúde:</label>
            <select name="saude[]">
                <option value="boa">Boa</option>
                <option value="ruim">Ruim</option>
            </select>
        </fieldset>
        <br>
    <?php endfor; ?>
    <button type="submit" name="cadastrar">Processar Cadastro</button>
</form>


<?php if (!empty($resultados)): ?>
    <div class="resumo">
        <h3>Resultados:</h3>
        <ul>
            <?php foreach ($resultados as $res): ?>
                <li><?php echo $res; ?></li>
            <?php endforeach; ?>
        </ul>
        <p><strong>Total Aptos:</strong> <?php echo $totalAptos; ?></p>
        <p><strong>Total Inaptos:</strong> <?php echo $totalInaptos; ?></p>
    </div>
<?php endif; ?>

</body>
</html>