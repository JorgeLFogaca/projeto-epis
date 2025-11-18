<?php
session_start();
require __DIR__ . "/../src/conexao.php";

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];
$senha_cript = hash("sha256", $senha);

$sql = "SELECT * FROM usuarios WHERE usuario = ? AND senha = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $senha_cript);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $_SESSION['usuario'] = $usuario;
    header("Location: dashboard.php");
    exit;
} else {
    echo "Usuário ou senha incorretos!";
}
?>
