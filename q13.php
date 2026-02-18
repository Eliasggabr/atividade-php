<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Verificador de Número</title>
</head>
<body>
    <form method="post" action="">
        <label>Digite um número:</label>
        <input type="number" name="numero" required>
        <input type="submit" value="Verificar">
    </form>

    <?php
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $numero = $_POST['numero'];

        
        if ($numero > 10) {
            echo "<p style='color: green;'>O número $numero é maior que 10.</p>";
        } else {
            echo "<p style='color: red;'>O número $numero não é maior que 10.</p>";
        }
    }
    ?>
</body>
</html>