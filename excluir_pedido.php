<?php
require("header.php");
$mensagem = "";

$pedido_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($pedido_id > 0) {
    
    $sql_comprovante = "SELECT comprovante_pagamento FROM pedidos_camisetas WHERE id = ?";
    $stmt_comprovante = $conecta->prepare($sql_comprovante);
    $stmt_comprovante->bind_param("i", $pedido_id);
    $stmt_comprovante->execute();
    $resultado_comprovante = $stmt_comprovante->get_result();

    if ($resultado_comprovante->num_rows == 1) {
        $pedido = $resultado_comprovante->fetch_assoc();
        $caminho_arquivo = $pedido['comprovante_pagamento'];

        if ($caminho_arquivo && file_exists($caminho_arquivo)) {
            unlink($caminho_arquivo); 
        }
    }
    $stmt_comprovante->close();

    $sql_delete = "DELETE FROM pedidos_camisetas WHERE id = ?";
    $stmt_delete = $conecta->prepare($sql_delete);
    $stmt_delete->bind_param("i", $pedido_id);
    
    if ($stmt_delete->execute()) {
        $mensagem = "Pedido #{$pedido_id} excluído com sucesso!";
    } else {
        $mensagem = "Erro ao excluir pedido: " . $stmt_delete->error;
    }
    $stmt_delete->close();

} else {
    $mensagem = "ID do pedido inválido ou não fornecido.";
}
header("Location: dashboard.php?msg=" . urlencode($mensagem)); 
exit;
?>