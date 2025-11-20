<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] != 'aluno') {
    header("Location: login.php");
    exit;
}

// Buscar ID do aluno logado
$sql = "SELECT id FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $_SESSION['usuario']);
$stmt->execute();
$result = $stmt->get_result();
$aluno = $result->fetch_assoc();
$aluno_id = $aluno['id'];

// Se o aluno escolheu um lugar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lugar_id'])) {
    $lugar_id = $_POST['lugar_id'];

    // Verifica se o lugar está disponível
    $sql = "SELECT aluno_id FROM lugares WHERE id = ? AND aluno_id IS NULL";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $lugar_id);
    $stmt->execute();
    $disponivel = $stmt->get_result();

    if ($disponivel->num_rows > 0) {
        // Atualiza o lugar com o ID do aluno
        $sql = "UPDATE lugares SET aluno_id = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $aluno_id, $lugar_id);
        $stmt->execute();
        $mensagem = "Lugar selecionado com sucesso!";
    } else {
        $mensagem = "Este lugar já foi ocupado!";
    }
}

// Buscar todos os lugares
$sql = "SELECT l.id, l.numero_lugar, u.usuario AS aluno
        FROM lugares l
        LEFT JOIN usuarios u ON l.aluno_id = u.id
        ORDER BY l.numero_lugar ASC";
$lugares = $conn->query($sql);

$boas_vindas = "Bem-vindo, " . htmlspecialchars($_SESSION['usuario']) . "!";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel do Aluno - Tô Aqui!</title>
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
.box-orange {
  background-color: #ffb347;
  color: #222;
  border: none;
  padding: 8px 14px;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.2s;
}
.box-orange:hover {
  background-color: #ff9f1a;
}
</style>
<script>
function mostrarMensagem(texto) {
  if (!texto) return;
  const alerta = document.getElementById('alerta');
  alerta.innerText = texto;
  alerta.style.display = 'block';
  setTimeout(() => alerta.style.display = 'none', 3000);
}
</script>
</head>
<body onload="mostrarMensagem('<?= isset($mensagem) ? $mensagem : $boas_vindas ?>')">

<div class="container">
  <div id="logo-section">
    <img src="logotoaqui2.png" alt="Logo Tô Aqui">
  </div>

  <div id="alerta" class="alerta"></div>

  <h1><?= $boas_vindas ?></h1>
  <h2>Lugares Disponíveis</h2>

  <div class="table-container">
    <table>
      <tr><th>Lugar</th><th>Status</th><th>Ação</th></tr>
      <?php while ($row = $lugares->fetch_assoc()): ?>
      <tr>
        <td><?= $row['numero_lugar'] ?></td>
        <td><?= $row['aluno'] ? "Ocupado por " . htmlspecialchars($row['aluno']) : "Disponível" ?></td>
        <td>
          <?php if (!$row['aluno']): ?>
            <form method="POST" style="margin:0;">
              <input type="hidden" name="lugar_id" value="<?= $row['id'] ?>">
              <button type="submit" class="box-orange">Selecionar</button>
            </form>
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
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
