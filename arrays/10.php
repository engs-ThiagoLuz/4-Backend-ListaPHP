<?php
$pessoa = [
    "nome"   => "Lucas",
    "idade"  => 22,
    "cidade" => "Curitiba",
    "tchola" => "Sim" 
];

echo "Nome: " . $pessoa['nome'] . "\n";
echo "Idade: " . $pessoa['idade'] . " anos\n";
echo "Cidade: " . $pessoa['cidade'] . "\n";
echo "Tchola: " . $pessoa['tchola'] . "\n";

echo "\n";

foreach ($pessoa as $chave => $valor) {
    echo ucfirst($chave) . ": " . $valor . "\n";
}
?>