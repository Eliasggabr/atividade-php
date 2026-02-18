<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Classificador de Seguro</title>
</head>
<body>
    <h2>Cadastro de Seguro</h2>
    <form method="POST" action="">
        Nome: <input type="text" name="nome" required><br><br>
        Idade: <input type="number" name="idade" required><br><br>
        Grupo de Risco: 
        <select name="grupo">
            <option value="1">Grupo 1 (Baixo)</option>
            <option value="2">Grupo 2 (Médio)</option>
            <option value="3">Grupo 3 (Alto)</option>
        </select><br><br>
        <input type="submit" value="Verificar Categoria">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST['nome'];
        $idade = (int)$_POST['idade'];
        $grupo = (int)$_POST['grupo'];
        $categoria = "";
        $valido = true;

        
        if ($idade < 17 || $idade > 70) {
            echo "<p style='color:red;'>Erro: Idade fora da faixa permitida (17-70 anos).</p>";
            $valido = false;
        } else {
            
            if ($idade >= 17 && $idade <= 24) {
                $categoria = ($grupo == 1) ? "1" : (($grupo == 2) ? "2" : "3");
            } elseif ($idade >= 25 && $idade <= 40) {
                $categoria = ($grupo == 1) ? "4" : (($grupo == 2) ? "5" : "6");
            } else { // 41 a 70
                $categoria = ($grupo == 1) ? "7" : (($grupo == 2) ? "8" : "9");
            }
        }

        if ($valido) {
            echo "<h3>Resultado:</h3>";
            echo "Nome: $nome <br>";
            echo "Idade: $idade <br>";
            echo "Categoria: $categoria";
        }
    }
    ?>
</body>
</html>