<?php
    require("header.php"); 

    $mensagem = "";
    $pedido = null;
    $pedido_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($pedido_id > 0) {
        $sql_select = "SELECT * FROM pedidos_camisetas WHERE id = ?";
        $stmt_select = $conecta->prepare($sql_select);
        $stmt_select->bind_param("i", $pedido_id);
        $stmt_select->execute();
        $resultado = $stmt_select->get_result();

        if ($resultado->num_rows == 1) {
            $pedido = $resultado->fetch_assoc();
        } else {
            $mensagem = "<div class='alert alert-danger'> Pedido não encontrado.</div>";
            $pedido_id = 0;
        }
        $stmt_select->close();
    } else {
        $mensagem = "<div class='alert alert-danger'> ID do pedido não fornecido.</div>";
    }


    if (isset($_POST['editar']) && $pedido_id > 0) {
        
        $nome_comprador = $_POST['nome_comprador'];
        $status_compra = $_POST['status_compra'];
        $tamanho = $_POST['tamanho'];
        $baby_look = isset($_POST['baby_look']) ? 1 : 0;
        $numero_camiseta = !empty($_POST['numero_camiseta']) ? (int)$_POST['numero_camiseta'] : NULL;
        $caminho_comprovante = $pedido['comprovante_pagamento']; // Mantém o comprovante antigo por padrão
        
        if (isset($_FILES['comprovante']) && $_FILES['comprovante']['error'] == 0 && $_FILES['comprovante']['size'] > 0) {
            $diretorio_destino = "uploads/";
            
            if ($pedido['comprovante_pagamento'] && file_exists($pedido['comprovante_pagamento'])) {
                unlink($pedido['comprovante_pagamento']); 
            }
            
            $extensao = strtolower(pathinfo($_FILES['comprovante']['name'], PATHINFO_EXTENSION));
            $nome_arquivo_unico = time() . '_' . uniqid() . '.' . $extensao;
            $caminho_completo = $diretorio_destino . $nome_arquivo_unico;

            if (move_uploaded_file($_FILES['comprovante']['tmp_name'], $caminho_completo)) {
                $caminho_comprovante = $caminho_completo;
            } else {
                $mensagem = "<div class='alert alert-danger'>Erro ao fazer upload do novo comprovante.</div>";
            }
        }

        if (empty($mensagem)) {
            $sql_update = "UPDATE pedidos_camisetas SET 
                            nome_comprador = ?, 
                            status_compra = ?, 
                            tamanho = ?, 
                            baby_look = ?, 
                            numero_camiseta = ?, 
                            comprovante_pagamento = ? 
                           WHERE id = ?";
            
            $stmt_update = $conecta->prepare($sql_update);
            
            $stmt_update->bind_param("sssidsi", 
                $nome_comprador, 
                $status_compra, 
                $tamanho, 
                $baby_look, 
                $numero_camiseta, 
                $caminho_comprovante,
                $pedido_id
            );

            if ($stmt_update->execute()) {
                $mensagem = "<div class='alert alert-success'>Pedido de {$nome_comprador} atualizado com sucesso!</div>";
                
                $sql_reselect = "SELECT * FROM pedidos_camisetas WHERE id = ?";
                $stmt_reselect = $conecta->prepare($sql_reselect);
                $stmt_reselect->bind_param("i", $pedido_id);
                $stmt_reselect->execute();
                $pedido = $stmt_reselect->get_result()->fetch_assoc();
                $stmt_reselect->close();
            } else {
                $mensagem = "<div class='alert alert-danger'>Erro ao atualizar pedido: " . $stmt_update->error . "</div>";
            }
            $stmt_update->close();
        }
    }
