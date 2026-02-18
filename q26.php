<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conversor de Números</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .resultado { margin-top: 20px; font-weight: bold; }
        .invalido { color: red; }
        .valido { color: green; }
    </style>
</head>
<body>

    <h2>Digite um número de 1 a 5</h2>
    <form method="POST" action="">
        <input type="number" name="numero" min="1" max="10" required>
        <button type="submit">Enviar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $num = $_POST['numero'];
        $extenso = "";
        $erro = "";

        switch ($num) {
            case 1:
                $extenso = "um";
                break;
            case 2:
                $extenso = "dois";
                break;
            case 3:
                $extenso = "três";
                break;
            case 4:
                $extenso = "quatro";
                break;
            case 5:
                $extenso = "cinco";
                break;
            default:
                $erro = "número inválido";
                break;
        }

        echo "<div class='resultado'>";
        if ($erro) {
            echo "<span class='invalido'>$erro</span>";
        } else {
            echo "O número por extenso é: <span class='valido'>$extenso</span>";
        }
        echo "</div>";
    }
    ?>

</body>
</html>