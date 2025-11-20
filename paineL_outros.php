<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['usuario']) || !in_array($_SESSION['tipo'], ['outros', 'admin'])) {
    header("Location: login.php");
    exit;
}

// --- Funções de liberação e admin ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Liberar lugar individual
    if (isset($_POST['liberar_id'])) {
        $id = $_POST['liberar_id'];
        $sql = "UPDATE lugares SET aluno_id = NULL WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    // Admin: liberar todos
    if (isset($_POST['reset_lugares']) && $_SESSION['tipo'] === 'admin') {
        $conn->query("UPDATE lugares SET aluno_id = NULL");
    }

    // Admin: excluir usuário
    if (isset($_POST['delete_user']) && $_SESSION['tipo'] === 'admin') {
        $id = $_POST['delete_user'];
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    // Admin: criar novo usuário
    if (isset($_POST['novo_usuario']) && $_SESSION['tipo'] === 'admin') {
        $usuario = trim($_POST['novo_usuario']);
        $senha = password_hash($_POST['nova_senha'], PASSWORD_DEFAULT);
        $tipo = $_POST['tipo_usuario'];
        if (!empty($usuario) && !empty($_POST['nova_senha'])) {
            $stmt = $conn->prepare("INSERT INTO usuarios (usuario, senha, tipo) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $usuario, $senha, $tipo);
            $stmt->execute();
        }
    }
}

// Buscar lugares
$sql = "SELECT l.id, l.numero_lugar, u.usuario AS aluno
        FROM lugares l
        LEFT JOIN usuarios u ON l.aluno_id = u.id
        ORDER BY l.numero_lugar ASC";
$lugares = $conn->query($sql);

// Buscar usuários (apenas se admin)
if ($_SESSION['tipo'] === 'admin') {
    $usuarios = $conn->query("SELECT id, usuario, tipo FROM usuarios ORDER BY tipo, usuario ASC");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel - Tô Aqui!</title>
<link rel="stylesheet" href="style.css">
<style>
.table-container {
  max-height: 400px;
  overflow-y: auto;
  margin-top: 15px;
  border: 2px solid #ccc;
  border-radius: 10px;
  background: #fff;
}
table { width: 100%; border-collapse: collapse; text-align: center; }
th, td { border: 1px solid #ddd; padding: 8px; }
th { background-color: #ffb347; color: #222; }
.admin-section {
  margin-top: 30px;
  padding: 15px;
  background: #fff7e6;
  border-radius: 10px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
h2 { text-align: center; }
</style>
</head>
<body>
<div class="container">
  <div id="logo-section">
    <img src="logotoaqui2.png" alt="Logo Tô Aqui">
  </div>

  <h1>Bem-vindo, <?= htmlspecialchars($_SESSION['usuario']) ?>!</h1>
  <h2>Gerenciar Lugares</h2>

  <!-- Painel de Lugares -->
  <?php if ($_SESSION['tipo'] === 'admin'): ?>
  <form method="POST" style="text-align:center; margin-bottom:10px;">
    <button type="submit" name="reset_lugares" class="box-orange" onclick="return confirm('Liberar todos os lugares?')">Liberar Todos</button>
  </form>
  <?php endif; ?>

  <div class="table-container">
    <table>
      <tr><th>Lugar</th><th>Aluno</th><th>Ação</th></tr>
      <?php while ($row = $lugares->fetch_assoc()): ?>
      <tr>
        <td><?= $row['numero_lugar'] ?></td>
        <td><?= $row['aluno'] ?? "Disponível" ?></td>
        <td>
          <?php if ($row['aluno']): ?>
            <form method="POST" style="margin:0;">
              <input type="hidden" name="liberar_id" value="<?= $row['id'] ?>">
              <button type="submit" class="box-orange">Liberar</button>
            </form>
          <?php else: ?> - <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- Seção ADMIN -->
  <?php if ($_SESSION['tipo'] === 'admin'): ?>
  <div class="admin-section">
    <h2>👑 Painel do Administrador</h2>

    <!-- Cadastrar novo usuário -->
    <h3 style="text-align:center;">Cadastrar Novo Usuário</h3>
    <form method="POST" style="text-align:center; margin-bottom:20px;">
      <input type="text" name="novo_usuario" placeholder="Usuário" required>
      <input type="password" name="nova_senha" placeholder="Senha" required>
      <select name="tipo_usuario">
        <option value="outros">Outros</option>
        <option value="aluno">Aluno</option>
        <option value="motorista">Motorista</option>
        <option value="admin">Admin</option>
      </select>
      <button type="submit" class="box-orange">Cadastrar</button>
    </form>

    <!-- Gerenciar usuários -->
    <h3 style="text-align:center;">Usuários Cadastrados</h3>
    <div class="table-container">
      <table>
        <tr><th>ID</th><th>Usuário</th><th>Tipo</th><th>Ação</th></tr>
        <?php while ($u = $usuarios->fetch_assoc()): ?>
        <tr>
          <td><?= $u['id'] ?></td>
          <td><?= htmlspecialchars($u['usuario']) ?></td>
          <td><?= htmlspecialchars($u['tipo']) ?></td>
          <td>
            <?php if ($u['tipo'] !== 'admin'): ?>
              <form method="POST" style="margin:0;">
                <input type="hidden" name="delete_user" value="<?= $u['id'] ?>">
                <button type="submit" class="box-orange" onclick="return confirm('Excluir este usuário?')">Excluir</button>
              </form>
            <?php else: ?> - <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>
  <?php endif; ?>

  <a href="logout.php" class="box-orange" style="margin-top:20px;display:inline-block;">Sair</a>

  <div id="footer-section">
    <img src="brasil.jpg" alt="Brasil">
    <h3>Versão 1.0.0</h3>
  </div>
</div>
</body>
</html>
