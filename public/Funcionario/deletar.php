<?php
require __DIR__ . "/../../src/autenticacao.php";
require __DIR__ . "/../../src/conexao.php";

$id = intval($_POST['id'] ?? 0);
if ($id) {
  $r = $conn->prepare("SELECT COUNT(*) as c FROM entrega WHERE id_Funcionario = ?");
  $r->bind_param('i',$id); $r->execute(); $res = $r->get_result()->fetch_assoc()['c'];
  $r2 = $conn->prepare("SELECT COUNT(*) as c FROM devolucao WHERE id_Funcionario = ?");
  $r2->bind_param('i',$id); $r2->execute(); $res2 = $r2->get_result()->fetch_assoc()['c'];

  if ($res > 0 || $res2 > 0) {
    header("Location: listar.php?erro=Existe+vínculo+com+entrega/devolução");
    exit;
  } else {
    $stmt = $conn->prepare("DELETE FROM funcionario WHERE id_Funcionario = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header("Location: listar.php");
    exit;
  }
}
header("Location: listar.php");
