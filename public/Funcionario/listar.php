<?php
require __DIR__ . "/../../src/autenticacao.php";
require __DIR__ . "/../../src/conexao.php";
$result = $conn->query("SELECT * FROM funcionario ORDER BY id_Funcionario DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Funcionários</title></head><body>
  <a href="../dashboard.php">Voltar</a> | <a href="adicionar.php">Novo</a>
  <h2>Funcionários</h2>
  <table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nome</th><th>Setor</th><th>Ações</th></tr>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?php echo $row['id_Funcionario']; ?></td>
        <td><?php echo htmlspecialchars($row['nome_Funcionario']); ?></td>
        <td><?php echo htmlspecialchars($row['setor_Funcionario']); ?></td>
        <td>
          <a href="editar.php?id=<?php echo $row['id_Funcionario']; ?>">Editar</a>
          |
          <form style="display:inline" method="POST" action="deletar.php" onsubmit="return confirm('Excluir?');">
            <input type="hidden" name="id" value="<?php echo $row['id_Funcionario']; ?>">
            <button type="submit">Excluir</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</body></html>
