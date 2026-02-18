<?php

$precoCusto = 100.00; 
$percentualAcrecimo = 50; 

$valorVenda = $precoCusto + ($precoCusto * ($percentualAcrecimo / 100));


echo "Preço de Custo: R$ " . number_format($precoCusto, 2, ',', '.') . "<br>";
echo "Percentual de Acréscimo: " . $percentualAcrecimo . "%<br>";
echo "Valor de Venda: R$ " . number_format($valorVenda, 2, ',', '.');
?>