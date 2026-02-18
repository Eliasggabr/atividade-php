<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Classificação de Nadador</title>
</head>
<body>
    <h2>Classificador de Categoria de Nadador</h2>
    <form method="post" action="">
        <label>Digite a idade do nadador:</label>
        <input type="number" name="idade" required>
        <input type="submit" value="Classificar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $idade = $_POST['idade'];
        $categoria = "";

        
        if ($idade >= 5 && $idade <= 7) {
            $categoria = "Infantil A";
        } elseif ($idade >= 8 && $idade <= 10) {
            $categoria = "Infantil B";
        } elseif ($idade >= 11 && $idade <= 13) {
            $categoria = "Juvenil A";
        } elseif ($idade >= 14 && $idade <= 17) {
            $categoria = "Juvenil B";
        } elseif ($idade >= 18 && $idade <= 25) {
            $categoria = "Sênior";
        } else {
            $categoria = "idade fora da faixa etária";
        }

        echo "<h3>O nadador de $idade anos se enquadra na categoria: $categoria</h3>";
    }
    ?>
</body>
</html>