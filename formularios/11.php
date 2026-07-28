<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cálculo de IMC</title>
</head>
<body>

    <h2>Calculadora de IMC</h2>
    <form method="POST">
        <label>Peso (kg):</label><br>
        <input type="number" step="0.1" name="peso" required><br><br>

        <label>Altura (m):</label><br>
        <input type="number" step="0.01" name="altura" placeholder="Ex: 1.75" required><br><br>

        <button type="submit" name="calcular">Calcular IMC</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['calcular'])) {
        $peso = (float) $_POST['peso'];
        $altura = (float) $_POST['altura'];

        if ($altura > 0) {
            $imc = $peso / ($altura * $altura);
            $imcFormatado = number_format($imc, 2, ',', '.');
            
            echo "<h3>Seu IMC é: $imcFormatado</h3>";
        } else {
            echo "<p style='color:red;'>A altura deve ser maior que zero.</p>";
        }
    }
    ?>

</body>
</html>