<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Classificação de Estudante</title>
</head>
<body>
    <h2>Formulário de Notas</h2>
    <form method="post" action="">
        Nome: <input type="text" name="nome" required><br><br>
        Matrícula: <input type="text" name="matricula" required><br><br>
        Nota 1: <input type="number" step="0.1" name="n1" min="0" max="10" required><br><br>
        Nota 2: <input type="number" step="0.1" name="n2" min="0" max="10" required><br><br>
        Nota 3: <input type="number" step="0.1" name="n3" min="0" max="10" required><br><br>
        <input type="submit" name="calcular" value="Calcular">
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        $nome = $_POST['nome'];
        $matricula = $_POST['matricula'];
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        $n3 = $_POST['n3'];

        
        $media = ($n1 + $n2 + $n3) / 3;
        $classificacao = '';

        
        if ($media >= 8) $classificacao = 'A';
        elseif ($media >= 7) $classificacao = 'B';
        elseif ($media >= 6) $classificacao = 'C';
        elseif ($media >= 5) $classificacao = 'D';
        else $classificacao = 'R';

        echo "<h3>Resultado:</h3>";
        echo "Estudante: $nome (Matrícula: $matricula)<br>";
        echo "Nota Final: " . number_format($media, 2) . "<br>";
        echo "Classificação: <strong>$classificacao</strong>";
    }
    ?>
</body>
</html>