# Gestão de Estoque e Pedidos
Um sistema de gerenciamento simplificado projetado para controlar o fluxo de mercadorias e o processamento de pedidos em um único lugar. Através de um dashboard intuitivo, o usuário pode monitorar níveis de estoque, registrar saídas e gerenciar vendas de forma eficiente.

## Principais Funcionalidades
Painel de Indicadores (KPIs): Visualização rápida do total de produtos, pedidos pendentes e faturamento mensal.

Controle de Estoque: Cadastro, edição e exclusão de produtos com alerta de estoque baixo.

Gestão de Pedidos: Registro de novos pedidos, alteração de status (Pendente, Pago, Enviado) e histórico de vendas.

Busca Inteligente: Filtros por categoria de produto ou número do pedido para acesso rápido.

Relatórios Simplificados: Exportação de dados ou visualização de balanço básico.

## Stack Tecnológica
Front-end: HTML5, CSS3, JavaScript (ES6).

Framework CSS: Bootstrap 5.

Back-end: PHP.

Banco de Dados: MySQL.

## Estrutura do Banco de Dados
O sistema utiliza um banco de dados relacional com as seguintes entidades principais:

produtos: ID, nome, descrição, preço, quantidade_estoque.

pedidos: ID, data, cliente, status, total.

itens_pedido: Relação entre produtos vendidos e o pedido realizado.
do MySQL.
