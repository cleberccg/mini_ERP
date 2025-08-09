<?php
/**
 * Controlador do dashboard administrativo
 */

class AdminController extends BaseController {
    
    private $produtoModel;
    private $pedidoModel;
    private $cupomModel;
    private $estoqueModel;

    public function __construct() {
        $this->produtoModel = new ProdutoModel();
        $this->pedidoModel = new PedidoModel();
        $this->cupomModel = new CupomModel();
        $this->estoqueModel = new EstoqueModel();
    }

    /**
     * Dashboard principal
     */
    public function index() {
        try {
            // Estatísticas gerais
            $stats = $this->getGeneralStats();
            
            // Pedidos recentes
            $pedidosRecentes = $this->pedidoModel->findRecent(5);
            
            // Produtos com estoque baixo
            $produtosBaixoEstoque = $this->estoqueModel->findLowStock();
            
            // Cupons ativos
            $cuponsAtivos = $this->cupomModel->findAtivos();
            
            $data = [
                'stats' => $stats,
                'pedidos_recentes' => $pedidosRecentes,
                'produtos_baixo_estoque' => $produtosBaixoEstoque,
                'cupons_ativos' => $cuponsAtivos,
                'page_title' => 'Dashboard - Mini ERP',
                'success_message' => $this->getSuccessMessage(),
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('admin/dashboard', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar dashboard: ' . $e->getMessage());
            $this->render('admin/dashboard', [
                'stats' => [],
                'pedidos_recentes' => [],
                'produtos_baixo_estoque' => [],
                'cupons_ativos' => [],
                'page_title' => 'Dashboard - Mini ERP',
                'error_message' => $this->getErrorMessage()
            ]);
        }
    }

    /**
     * Relatórios
     */
    public function reports() {
        try {
            $dataInicio = $this->getGet('data_inicio');
            $dataFim = $this->getGet('data_fim');
            
            // Se não especificado, usar últimos 30 dias
            if (!$dataInicio) {
                $dataInicio = date('Y-m-d', strtotime('-30 days'));
            }
            if (!$dataFim) {
                $dataFim = date('Y-m-d');
            }
            
            // Relatório de vendas
            $salesReport = $this->pedidoModel->getSalesReport($dataInicio, $dataFim);
            
            // Produtos mais vendidos
            $pedidoItemModel = new PedidoItemModel();
            $mostSoldProducts = $pedidoItemModel->getMostSoldProducts(10);
            
            // Relatório de produtos
            $productSalesReport = $pedidoItemModel->getProductSalesReport($dataInicio, $dataFim);
            
            // Relatório de estoque
            $stockReport = $this->estoqueModel->getEstoqueReport();
            
            // Relatório de cupons
            $cupomUsageReport = $this->cupomModel->getUsageReport();
            
            $data = [
                'data_inicio' => $dataInicio,
                'data_fim' => $dataFim,
                'sales_report' => $salesReport,
                'most_sold_products' => $mostSoldProducts,
                'product_sales_report' => $productSalesReport,
                'stock_report' => $stockReport,
                'cupom_usage_report' => $cupomUsageReport,
                'page_title' => 'Relatórios - Mini ERP'
            ];
            
            $this->render('admin/reports', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao gerar relatórios: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin');
        }
    }

    /**
     * Configurações do sistema
     */
    public function settings() {
        $data = [
            'page_title' => 'Configurações - Mini ERP'
        ];
        
        $this->render('admin/settings', $data);
    }

    /**
     * Obter estatísticas gerais
     */
    private function getGeneralStats() {
        try {
            // Total de produtos
            $totalProdutos = count($this->produtoModel->findAll());
            
            // Total de pedidos
            $totalPedidos = count($this->pedidoModel->findAll());
            
            // Pedidos pendentes
            $pedidosPendentes = count($this->pedidoModel->findByStatus('pendente'));
            
            // Vendas do mês atual
            $inicioMes = date('Y-m-01');
            $fimMes = date('Y-m-t');
            $vendasMes = $this->pedidoModel->getSalesReport($inicioMes, $fimMes);
            $totalVendasMes = 0;
            foreach ($vendasMes as $venda) {
                $totalVendasMes += $venda['total_vendas'];
            }
            
            // Vendas de hoje
            $hoje = date('Y-m-d');
            $vendasHoje = $this->pedidoModel->getSalesReport($hoje, $hoje);
            $totalVendasHoje = 0;
            foreach ($vendasHoje as $venda) {
                $totalVendasHoje += $venda['total_vendas'];
            }
            
            // Produtos com estoque baixo
            $produtosBaixoEstoque = count($this->estoqueModel->findLowStock());
            
            // Cupons ativos
            $cuponsAtivos = count($this->cupomModel->findAtivos());
            
            return [
                'total_produtos' => $totalProdutos,
                'total_pedidos' => $totalPedidos,
                'pedidos_pendentes' => $pedidosPendentes,
                'vendas_mes' => $totalVendasMes,
                'vendas_hoje' => $totalVendasHoje,
                'produtos_baixo_estoque' => $produtosBaixoEstoque,
                'cupons_ativos' => $cuponsAtivos
            ];
            
        } catch (Exception $e) {
            error_log('Erro ao obter estatísticas: ' . $e->getMessage());
            return [
                'total_produtos' => 0,
                'total_pedidos' => 0,
                'pedidos_pendentes' => 0,
                'vendas_mes' => 0,
                'vendas_hoje' => 0,
                'produtos_baixo_estoque' => 0,
                'cupons_ativos' => 0
            ];
        }
    }

    /**
     * Exportar dados para CSV
     */
    public function exportCSV() {
        $type = $this->getGet('type');
        $dataInicio = $this->getGet('data_inicio');
        $dataFim = $this->getGet('data_fim');
        
        if (!$type) {
            $this->setErrorMessage('Tipo de exportação não especificado');
            $this->redirect(BASE_URL . 'admin/reports');
        }

        try {
            switch ($type) {
                case 'vendas':
                    $this->exportVendasCSV($dataInicio, $dataFim);
                    break;
                case 'produtos':
                    $this->exportProdutosCSV();
                    break;
                case 'estoque':
                    $this->exportEstoqueCSV();
                    break;
                case 'cupons':
                    $this->exportCuponsCSV();
                    break;
                default:
                    $this->setErrorMessage('Tipo de exportação inválido');
                    $this->redirect(BASE_URL . 'admin/reports');
            }
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao exportar dados: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin/reports');
        }
    }

    /**
     * Exportar relatório de vendas para CSV
     */
    private function exportVendasCSV($dataInicio, $dataFim) {
        $salesReport = $this->pedidoModel->getSalesReport($dataInicio, $dataFim);
        
        $filename = 'vendas_' . $dataInicio . '_a_' . $dataFim . '.csv';
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Cabeçalho
        fputcsv($output, [
            'Data',
            'Total Pedidos',
            'Subtotal',
            'Frete',
            'Descontos',
            'Total Vendas'
        ], ';');
        
        // Dados
        foreach ($salesReport as $row) {
            fputcsv($output, [
                date('d/m/Y', strtotime($row['data_pedido'])),
                $row['total_pedidos'],
                number_format($row['total_subtotal'], 2, ',', '.'),
                number_format($row['total_frete'], 2, ',', '.'),
                number_format($row['total_descontos'], 2, ',', '.'),
                number_format($row['total_vendas'], 2, ',', '.')
            ], ';');
        }
        
        fclose($output);
        exit;
    }

    /**
     * Exportar produtos para CSV
     */
    private function exportProdutosCSV() {
        $produtos = $this->produtoModel->findAllWithVariacoes();
        
        $filename = 'produtos_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Cabeçalho
        fputcsv($output, [
            'ID Produto',
            'Nome Produto',
            'Preço Base',
            'Variação',
            'Código Variação',
            'Preço Adicional',
            'Estoque',
            'Estoque Mínimo'
        ], ';');
        
        // Dados
        foreach ($produtos as $produto) {
            foreach ($produto['variacoes'] as $variacao) {
                fputcsv($output, [
                    $produto['id'],
                    $produto['nome'],
                    number_format($produto['preco'], 2, ',', '.'),
                    $variacao['nome'],
                    $variacao['codigo'],
                    number_format($variacao['preco_adicional'], 2, ',', '.'),
                    $variacao['estoque_quantidade'],
                    $variacao['estoque_minimo']
                ], ';');
            }
        }
        
        fclose($output);
        exit;
    }

    /**
     * Exportar estoque para CSV
     */
    private function exportEstoqueCSV() {
        $estoque = $this->estoqueModel->getEstoqueReport();
        
        $filename = 'estoque_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Cabeçalho
        fputcsv($output, [
            'Produto',
            'Variação',
            'Código',
            'Preço Unitário',
            'Quantidade',
            'Estoque Mínimo',
            'Valor Total'
        ], ';');
        
        // Dados
        foreach ($estoque as $item) {
            fputcsv($output, [
                $item['produto_nome'],
                $item['variacao_nome'],
                $item['variacao_codigo'],
                number_format($item['produto_preco'] + $item['preco_adicional'], 2, ',', '.'),
                $item['quantidade'],
                $item['estoque_minimo'],
                number_format($item['valor_total_estoque'], 2, ',', '.')
            ], ';');
        }
        
        fclose($output);
        exit;
    }

    /**
     * Exportar cupons para CSV
     */
    private function exportCuponsCSV() {
        $cupons = $this->cupomModel->getUsageReport();
        
        $filename = 'cupons_' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $output = fopen('php://output', 'w');
        
        // BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Cabeçalho
        fputcsv($output, [
            'Código',
            'Tipo',
            'Valor',
            'Valor Mínimo',
            'Data Início',
            'Data Fim',
            'Quantidade Usada',
            'Quantidade Máxima',
            'Status'
        ], ';');
        
        // Dados
        foreach ($cupons as $cupom) {
            fputcsv($output, [
                $cupom['codigo'],
                $cupom['tipo'] === 'percentual' ? 'Percentual' : 'Valor Fixo',
                $cupom['tipo'] === 'percentual' ? $cupom['valor'] . '%' : 'R$ ' . number_format($cupom['valor'], 2, ',', '.'),
                'R$ ' . number_format($cupom['valor_minimo'], 2, ',', '.'),
                date('d/m/Y', strtotime($cupom['data_inicio'])),
                date('d/m/Y', strtotime($cupom['data_fim'])),
                $cupom['quantidade_usada'],
                $cupom['quantidade_max'] ?: 'Ilimitado',
                $cupom['status_descricao']
            ], ';');
        }
        
        fclose($output);
        exit;
    }
}
