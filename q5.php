<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action = "q5.php" method = "post">
nome do aluno : <input type="text" name = "nomeDoaluno"><br>
numero 1 : <input type = "number" name = "nota1"><br>
numero 2 : <input type = "number" name = "nota2"><br>
numero 3 : <input type = "number" name = "nota3"><br>
<input type ="submit" value = "enviar" name = "operador">
</form>
<?php
if(isset($_POST["operador"])){
    $nomeDoaluno = $_POST["nomeDoaluno"];
    $nota1 = $_POST["nota1"];
    $nota2 = $_POST["nota2"];
    $nota3 = $_POST["nota3"];
    $media = ($nota1 + $nota2 + $nota3) / 3;
    echo "Aluno:". $nomeDoaluno ."<br>";
    echo "Nota 1:" . $nota1 . "<br>";
    echo "Nota 2:" . $nota2 . "<br>";
    echo "Nota 3:" . $nota3 . "<br>";
    echo "Média: " . number_format($media, 2, ',', '.') . "<br>";
if($media >= 7){
echo"aluno aprovado";
} else{
echo"aluno reprovado";
}
}
?>

</body>
</html>
