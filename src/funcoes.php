<?php
function logAtualizacao($conn, $pessoa, $descricao) {
    $sql = "INSERT INTO atualizacao_sistema (data_Atualizacao, pessoa, descricao) VALUES (NOW(), ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ss', $pessoa, $descricao);
    $stmt->execute();
}
?>
