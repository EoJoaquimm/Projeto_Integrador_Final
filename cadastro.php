<?php
session_start();
include('conexao.php');

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = trim($_POST['usuario']);
    $senha = $_POST['senha'];
    $confirmar = $_POST['confirmar'];
    $tipo = $_POST['tipo'];

    // Validações básicas
    if (empty($usuario) || empty($senha) || empty($confirmar) || empty($tipo)) {
        $erro = "Preencha todos os campos!";
    } elseif ($senha !== $confirmar) {
        $erro = "As senhas não coincidem!";
    } elseif (strlen($senha) < 6 || !preg_match('/[0-9]/', $senha) || !preg_match('/[A-Z]/', $senha)) {
        $erro = "A senha deve ter pelo menos 6 caracteres, uma letra maiúscula e um número!";
    } else {
        // Verificar se já existe usuário
        $sql = "SELECT id FROM usuarios WHERE usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $erro = "Usuário já existe!";
        } else {
            // Criar hash da senha
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            // Inserir no banco
            $sql = "INSERT INTO usuarios (usuario, senha, tipo) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $usuario, $senha_hash, $tipo);

            if ($stmt->execute()) {
                $sucesso = "✅ Cadastro realizado com sucesso! Vá para o login.";
            } else {
                $erro = "Erro ao cadastrar usuário.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Cadastro de Usuário</title>
<link rel="stylesheet" href="style.css">
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #ff9800, #ffcc80);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .container {
        background: #fff;
        border-radius: 14px;
        padding: 40px;
        width: 380px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        text-align: center;
        animation: fadeIn 0.6s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    h1 {
        color: #333;
        margin-bottom: 25px;
        font-weight: 600;
    }
    input, select {
        width: 90%;
        padding: 12px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
    }
    .box-orange {
        width: 95%;
        background-color: #ff9800;
        color: white;
        border: none;
        padding: 12px;
        cursor: pointer;
        border-radius: 6px;
        font-size: 16px;
        transition: background 0.3s;
        margin-top: 10px;
    }
    .box-orange:hover {
        background-color: #e68a00;
    }
    a {
        display: block;
        margin-top: 15px;
        color: #007BFF;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
    .erro {
        color: red;
        font-weight: 600;
        margin-top: 10px;
    }
    .sucesso {
        color: green;
        font-weight: 600;
        margin-top: 10px;
    }
</style>
</head>
<body>
<div class="container">
    <h1>Cadastro de Usuário</h1>
    <form method="POST" autocomplete="off">
        <input type="text" name="usuario" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <input type="password" name="confirmar" placeholder="Confirmar Senha" required>
        <select name="tipo" required>
            <option value="">Selecione o tipo</option>
            <option value="motorista">Motorista</option>
            <option value="aluno">Aluno</option>
            <option value="outros">Outros</option>
        </select>
        <button type="submit" class="box-orange">Cadastrar</button>
    </form>

    <?php 
    if (!empty($erro)) echo "<p class='erro'>$erro</p>";
    if (!empty($sucesso)) echo "<p class='sucesso'>$sucesso</p>";
    ?>

    <a href="login.php">Ir para Login</a>
</div>
</body>
</html>
