<?php
    require("header.php"); 
    $mensagem = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : '';

    $filtro_nome = isset($_GET['nome']) ? trim($_GET['nome']) : '';
    $filtro_status = isset($_GET['status']) ? $_GET['status'] : '';
    $filtro_tamanho = isset($_GET['tamanho']) ? $_GET['tamanho'] : '';
    $filtro_baby_look = isset($_GET['baby_look']) ? $_GET['baby_look'] : ''; // Pode ser '1', '0' ou ''


    $condicoes = [];
    $parametros = [];
    $tipos = '';

    $sql_base = "SELECT * FROM pedidos_camisetas WHERE 1=1"; 

    if (!empty($filtro_nome)) {
        $condicoes[] = "nome_comprador LIKE ?";
        $parametros[] = '%' . $filtro_nome . '%';
        $tipos .= 's';
    }


    if (!empty($filtro_status) && $filtro_status != 'todos') {
        $condicoes[] = "status_compra = ?";
        $parametros[] = $filtro_status;
        $tipos .= 's';
    }
    

    if (!empty($filtro_tamanho) && $filtro_tamanho != 'todos') {
        $condicoes[] = "tamanho = ?";
        $parametros[] = $filtro_tamanho;
        $tipos .= 's';
    }

    if ($filtro_baby_look === '1') {
        $condicoes[] = "baby_look = 1";

    } elseif ($filtro_baby_look === '0') {
        $condicoes[] = "baby_look = 0";
    }
    
    if (!empty($condicoes)) {
        $sql_base .= " AND " . implode(" AND ", $condicoes);
    }
    
    $sql_base .= " ORDER BY id DESC";

    $stmt = $conecta->prepare($sql_base);

    if (!empty($parametros)) {
        $bind_params = array_merge([$tipos], $parametros);
        $stmt->bind_param(...$bind_params);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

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
        <h2 class="mb-4">Lista de Pedidos</h2>

        <?php if ($mensagem): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo $mensagem; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>


        <div class="card shadow-sm mb-4">
            <div class="card-header">
                Filtros de Busca
            </div>
            <div class="card-body">
                <form action="lista_pedido.php" method="GET" class="row g-3">
                    
                    <div class="col-md-4">
                        <label for="filtro_nome" class="form-label">Nome do Comprador</label>
                        <input type="text" class="form-control" id="filtro_nome" name="nome" placeholder="Buscar por nome..."
                               value="<?php echo htmlspecialchars($filtro_nome); ?>">
                    </div>

                    <div class="col-md-3">
                        <label for="filtro_status" class="form-label">Status da Compra</label>
                        <select class="form-select" id="filtro_status" name="status">
                            <option value="todos">-- Todos os Status --</option>
                            <?php 
                            $status_opcoes = ['Vai Comprar', 'Comprou', 'Não Vai Comprar'];
                            foreach ($status_opcoes as $s):
                            ?>
                                <option value="<?php echo $s; ?>" <?php echo ($filtro_status == $s) ? 'selected' : ''; ?>><?php echo $s; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="filtro_tamanho" class="form-label">Tamanho</label>
                        <select class="form-select" id="filtro_tamanho" name="tamanho">
                            <option value="todos">-- Todos os Tamanhos --</option>
                            <?php 
                            $tamanhos_opcoes = ['PP', 'P', 'M', 'G', 'GG', 'XG'];
                            foreach ($tamanhos_opcoes as $t):
                            ?>
                                <option value="<?php echo $t; ?>" <?php echo ($filtro_tamanho == $t) ? 'selected' : ''; ?>><?php echo $t; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="filtro_baby_look" class="form-label">Modelo</label>
                        <select class="form-select" id="filtro_baby_look" name="baby_look">
                            <option value="">-- Qualquer --</option>
                            <option value="1" <?php echo ($filtro_baby_look === '1') ? 'selected' : ''; ?>>Baby Look</option>
                            <option value="0" <?php echo ($filtro_baby_look === '0') ? 'selected' : ''; ?>>Tradicional</option>
                        </select>
                    </div>
                    
                    <div class="col-12 mt-4 d-flex justify-content-end">
                         <a href="exportar_pedidos.php?<?php echo http_build_query($_GET); ?>" class="btn btn-success me-2">
                            <i class="bi bi-file-earmark-excel me-2"></i> Exportar para Excel
                        </a>
                        <a href="lista_pedido.php" class="btn btn-secondary me-2">Limpar Filtros</a>
                        <button type="submit" class="btn btn-primary">Aplicar Filtros</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover shadow-sm bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Status</th>
                        <th>Tamanho</th>
                        <th>Baby Look</th>
                        <th>Número</th>
                        <th>Comprovante</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado->num_rows > 0): ?>
                        <?php while ($pedido = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $pedido['id']; ?></td>
                                <td><?php echo htmlspecialchars($pedido['nome_comprador']); ?></td>
                                <td>
                                    <?php 
                                        $badge_class = 'bg-secondary';
                                        if ($pedido['status_compra'] == 'Comprou') {
                                            $badge_class = 'bg-success';
                                        } elseif ($pedido['status_compra'] == 'Vai Comprar') {
                                            $badge_class = 'bg-warning text-dark';
                                        } elseif ($pedido['status_compra'] == 'Não Vai Comprar') {
                                            $badge_class = 'bg-danger';
                                        }
                                    ?>
                                    <span class="badge <?php echo $badge_class; ?>"><?php echo $pedido['status_compra']; ?></span>
                                </td>
                                <td><?php echo $pedido['tamanho']; ?></td>
                                <td><?php echo ($pedido['baby_look'] == 1) ? 'Sim' : 'Não'; ?></td>
                                <td><?php if ($pedido['numero_camiseta'] == 0) { echo "0"; } else { echo $pedido['numero_camiseta'] ?: '-'; } ?></td>
                                <td>
                                    <?php if ($pedido['comprovante_pagamento']): ?>
                                        <a href="<?php echo htmlspecialchars($pedido['comprovante_pagamento']); ?>" target="_blank" class="btn btn-sm btn-info text-white" title="Ver Comprovante">
                                            <i class="bi bi-file-earmark-text-fill"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="editar_pedido.php?id=<?php echo $pedido['id']; ?>" class="btn btn-warning btn-sm text-white" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="excluir_pedido.php?id=<?php echo $pedido['id']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       title="Excluir"
                                       onclick="return confirm('Tem certeza que deseja excluir o pedido #<?php echo $pedido['id']; ?>? Esta ação é irreversível.');">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center p-4">
                                <h4>Nenhum pedido encontrado com os filtros aplicados.</h4>
                                <p>Tente refinar sua busca ou <a href="lista_pedido.php">limpar os filtros</a>.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div> </div> <?php
    $stmt->close();
    $conecta->close();
?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>