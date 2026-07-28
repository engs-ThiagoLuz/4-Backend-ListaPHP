<?php
$numeros = [4, 7, 12879.5];

foreach ($numeros as $numero) {
    $numeroFormatado = number_format($numero, ($numero == (int)$numero ? 0 : 1), ',', '.');
    echo "\nTabuada do $numeroFormatado:";

    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        
        $resultadoFormatado = number_format($resultado, ($resultado == (int)$resultado ? 0 : 1), ',', '.');
        
        echo " $numeroFormatado x $i = $resultadoFormatado /";
    }
    
    echo "\n";
}
?>