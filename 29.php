<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Mês</title>
</head>
<body>
    <h2>Digite o número do mês (1 a 12)</h2>
    
    <form method="post" action="">
        <input type="number" name="mes" min="1" max="12" required>
        <input type="submit" value="Verificar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numeroMes = $_POST['mes'];

        switch ($numeroMes) {
            case 1: $nomeMes = "Janeiro"; break;
            case 2: $nomeMes = "Fevereiro"; break;
            case 3: $nomeMes = "Março"; break;
            case 4: $nomeMes = "Abril"; break;
            case 5: $nomeMes = "Maio"; break;
            case 6: $nomeMes = "Junho"; break;
            case 7: $nomeMes = "Julho"; break;
            case 8: $nomeMes = "Agosto"; break;
            case 9: $nomeMes = "Setembro"; break;
            case 10: $nomeMes = "Outubro"; break;
            case 11: $nomeMes = "Novembro"; break;
            case 12: $nomeMes = "Dezembro"; break;
            default: $nomeMes = "Inválido"; break;
        }

        
        if ($nomeMes == "Inválido") {
            echo "<h3>O mês número $numeroMes é: <span style='color:red;'>$nomeMes</span></h3>";
        } else {
            echo "<h3>O mês número $numeroMes é: <strong>$nomeMes</strong></h3>";
        }
    }
    ?>
</body>
</html>