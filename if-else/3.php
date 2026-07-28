<?php
$numero1 = 10;
$numero2 = 5;
$operacao = "*"; 
switch ($operacao) {
    case "+":
        echo "Resultado: " . ($numero1 + $numero2);
        break;
    case "-":
        echo "Resultado: " . ($numero1 - $numero2);
        break;
    case "*":
        echo "Resultado: " . ($numero1 * $numero2);
        break;
    case "/":
        if ($numero2 != 0) {
            echo "Resultado: " . ($numero1 / $numero2);
        } else {
            echo "Não existe divisão por zero inteligência";
        }
        break;
    default:
        echo "Operação Inválida.";
        break;
}
?>