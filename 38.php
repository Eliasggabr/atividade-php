<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de Média Ponderada</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .resultado { margin-top: 20px; padding: 15px; background: #f4f4f4; border-left: 5px solid #2ecc71; }
    </style>
</head>
<body>
    <h2>Portal do Aluno - Ciência da Computação</h2>
    <p>Insira as notas (0 a 10) para calcular a média final:</p>

    <form method="POST" action="">
        <label>Trabalho de Laboratório (Peso 2):</label><br>
        <input type="number" step="0.1" name="n1" min="0" max="10" required><br><br>

        <label>Avaliação Semestral (Peso 3):</label><br>
        <input type="number" step="0.1" name="n2" min="0" max="10" required><br><br>

        <label>Exame Final (Peso 5):</label><br>
        <input type="number" step="0.1" name="n3" min="0" max="10" required><br><br>

        <button type="submit" name="calcular">Calcular Média Final</button>
    </form>

    <?php
    if (isset($_POST['calcular'])) {
        
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        $n3 = $_POST['n3'];

        
        $soma_pesos = 2 + 3 + 5;
        $media_final = (($n1 * 2) + ($n2 * 3) + ($n3 * 5)) / $soma_pesos;

        
        $situacao = ($media_final >= 6) ? "Aprovado" : "Em Recuperação";
        $cor = ($media_final >= 6) ? "green" : "red";

        echo "<div class='resultado'>";
        echo "<h3>Boletim</h3>";
        echo "Média Final: <strong>" . number_format($media_final, 1, ',', '.') . "</strong><br>";
        echo "Status: <span style='color:$cor; font-weight:bold;'>$situacao</span>";
        echo "</div>";
    }
    ?>
</body>
</html>