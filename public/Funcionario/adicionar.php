<?php
require __DIR__ . "/../../src/autenticacao.php";
require __DIR__ . "/../../src/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = $_POST['nome'];
  $setor = $_POST['setor'];
  $sql = "INSERT INTO funcionario (nome_Funcionario, setor_Funcionario) VALUES (?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param('ss', $nome, $setor);
  $stmt->execute();
  header("Location: listar.php");
  exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Novo Funcionário</title></head><body>
  <a href="listar.php">Voltar</a>
  <h2>Novo Funcionário</h2>
  <form method="POST">
    <label>Nome</label><br><input type="text" name="nome" required><br>
    <label>Setor</label><br><input type="text" name="setor"><br><br>
    <button type="submit">Salvar</button>
  </form>
</body></html>
