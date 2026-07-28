<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Aluno</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .cartao {
            border: 2px solid #333;
            border-radius: 8px;
            padding: 20px;
            max-width: 400px;
            background-color: #f9f9f9;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
        }
        .cartao h3 { margin-top: 0; color: #2c3e50; border-bottom: 1px solid #ccc; padding-bottom: 5px; }
        .campo { margin-bottom: 8px; }
        .rotulo { font-weight: bold; }
    </style>
</head>
<body>

    <h2>Formulário de Cadastro</h2>
    
    <form method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Telefone:</label><br>
        <input type="tel" name="telefone" required><br><br>

        <label>Data de Nascimento:</label><br>
        <input type="date" name="data_nascimento" required><br><br>

        <label>Cidade:</label><br>
        <input type="text" name="cidade" required><br><br>

        <label>Estado:</label><br>
        <input type="text" name="estado" maxlength="2" placeholder="UF" required><br><br>

        <label>Sexo:</label><br>
        <select name="sexo" required>
            <option value="">Selecione</option>
            <option value="Masculino">Masculino</option>
            <option value="Feminino">Feminino</option>
            <option value="Outro">Outro</option>
            <option value="Prefiro não informar">Prefiro não informar</option>
        </select><br><br>

        <label>Curso:</label><br>
        <input type="text" name="curso" required><br><br>

        <label>Observações:</label><br>
        <textarea name="observacoes" rows="4" cols="30"></textarea><br><br>

        <button type="submit" name="cadastrar">Enviar Cadastro</button>
    </form>

    <hr>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar'])) {
        $nome = htmlspecialchars($_POST['nome']);
        $email = htmlspecialchars($_POST['email']);
        $telefone = htmlspecialchars($_POST['telefone']);
        $dataNasc = date('d/m/Y', strtotime($_POST['data_nascimento']));
        $cidade = htmlspecialchars($_POST['cidade']);
        $estado = strtoupper(htmlspecialchars($_POST['estado']));
        $sexo = htmlspecialchars($_POST['sexo']);
        $curso = htmlspecialchars($_POST['curso']);
        $observacoes = nl2br(htmlspecialchars($_POST['observacoes']));

        echo "
        <div class='cartao'>
            <h3>🪪 Cartão de Cadastro</h3>
            <div class='campo'><span class='rotulo'>Nome:</span> $nome</div>
            <div class='campo'><span class='rotulo'>E-mail:</span> $email</div>
            <div class='campo'><span class='rotulo'>Telefone:</span> $telefone</div>
            <div class='campo'><span class='rotulo'>Data de Nasc.:</span> $dataNasc</div>
            <div class='campo'><span class='rotulo'>Localidade:</span> $cidade / $estado</div>
            <div class='campo'><span class='rotulo'>Sexo:</span> $sexo</div>
            <div class='campo'><span class='rotulo'>Curso:</span> $curso</div>
            <div class='campo'><span class='rotulo'>Observações:</span><br>" . ($observacoes ?: "Nenhuma") . "</div>
        </div>
        ";
    }
    ?>

</body>
</html>