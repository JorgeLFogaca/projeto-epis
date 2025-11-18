<?php
require __DIR__ . '/../../src/autenticacao.php';
require __DIR__ . '/../../src/conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = trim($_POST['descricao']);
    $tamanho = trim($_POST['tamanho_item']);
    $valor = str_replace(',', '.', $_POST['valor_higienizacao']);

    if ($descricao === '') {
        $erro = "Descrição é obrigatória.";
    } else {
        $stmt = $conn->prepare("INSERT INTO itens_uniforme (descricao, tamanho_item, valor_higienizacao) VALUES (?, ?, ?)");
        $stmt->bind_param('ssd', $descricao, $tamanho, $valor);
        $stmt->execute();

        header("Location: listar.php?msg=EPI cadastrado");
        exit;
    }
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Novo EPI</title>
</head>
<body>

<a href="listar.php">Voltar</a>

<h2>Novo EPI</h2>

<?php if ($erro): ?>
  <p style="color:red;"><?php echo $erro; ?></p>
<?php endif; ?>

<form method="POST">
  <label>Descrição</label><br>
  <input type="text" name="descricao" required><br><br>

  <label>Tamanho</label><br>
  <input type="text" name="tamanho_item"><br><br>

  <label>Valor Higienização</label><br>
  <input type="text" name="valor_higienizacao"><br><br>

  <button type="submit">Salvar</button>
</form>

</body>
</html>
