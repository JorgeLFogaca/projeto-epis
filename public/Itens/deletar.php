<?php
require __DIR__ . '/../../src/autenticacao.php';
require __DIR__ . '/../../src/conexao.php';

$id = intval($_POST['id'] ?? 0);

if (!$id) {
    header("Location: listar.php");
    exit;
}

$c1 = $conn->prepare("SELECT COUNT(*) FROM itens_entregues WHERE id_Uniforme = ?");
$c1->bind_param('i', $id);
$c1->execute();
$c1->bind_result($v1);
$c1->fetch();
$c1->close();

$c2 = $conn->prepare("SELECT COUNT(*) FROM itens_devolvidos WHERE id_Uniforme = ?");
$c2->bind_param('i', $id);
$c2->execute();
$c2->bind_result($v2);
$c2->fetch();
$c2->close();

if ($v1 > 0 || $v2 > 0) {
    header("Location: listar.php?msg=Não é possível excluir: item vinculado");
    exit;
}

$del = $conn->prepare("DELETE FROM itens_uniforme WHERE id_Uniforme = ?");
$del->bind_param('i', $id);
$del->execute();

header("Location: listar.php?msg=EPI excluído");
