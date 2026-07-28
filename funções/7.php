<?php
function calcularEInspirar($num1, $num2) {
    $soma = $num1 + $num2;
    $subtracao = $num1 - $num2;
    $frase = "Como dizia Aristóteles, Só sei que nada sei.";

    return [
        'soma' => $soma,
        'subtracao' => $subtracao,
        'frase' => $frase
    ];
}

$resultado = calcularEInspirar(15, 15);

echo "Soma: " . $resultado['soma'] . "\n";
echo "Subtração: " . $resultado['subtracao'] . "\n";
echo "Mensagem: " . $resultado['frase'];
?>