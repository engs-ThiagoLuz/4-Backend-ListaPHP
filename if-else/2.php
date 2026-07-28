<?php
$dinheiro = 18219; 

if ($dinheiro < 2000) {
    echo "Pobre";
} elseif ($dinheiro < 20000) {
    echo "Classe Média";
} elseif ($dinheiro < 500000) {
    echo "Riquinho";
} elseif ($dinheiro < 1000000000) {
    echo "Ricão";
} else {
    echo "Elon Musk";
}
?>