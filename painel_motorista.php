<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] != 'motorista') {
    header("Location: login.php");
    exit;
}

// Consulta alunos e seus lugares
$sql = "SELECT u.usuario, l.numero_lugar
        FROM usuarios u
        LEFT JOIN lugares l ON u.id = l.aluno_id
        WHERE u.tipo = 'aluno'
        ORDER BY l.numero_lugar ASC";
$result = $conn->query($sql);

// Mensagem de boas-vindas dinâmica
$mensagem = "Bem-vindo, " . htmlspecialchars($_SESSION['usuario']) . "!";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel do Motorista - Tô Aqui!</title>
<link rel="stylesheet" href="style.css">
<style>
body {
  background-color: #fdfdfd;
}
.container {
  max-width: 900px;
  margin: 0 auto;
  text-align: center;
}
#logo-section img {
  width: 160px;
  margin-top: 15px;
}
.table-container {
  max-height: 400px;
  overflow-y: auto;
  border: 2px solid #ccc;
  border-radius: 10px;
  margin-top: 20px;
  background: #fff;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
table {
  width: 100%;
  border-collapse: collapse;
  text-align: center;
}
th, td {
  border: 1px solid #ddd;
  padding: 10px;
}
th {
  background-color: #ffb347;
  color: #222;
}
h1, h2 {
  color: #333;
  text-align: center;
}
.alerta {
  background: #d4edda;
  color: #155724;
  padding: 10px;
  margin: 15px auto;
  border-radius: 8px;
  width: 80%;
  border: 1px solid #c3e6cb;
  display: none;
}
#footer-section {
  margin-top: 25px;
}
#footer-section img {
  width: 60px;
}
</style>
<script>
function mostrarMensagem(texto) {
  const alerta = document.getElementById('alerta');
  alerta.innerText = texto;
  alerta.style.display = 'block';
  setTimeout(() => alerta.style.display = 'none', 3000);
}
</script>
</head>
<body onload="mostrarMensagem('<?= $mensagem ?>')">

<div class="container">
  <div id="logo-section">
    <img src="logotoaqui2.png" alt="Logo Tô Aqui">
  </div>

  <div id="alerta" class="alerta"></div>

  <h1><?= $mensagem ?></h1>
  <h2>Lista de Alunos e Lugares</h2>

  <div class="table-container">
    <table>
      <tr><th>Aluno</th><th>Lugar</th></tr>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['usuario']) ?></td>
        <td><?= $row['numero_lugar'] ?? "Não alocado" ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <a href="logout.php" class="box-orange" style="margin-top:20px;display:inline-block;">Sair</a>

  <div id="footer-section">
    <img src="brasil.jpg" alt="Brasil">
    <h3>Versão 1.0.0</h3>
  </div>
</div>
</body>
</html>
