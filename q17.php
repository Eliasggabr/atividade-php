<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Contador de Números</title>
</head>
<body>
    <h2>Digite 80 números separados por espaço:</h2>
    <form method="post">
        <textarea name="numeros" rows="10" cols="30" required></textarea><br><br>
        <input type="submit" value="Calcular">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['numeros'])) {
        
        $numeros = preg_split('/\s+/', trim($_POST['numeros']));
        $contador = 0;

        foreach ($numeros as $num) {
            
            if (is_numeric($num) && $num >= 10 && $num <= 150) {
                $contador++;
            }
        }
        echo "<h3>Total de números no intervalo [10, 150]: $contador</h3>";
    }
    ?>
</body>
</html>