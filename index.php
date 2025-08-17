<?php

// QUESTÃO 1
echo "Atividade 1 <br>";
$valores = [35, 22, 12, 45, 6];

foreach ($valores as $valor){
    if ($valor >= 30) {
        echo "$valor tem uma temperatura alta <br>";
    } elseif ($valor <= 15) {
        echo "$valor tem uma Temperatura baixa <br>";
    } else {
        echo "$valor tem uma Temperatura normal <br>";
    }
}

$soma = array_sum($valores);
$mediadasoma = $soma / 2;

echo "<br>A média da soma é: $mediadasoma<br>";

// QUESTÃO 2
echo "<br>Atividade 2<br>";

$num = 5;

for ($i = 1; $i <= 10; $i++) {
    $resultado = $num * $i;

    if ($resultado % 2 == 0) {
        $parouimpar = "par";
    } else {
        $parouimpar = "ímpar";
    }

    echo "$num x $i = $resultado → $parouimpar<br>";
}

// QUESTÃO 3
echo "<br><br>Atividade 3<br>";

$prod1 = 30;
$prod2 = 55;
$prod3 = 15;
$prod4 = 102;
$prod5 = 34;

$total = $prod1 + $prod2 + $prod3 + $prod4 + $prod5;
echo "Gasto total da compra:$total";

if ($total > 200) {

    $desconto = $total * 0.10;

    $totalComDesconto = $total - $desconto;
    echo "<br>O valor com o desconto é: $totalComDesconto<br>";
}

// QUESTÃO 4
echo "<br><br>Atividade 4<br>";

$idades = [13, 73, 5, 33, 17];

foreach ($idades as $idade) {
    switch (true) {
        case ($idade <= 13):
            $classificacao = "Criança";
            break;

        case ($idade >= 14 && $idade <= 19):
            $classificacao = "Adolescente";
            break;

        case ($idade >= 20 && $idade <= 59):
            $classificacao = "Adulto";
            break;

        default:
            $classificacao = "Idoso";
    }
    echo "Idade: $idade → $classificacao<br>";
}
?>