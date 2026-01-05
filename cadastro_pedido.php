<?php
    require("header.php"); 

    $mensagem = ""; 

    if (isset($_POST['cadastrar'])) {
        
        $nome_comprador = $_POST['nome_comprador'];
        $status_compra = $_POST['status_compra'];
        $tamanho = $_POST['tamanho'];
        $baby_look = isset($_POST['baby_look']) ? 1 : 0;
        $numero_camiseta = !empty($_POST['numero_camiseta']) ? (int)$_POST['numero_camiseta'] : NULL;
        $caminho_comprovante = NULL;
        
        if (isset($_FILES['comprovante']) && $_FILES['comprovante']['error'] == 0) {
            $diretorio_destino = "assets/uploads/";
            
            $nome_original = $_FILES['comprovante']['name'];
            $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));
            $nome_arquivo_unico = time() . '_' . uniqid() . '.' . $extensao;           
            $caminho_completo = $diretorio_destino . $nome_arquivo_unico;

            if (move_uploaded_file($_FILES['comprovante']['tmp_name'], $caminho_completo)) {
                $caminho_comprovante = $caminho_completo;
            } else {
                $mensagem = "<div class='alert alert-danger'>Erro ao fazer upload do comprovante.</div>";
            }
        }

        if (empty($mensagem)) {
            $sql = "INSERT INTO pedidos_camisetas (nome_comprador, status_compra, tamanho, baby_look, numero_camiseta, comprovante_pagamento) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $conecta->prepare($sql);

              $stmt->bind_param("sssids", 
                $nome_comprador, 
                $status_compra, 
                $tamanho, 
                $baby_look, 
                $numero_camiseta, 
                $caminho_comprovante
            );

            if ($stmt->execute()) {
                $mensagem = "<div class='alert alert-success'> Pedido de {$nome_comprador} cadastrado com sucesso!</div>";
            } else {
                $mensagem = "<div class='alert alert-danger'> Erro ao cadastrar pedido: " . $stmt->error . "</div>";
            }

            $stmt->close();
        }
    }
?>

    <div class="sidebar d-flex flex-column p-3 collapse d-lg-block" id="sidebarCollapse">
        <h4 class="text-white mb-4">Painel Pedidos</h4>
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li><a href="cadastro_pedido.php" class="nav-link active" aria-current="page"><i class="bi bi-plus-square me-2"></i> Novo Pedido</a></li>
            <li><a href="lista_pedido.php" class="nav-link"><i class="bi bi-list-columns-reverse me-2"></i> Ver Todos</a></li>
        </ul>
        <hr class="text-white">
        </div>

    <div class="main-content p-4">
        <h2>Cadastro de Novo Pedido</h2>
        <p class="lead">Preencha os dados da camiseta e o status de pagamento.</p>
        
        <hr>

        <?php echo $mensagem; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="col-lg-8 col-xl-6 p-4 border rounded shadow-sm bg-white">

            <div class="mb-3">
                <label for="nome_comprador" class="form-label">Nome do Comprador <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nome_comprador" name="nome_comprador" required maxlength="100">
            </div>

            <div class="mb-3">
                <label for="status_compra" class="form-label">Status da Compra <span class="text-danger">*</span></label>
                <select class="form-select" id="status_compra" name="status_compra" required>
                    <option value="" selected disabled>Selecione o Status</option>
                    <option value="Vai Comprar">Vai Comprar (Aguardando)</option>
                    <option value="Comprou">Comprou (Pago)</option>
                    <option value="Não Vai Comprar">Não Vai Comprar</option>
                </select>
            </div>
            
            <hr>
            
            <h5 class="mt-4 mb-3">Detalhes da Camiseta</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tamanho" class="form-label">Tamanho <span class="text-danger">*</span></label>
                    <select class="form-select" id="tamanho" name="tamanho" required>
                        <option value="" selected disabled>Selecione o Tamanho</option>
                        <option value="PP">PP</option>
                        <option value="P">P</option>
                        <option value="M">M</option>
                        <option value="G">G</option>
                        <option value="GG">GG</option>
                        <option value="XG">XG</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="numero_camiseta" class="form-label">Número na Camiseta (Opcional)</label>
                    <input type="number" class="form-control" id="numero_camiseta" name="numero_camiseta" placeholder="Ex: 10" min="0" max="999">
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="baby_look" name="baby_look">
                <label class="form-check-label" for="baby_look">É Baby Look?</label>
            </div>

            <hr>

            <div class="mb-4">
                <label for="comprovante" class="form-label">Comprovante de Pagamento (Opcional)</label>
                <input class="form-control" type="file" id="comprovante" name="comprovante" accept=".jpg, .jpeg, .png, .pdf">
                <div class="form-text">Formatos permitidos: JPG, PNG, PDF.</div>
            </div>

            <div class="d-grid">
                <button type="submit" name="cadastrar" class="btn btn-primary btn-lg">
                    <i class="bi bi-save me-2"></i> Cadastrar Pedido
                </button>
            </div>

        </form>

    </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>