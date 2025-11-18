<?php
require __DIR__ . '/../../src/autenticacao.php';
require __DIR__ . '/../../src/conexao.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM itens_uniforme WHERE id_Uniforme = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$dados = $stmt->get_result()->fetch_assoc();

if (!$dados) {
    header("Location: listar.php");
    exit;
}

$erro = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = trim($_POST['descricao']);
    $tamanho = trim($_POST['tamanho_item']);
    $valor = str_replace(',', '.', $_POST['valor_higienizacao']);

    if ($descricao === "") {
        $erro = "Descrição é obrigatória.";
    } else {
        $upd = $conn->prepare("UPDATE itens_uniforme SET descricao=?, tamanho_item=?, valor_higienizacao=? WHERE id_Uniforme=?");
        $upd->bind_param("ssdi", $descricao, $tamanho, $valor, $id);
        $upd->execute();

        header("Location: listar.php?msg=EPI atualizado");
        exit;
    }
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Editar EPI</title>
</head>
<body>

<a href="listar.php">Voltar</a>

<h2>Editar EPI</h2>

<?php if($erro): ?>
  <p style="color:red;"><?php echo $erro; ?></p>
<?php endif; ?>

<form method="POST">
  <label>Descrição</label><br>
  <input type="text" name="descricao" value="<?php echo htmlspecialchars($dados['descricao']); ?>" required><br><br>

  <label>Tamanho</label><br>
  <input type="text" name="tamanho_item" value="<?php echo htmlspecialchars($dados['tamanho_item']); ?>"><br><br>

  <label>Valor Higienização</label><br>
  <input type="text" name="valor_higienizacao" value="<?php echo number_format($dados['valor_higienizacao'], 2, ',', '.'); ?>"><br><br>

  <button type="submit">Salvar</button>
</form>

</body>
</html>
