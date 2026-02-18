<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Troca de Variáveis</title>
</head>
<body>
    <h2>Troca de Valores</h2>
    <form action ="q6.php" method="post">
        <label>Valor A:</label>
        <input type="number" name="valorA" required><br><br>
        <label>Valor B:</label>
        <input type="number" name="valorB" required><br><br>
        <input type="submit" name="trocar" value="Trocar Valores">
    </form>

    <?php
    if (isset($_POST['trocar'])) {
        
        $a = $_POST["valorA"];
        $b = $_POST["valorB"];

        echo "<h3>Antes: A = $a, B = $b</h3>";

        
        $temp = $a;
        $a = $b;
        $b = $temp;

        echo "<h3>Depois: A = $a, B = $b</h3>";
    }
    ?>
</body>
</html>