?>

    <div class="sidebar d-flex flex-column p-3 collapse d-lg-block" id="sidebarCollapse">
        <h4 class="text-white mb-4">Painel Pedidos</h4>
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li><a href="cadastro_pedido.php" class="nav-link"><i class="bi bi-plus-square me-2"></i> Novo Pedido</a></li>
            <li><a href="lista_pedido.php" class="nav-link active" aria-current="page"><i class="bi bi-list-columns-reverse me-2"></i> Ver Todos</a></li>
        </ul>
        <hr class="text-white">
        </div>

    <div class="main-content p-4">
        <h2>Editar Pedido #<?php echo $pedido_id; ?></h2>
        
        <?php echo $mensagem; ?>

        <?php if ($pedido): ?>

        <form action="editar_pedido.php?id=<?php echo $pedido_id; ?>" method="POST" enctype="multipart/form-data" class="col-lg-8 col-xl-6 p-4 border rounded shadow-sm bg-white">

            <div class="mb-3">
                <label for="nome_comprador" class="form-label">Nome do Comprador <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nome_comprador" name="nome_comprador" 
                       value="<?php echo htmlspecialchars($pedido['nome_comprador']); ?>" required maxlength="100">
            </div>

            <div class="mb-3">
                <label for="status_compra" class="form-label">Status da Compra <span class="text-danger">*</span></label>
                <select class="form-select" id="status_compra" name="status_compra" required>
                    <option value="Vai Comprar" <?php echo ($pedido['status_compra'] == 'Vai Comprar') ? 'selected' : ''; ?>>Vai Comprar (Aguardando)</option>
                    <option value="Comprou" <?php echo ($pedido['status_compra'] == 'Comprou') ? 'selected' : ''; ?>>Comprou (Pago)</option>
                    <option value="Não Vai Comprar" <?php echo ($pedido['status_compra'] == 'Não Vai Comprar') ? 'selected' : ''; ?>>Não Vai Comprar</option>
                </select>
            </div>
            
            <hr>
            
            <h5 class="mt-4 mb-3">Detalhes da Camiseta</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tamanho" class="form-label">Tamanho <span class="text-danger">*</span></label>
                    <select class="form-select" id="tamanho" name="tamanho" required>
                        <?php 
                        $tamanhos = ['PP', 'P', 'M', 'G', 'GG', 'XG'];
                        foreach ($tamanhos as $t):
                        ?>
                            <option value="<?php echo $t; ?>" <?php echo ($pedido['tamanho'] == $t) ? 'selected' : ''; ?>><?php echo $t; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="numero_camiseta" class="form-label">Número na Camiseta (Opcional)</label>
                    <input type="number" class="form-control" id="numero_camiseta" name="numero_camiseta" 
                           value="<?php echo htmlspecialchars($pedido['numero_camiseta']); ?>" placeholder="Ex: 10" min="1" max="999">
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="baby_look" name="baby_look" 
                       <?php echo ($pedido['baby_look'] == 1) ? 'checked' : ''; ?>>
                <label class="form-check-label" for="baby_look">É Baby Look?</label>
            </div>

            <hr>

            <div class="mb-4">
                <label for="comprovante" class="form-label">Substituir Comprovante de Pagamento (Opcional)</label>
                
                <?php if ($pedido['comprovante_pagamento']): ?>
                    <p class="text-success small">
                        <i class="bi bi-file-earmark-check-fill"></i> Comprovante atual anexado: 
                        <a href="<?php echo htmlspecialchars($pedido['comprovante_pagamento']); ?>" target="_blank">Visualizar</a>
                    </p>
                <?php else: ?>
                    <p class="text-danger small"><i class="bi bi-x-circle-fill"></i> Nenhum comprovante anexado.</p>
                <?php endif; ?>

                <input class="form-control" type="file" id="comprovante" name="comprovante" accept=".jpg, .jpeg, .png, .pdf">
                <div class="form-text">Envie um novo arquivo para substituir o anterior.</div>
            </div>

            <div class="d-grid">
                <button type="submit" name="editar" class="btn btn-success btn-lg">
                    <i class="bi bi-pencil-square me-2"></i> Salvar Alterações
                </button>
            </div>

        </form>

        <?php endif; ?>
        
        <?php if ($pedido_id > 0): ?>
            <div class="mt-4 text-center">
                <a href="lista_pedidos.php" class="btn btn-secondary">Voltar para a Lista</a>
            </div>
        <?php endif; ?>

    </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>