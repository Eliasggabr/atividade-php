<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Idade - 75 Pessoas</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; }
        input { margin-bottom: 5px; }
        .resultado { padding: 5px; border-bottom: 1px solid #eee; }
        .maior { color: green; font-weight: bold; }
        .menor { color: red; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>Verificador de Idade (75 Pessoas)</h2>

    <?php
    $totalPessoas = 75;
    
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<h3>Resultados:</h3>";
        for ($i = 1; $i <= $totalPessoas; $i++) {
            
            $idade = $_POST['idade'][$i-1];
            
            if ($idade >= 18) {
                echo "<div class='resultado'>Pessoa $i ($idade anos): <span class='maior'>Maior de idade</span></div>";
            } else {
                echo "<div class='resultado'>Pessoa $i ($idade anos): <span class='menor'>Menor de idade</span></div>";
            }
        }
        echo "<br><a href='".$_SERVER['PHP_SELF']."'>Verificar Novamente</a>";
    } else {
        
        echo "<form method='post' action='".$_SERVER['PHP_SELF']."'>";
        for ($i = 1; $i <= $totalPessoas; $i++) {
            echo "Pessoa $i: <input type='number' name='idade[]' min='0' max='120' required> <br>";
        }
        echo "<br><input type='submit' value='Verificar Idades'>";
        echo "</form>";
    }
    ?>
</div>
</body>
</html>