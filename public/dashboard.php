<?php
require __DIR__ . "/../src/autenticacao.php";
require __DIR__ . "/../src/conexao.php";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
  <h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>
  <nav>
    <a href="funcionario/listar.php">Funcionários</a> |
    <a href="itens/listar.php">EPIs</a> |
    <a href="entrega/listar.php">Entregas</a> |
    <a href="devolucao/listar.php">Devoluções</a> |
    <a href="relatorio/listar.php">Relatórios</a> |
    <a href="logout.php">Sair</a>
  </nav>
  <hr>
  
  <?php
  $q1 = $conn->query("SELECT COUNT(*) as c FROM funcionario")->fetch_assoc()['c'];
  $q2 = $conn->query("SELECT COUNT(*) as c FROM itens_uniforme")->fetch_assoc()['c'];
  $q3 = $conn->query("SELECT COUNT(*) as c FROM entrega")->fetch_assoc()['c'];
  ?>
  <p>Total funcionários: <?= $q1 ?></p>
  <p>Total EPIs: <?= $q2 ?></p>
  <p>Total entregas: <?= $q3 ?></p>
</body>
</html>
