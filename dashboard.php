<?php
    require("header.php"); 
    

    $total_compradores = 0;
    $total_comprou = 0;
    $total_vai_comprar = 0;

    $sql_metricas = "
        SELECT 
            COUNT(id) AS total_compradores,
            SUM(CASE WHEN status_compra = 'Comprou' THEN 1 ELSE 0 END) AS total_comprou,
            SUM(CASE WHEN status_compra = 'Vai Comprar' THEN 1 ELSE 0 END) AS total_vai_comprar
        FROM pedidos_camisetas
    ";

    $resultado_metricas = $conecta->query($sql_metricas);

    if ($resultado_metricas && $resultado_metricas->num_rows > 0) {
        $metricas = $resultado_metricas->fetch_assoc();
        $total_compradores = $metricas['total_compradores'];
        $total_comprou = $metricas['total_comprou'];
        $total_vai_comprar = $metricas['total_vai_comprar'];
        $total_nao_vai_comprar = $total_compradores - $total_comprou - $total_vai_comprar;
    }


    $sql_listagem = "SELECT * FROM pedidos_camisetas ORDER BY data_registro";
    $resultado_listagem = $conecta->query($sql_listagem);

?>

<div class="sidebar d-flex flex-column p-3 collapse d-lg-block" id="sidebarCollapse">
        <h4 class="text-white mb-4">Painel Pedidos</h4>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="#" class="nav-link active" aria-current="page">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="cadastro_pedido.php" class="nav-link">
                    <i class="bi bi-plus-square me-2"></i> Novo Pedido
                </a>
            </li>
            <li>
                <a href="lista_pedido.php" class="nav-link">
                    <i class="bi bi-list-columns-reverse me-2"></i> Ver Todos
                </a>
            </li>
            </ul>
        <hr class="text-white">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://via.placeholder.com/32" alt="mdo" width="32" height="32" class="rounded-circle me-2">
                <strong>Usuário</strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                <li><a class="dropdown-item" href="#">Perfil</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="logout.php">Sair</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content p-4">
        <h2>Visão Geral dos Pedidos</h2>
        <p class="lead">Acompanhamento dos <?php echo $total_compradores; ?> nomes.</p>
        
        <hr>

        <div class="row g-4 mb-4">
            
            <div class="col-md-6 col-lg-3">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-people me-2"></i> Total Registrado</h5>
                        <p class="fs-2 mb-0"><?php echo $total_compradores; ?></p>
                        <p class="card-text text-white-50">Total de nomes no sistema</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card text-white bg-success h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-check-circle me-2"></i> Comprou (Pagos)</h5>
                        <p class="fs-2 mb-0"><?php echo $total_comprou; ?></p>
                        <p class="card-text text-white-50">Comprovantes recebidos</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card text-dark bg-warning h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-clock-history me-2"></i> Vai Comprar</h5>
                        <p class="fs-2 mb-0"><?php echo $total_vai_comprar; ?></p>
                        <p class="card-text text-black-50">Aguardando pagamento</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card text-white bg-danger h-100">
                    <div class="card-body">
                        <h5 class="card-title"><i class="bi bi-x-octagon me-2"></i> Não Vai Comprar</h5>
                        <p class="fs-2 mb-0"><?php echo $total_nao_vai_comprar; ?></p>
                        <p class="card-text text-white-50">Pessoas que não comprarão</p>
                    </div>
                </div>
            </div>

        </div> <div class="row g-4">
            
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        Detalhes dos Últimos Pedidos Registrados
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nome</th>
                                        <th>Status</th>
                                        <th>Tamanho</th>
                                        <th>Tipo</th>
                                        <th>Nº Camiseta</th>
                                        <th>Comprovante</th>
                                        <th> </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if ($resultado_listagem && $resultado_listagem->num_rows > 0):
                                        while($pedido = $resultado_listagem->fetch_assoc()):
                                  
                                            $badge_class = match ($pedido['status_compra']) {
                                                'Comprou' => 'bg-success',
                                                'Vai Comprar' => 'bg-warning text-dark',
                                                'Não Vai Comprar' => 'bg-danger',
                                                default => 'bg-secondary',
                                            };
                                            $tipo_camiseta = $pedido['baby_look'] ? 'Baby Look' : 'Comum';
                                            $comprovante_status = $pedido['comprovante_pagamento'] ? '<i class="bi bi-file-earmark-check-fill text-success"></i> Anexado' : '<i class="bi bi-x-circle-fill text-danger"></i> Pendente';
                                    ?>
                                    <tr>
                                        <td><?php echo $pedido["id"]; ?></td>
                                        <td><?php echo htmlspecialchars($pedido['nome_comprador']); ?></td>
                                        <td><span class="badge <?php echo $badge_class; ?>"><?php echo $pedido['status_compra']; ?></span></td>
                                        <td><?php echo $pedido['tamanho']; ?></td>
                                        <td><?php echo $tipo_camiseta; ?></td>
                                        <td><?php if ($pedido['numero_camiseta'] == 0) { echo "0"; } else { echo $pedido['numero_camiseta'] ?: 'N/A'; } ?></td>
                                        <td>
                                            <?php echo $comprovante_status; ?>
                                            <?php if ($pedido['comprovante_pagamento']): ?>
                                                <a href="<?php echo htmlspecialchars($pedido['comprovante_pagamento']); ?>" target="_blank" class="ms-2"><i class="bi bi-eye"></i></a>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="editar_pedido.php?id=<?php echo $pedido["id"]; ?>" class="btn bg-warning text-white">Editar</a>
                                            <a href="excluir_pedido.php?id=<?php echo $pedido["id"]; ?>" class="btn bg-danger text-white"
                                            onclick="return confirm('Tem certeza que deseja excluir esse pedido?');"
                                            >Excluir</a>
                                        </td>
                                    </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                    <tr>
                                        <td colspan="8" class="text-center">Nenhum pedido encontrado no banco de dados.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
        </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>