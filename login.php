<?php
session_start();
include('conexao.php');

$erro = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $senha   = $_POST['senha'];

    // Consulta o usuário
    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Verifica senha com hash ou texto simples
        if (password_verify($senha, $row['senha']) || $senha === $row['senha']) {
            $_SESSION['usuario'] = $row['usuario'];
            $_SESSION['tipo']    = $row['tipo'];

            // 🔄 Redirecionamento conforme o tipo
            if ($row['tipo'] === 'aluno') {
                header("Location: painel_aluno.php");
                exit;
            } elseif ($row['tipo'] === 'motorista') {
                header("Location: painel_motorista.php");
                exit;
            } elseif ($row['tipo'] === 'outros') {
                header("Location: painel_outros.php");
                exit;
            } else {
                $erro = "Tipo de usuário desconhecido.";
            }
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "Usuário não encontrado!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login</title>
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
        width: 360px;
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
    input {
        width: 90%;
        padding: 12px;
        margin: 10px 0;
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
        margin-top: 15px;
    }
</style>
</head>
<body>
<div class="container">
  <h1>Login do Sistema</h1>
  <form method="POST" autocomplete="off">
    <input type="text" name="usuario" placeholder="Usuário" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit" class="box-orange">Entrar</button>
  </form>

  <?php if (!empty($erro)): ?>
      <p class="erro"><?= $erro ?></p>
  <?php endif; ?>

  <a href="cadastro.php">Cadastrar novo usuário</a>
</div>
</body>
</html>
