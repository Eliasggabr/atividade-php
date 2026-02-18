<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $n1 = (float)$_POST['n1'];
    $n2 = (float)$_POST['n2'];
    $n3 = (float)$_POST['n3'];

$media = ($n1 + $n2 + $n3) / 3;
$media_formatada = number_format($media, 1); 
if ($media >= 7) {
$mencao = "Aprovado";
} elseif ($media <= 5) {
$mencao = "Reprovado";
} else {
$mencao = "Recuperação";
} 
echo "O aluno $nome obteve a média $media_formatada e sua menção é: $mencao.";
}
?>