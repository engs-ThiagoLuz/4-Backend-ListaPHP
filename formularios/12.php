<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Calculadora HTML</title>
</head>
<body>

    <h2>Calculadora</h2>
    <form method="POST">
        <label>Número 1:</label><br>
        <input type="number" step="any" name="num1" required><br><br>

        <label>Número 2:</label><br>
        <input type="number" step="any" name="num2" required><br><br>

        <button type="submit" name="operacao" value="somar">Somar</button>
        <button type="submit" name="operacao" value="subtrair">Subtrair</button>
        <button type="submit" name="operacao" value="multiplicar">Multiplicar</button>
        <button type="submit" name="operacao" value="dividir">Dividir</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['operacao'])) {
        $num1 = (float) $_POST['num1'];
        $num2 = (float) $_POST['num2'];
        $operacao = $_POST['operacao'];
        $resultado = 0;
        $valido = true;

        switch ($operacao) {
            case 'somar':
                $resultado = $num1 + $num2;
                break;
            case 'subtrair':
                $resultado = $num1 - $num2;
                break;
            case 'multiplicar':
                $resultado = $num1 * $num2;
                break;
            case 'dividir':
                if ($num2 != 0) {
                    $resultado = $num1 / $num2;
                } else {
                    echo "<p style='color:red;'>Não existe divido por zero.</p>";
                    $valido = false;
                }
                break;
        }

        if ($valido) {
            echo "<h3>Resultado: $resultado</h3>";
        }
    }
    ?>

</body>
</html>