<?php
require __DIR__ . '/../../src/autenticacao.php';
require __DIR__ . '/../../src/conexao.php';

// Pegar id via GET
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: listar.php");
    exit;
}

// Buscar dados atuais
$stmt = $conn->prepare("SELECT * FROM funcionario WHERE id_Funcionario = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$func = $res->fetch_assoc();
$stmt->close();

if (!$func) {
    header("Location: listar.php");
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $setor = trim($_POST['setor'] ?? '');

    if ($nome === '') {
        $erro = "Nome é obrigatório.";
    } else {
        $upd = $conn->prepare("UPDATE funcionario SET nome_Funcionario = ?, setor_Funcionario = ? WHERE id_Funcionario = ?");
        $upd->bind_param('ssi', $nome, $setor, $id);
        if ($upd->execute()) {
            header("Location: listar.php?msg=" . urlencode("Funcionário atualizado"));
            exit;
        } else {
            $erro = "Erro ao atualizar: " . $conn->error;
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Editar Funcionário</title>
</head>
<body>

<a href="listar.php">Voltar</a>

<h2>Editar Funcionário #<?php echo $func['id_Funcionario']; ?></h2>

<?php if ($erro): ?>
  <p style="color:red;"><?php echo htmlspecialchars($erro); ?></p>
<?php endif; ?>

<form method="POST">
  <label>Nome</label><br>
  <input type="text" name="nome" required value="<?php echo htmlspecialchars($func['nome_Funcionario']); ?>"><br><br>

  <label>Setor</label><br>
  <input type="text" name="setor" value="<?php echo htmlspecialchars($func['setor_Funcionario']); ?>"><br><br>

  <button type="submit">Salvar</button>
</form>

</body>
</html>
