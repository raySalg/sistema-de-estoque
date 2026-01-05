<?php
    require("conexao.php"); 
    
    function get_base_url() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'];
        $uri_base = dirname($_SERVER['PHP_SELF']) == '/' || dirname($_SERVER['PHP_SELF']) == '\\' ? '' : dirname($_SERVER['PHP_SELF']);
        
        $uri_base = str_replace('\\', '/', $uri_base);
        $uri_base = rtrim($uri_base, '/');

        return $protocol . $host . $uri_base . '/';
    }

    $base_url = get_base_url();
    

    $filtro_nome = isset($_GET['nome']) ? trim($_GET['nome']) : '';
    $filtro_status = isset($_GET['status']) ? $_GET['status'] : '';
    $filtro_tamanho = isset($_GET['tamanho']) ? $_GET['tamanho'] : '';
    $filtro_baby_look = isset($_GET['baby_look']) ? $_GET['baby_look'] : '';
    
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
    
    $sql_base .= " ORDER BY id ASC";

    $stmt = $conecta->prepare($sql_base);

    if (!empty($parametros)) {
        $bind_params = array_merge([$tipos], $parametros);
        $stmt->bind_param(...$bind_params);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();

    $nome_arquivo = "relatorio_pedidos_" . date('Ymd_His') . ".csv";
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nome_arquivo . '"');
    
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));


    $cabecalho = [
        'ID', 
        'Nome Comprador', 
        'Status Compra', 
        'Tamanho', 
        'Baby Look (S/N)', 
        'Número Camiseta', 
        'Link Comprovante (URL)',
        'Data Registro'
    ];
    fputcsv($output, $cabecalho, ';');

    if ($resultado->num_rows > 0) {
        while ($linha = $resultado->fetch_assoc()) {
            
            $url_comprovante = 'N/A';
            if ($linha['comprovante_pagamento']) {
                $url_comprovante = $base_url . $linha['comprovante_pagamento'];
            }

            $linha_dados = [
                $linha['id'],
                $linha['nome_comprador'],
                $linha['status_compra'],
                $linha['tamanho'],
                ($linha['baby_look'] ? 'Sim' : 'Não'), 
                $linha['numero_camiseta'],
                $url_comprovante, 
                $linha['data_registro']
            ];
            
            fputcsv($output, $linha_dados, ';');
        }
    }
    
    fclose($output);
    $stmt->close();
    $conecta->close();
    exit;
?>