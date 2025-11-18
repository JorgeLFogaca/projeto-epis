<?php
require __DIR__ . '/../../src/autenticacao.php';
require __DIR__ . '/../../src/conexao.php';

$result = $conn->query("SELECT * FROM itens_uniforme ORDER BY id_Uniforme DESC");
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>EPIs</title>
</head>
<body>

<a href="../dashboard.php">Voltar</a> | <a href="adicionar.php">Novo EPI</a>

<h2>EPIs</h2>

<?php if(!empty($_GET['msg'])): ?>
  <p><?php echo htmlspecialchars($_GET['msg']); ?></p>
<?php endif; ?>

<table border="1" cellpadding="6">
  <tr>
    <th>ID</th>
    <th>Descrição</th>
    <th>Tamanho</th>
    <th>Valor Higienização</th>
    <th>Ações</th>
  </tr>

  <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id_Uniforme']; ?></td>
      <td><?php echo htmlspecialchars($row['descricao']); ?></td>
      <td><?php echo htmlspecialchars($row['tamanho_item']); ?></td>
      <td><?php echo number_format($row['valor_higienizacao'], 2, ',', '.'); ?></td>
      <td>
        <a href="editar.php?id=<?php echo $row['id_Uniforme']; ?>">Editar</a>
        |
        <form method="POST" action="deletar.php" style="display:inline;" onsubmit="return confirm('Excluir?');">
          <input type="hidden" name="id" value="<?php echo $row['id_Uniforme']; ?>">
          <button type="submit">Excluir</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>

  <?php if ($result->num_rows === 0): ?>
    <tr><td colspan="5">Nenhum EPI cadastrado.</td></tr>
  <?php endif; ?>

</table>

</body>
</html>
