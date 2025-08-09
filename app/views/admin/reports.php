<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-chart-line"></i> Relatórios</h1>
            <div>
                <button type="button" class="btn btn-outline-primary" onclick="exportReport('sales')">
                    <i class="fas fa-download"></i> Exportar Vendas
                </button>
                <button type="button" class="btn btn-outline-success" onclick="exportReport('products')">
                    <i class="fas fa-download"></i> Exportar Produtos
                </button>
                <button type="button" class="btn btn-outline-info" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Filtros de Data -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="data_inicio" class="form-label">Data Início</label>
                <input type="date" class="form-control" id="data_inicio" name="data_inicio" 
                       value="<?php echo htmlspecialchars($data_inicio); ?>">
            </div>
            <div class="col-md-3">
                <label for="data_fim" class="form-label">Data Fim</label>
                <input type="date" class="form-control" id="data_fim" name="data_fim" 
                       value="<?php echo htmlspecialchars($data_fim); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Período Pré-definido</label>
                <select class="form-select" onchange="setPeriod(this.value)">
                    <option value="">Período personalizado</option>
                    <option value="today">Hoje</option>
                    <option value="yesterday">Ontem</option>
                    <option value="this_week">Esta semana</option>
                    <option value="last_week">Semana passada</option>
                    <option value="this_month">Este mês</option>
                    <option value="last_month">Mês passado</option>
                    <option value="last_30_days">Últimos 30 dias</option>
                    <option value="last_90_days">Últimos 90 dias</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Métricas Principais -->
<div class="row mb-4">
    <?php
    $totalVendas = 0;
    $totalPedidos = count($sales_report ?? []);
    $totalItens = 0;
    foreach ($sales_report ?? [] as $venda) {
        $totalVendas += $venda['total_vendas'] ?? 0;
        $totalItens += $venda['total_pedidos'] ?? 0;
    }
    $ticketMedio = $totalItens > 0 ? $totalVendas / $totalItens : 0;
    ?>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Vendas
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            R$ <?php echo number_format($totalVendas, 2, ',', '.'); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Pedidos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo number_format($totalItens); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Ticket Médio
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            R$ <?php echo number_format($ticketMedio, 2, ',', '.'); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Produtos Únicos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo count($product_sales_report ?? []); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gráfico de Vendas e Tabelas -->
<div class="row">
    <!-- Gráfico de Vendas por Período -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-area"></i> Vendas por Período
                </h6>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Produtos Mais Vendidos -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="fas fa-trophy"></i> Top 10 Produtos
                </h6>
            </div>
            <div class="card-body">
                <?php if (empty($most_sold_products)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-box fa-2x mb-2"></i>
                        <p>Nenhum produto vendido no período</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($most_sold_products as $index => $produto): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary rounded-pill me-2"><?php echo $index + 1; ?></span>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($produto['nome']); ?></div>
                                        <small class="text-muted">
                                            R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                                        </small>
                                    </div>
                                </div>
                                <span class="badge bg-success"><?php echo $produto['total_vendido']; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Relatório de Vendas Detalhado -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-table"></i> Vendas Detalhadas por Data
                </h6>
            </div>
            <div class="card-body">
                <?php if (empty($sales_report)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-chart-line fa-2x mb-2"></i>
                        <p>Nenhuma venda encontrada no período selecionado</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Data</th>
                                    <th>Pedidos</th>
                                    <th>Subtotal</th>
                                    <th>Frete</th>
                                    <th>Descontos</th>
                                    <th>Total</th>
                                    <th>Ticket Médio</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sales_report as $venda): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo date('d/m/Y', strtotime($venda['data_pedido'])); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo date('D', strtotime($venda['data_pedido'])); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $venda['total_pedidos']; ?></span>
                                        </td>
                                        <td>R$ <?php echo number_format($venda['total_subtotal'], 2, ',', '.'); ?></td>
                                        <td>R$ <?php echo number_format($venda['total_frete'], 2, ',', '.'); ?></td>
                                        <td>R$ <?php echo number_format($venda['total_descontos'], 2, ',', '.'); ?></td>
                                        <td>
                                            <strong>R$ <?php echo number_format($venda['total_vendas'], 2, ',', '.'); ?></strong>
                                        </td>
                                        <td>
                                            R$ <?php echo number_format($venda['total_pedidos'] > 0 ? $venda['total_vendas'] / $venda['total_pedidos'] : 0, 2, ',', '.'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th>Total</th>
                                    <th><?php echo array_sum(array_column($sales_report, 'total_pedidos')); ?></th>
                                    <th>R$ <?php echo number_format(array_sum(array_column($sales_report, 'total_subtotal')), 2, ',', '.'); ?></th>
                                    <th>R$ <?php echo number_format(array_sum(array_column($sales_report, 'total_frete')), 2, ',', '.'); ?></th>
                                    <th>R$ <?php echo number_format(array_sum(array_column($sales_report, 'total_descontos')), 2, ',', '.'); ?></th>
                                    <th><strong>R$ <?php echo number_format(array_sum(array_column($sales_report, 'total_vendas')), 2, ',', '.'); ?></strong></th>
                                    <th>R$ <?php echo number_format($ticketMedio, 2, ',', '.'); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Relatório de Produtos -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fas fa-boxes"></i> Vendas por Produto
                </h6>
            </div>
            <div class="card-body">
                <?php if (empty($product_sales_report)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-box fa-2x mb-2"></i>
                        <p>Nenhuma venda de produto no período</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive" style="max-height: 400px;">
                        <table class="table table-sm">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Produto</th>
                                    <th>Qtd</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($product_sales_report as $produto): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($produto['nome']); ?></div>
                                            <small class="text-muted">ID: <?php echo $produto['produto_id']; ?></small>
                                        </td>
                                        <td><span class="badge bg-info"><?php echo $produto['total_quantidade']; ?></span></td>
                                        <td><strong>R$ <?php echo number_format($produto['total_vendas'], 2, ',', '.'); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Relatório de Estoque -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-danger">
                    <i class="fas fa-warehouse"></i> Situação do Estoque
                </h6>
            </div>
            <div class="card-body">
                <?php if (empty($stock_report)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-warehouse fa-2x mb-2"></i>
                        <p>Nenhum produto em estoque</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive" style="max-height: 400px;">
                        <table class="table table-sm">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Produto</th>
                                    <th>Estoque</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stock_report as $estoque): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($estoque['produto_nome']); ?></div>
                                            <?php if (!empty($estoque['variacao_nome'])): ?>
                                                <small class="text-muted"><?php echo htmlspecialchars($estoque['variacao_nome']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?php echo $estoque['quantidade']; ?></strong>
                                            <small class="text-muted">/ <?php echo $estoque['estoque_minimo']; ?></small>
                                        </td>
                                        <td>
                                            <?php if ($estoque['quantidade'] <= 0): ?>
                                                <span class="badge bg-danger">Zerado</span>
                                            <?php elseif ($estoque['quantidade'] <= $estoque['estoque_minimo']): ?>
                                                <span class="badge bg-warning">Baixo</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">OK</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Relatório de Cupons -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">
                    <i class="fas fa-tags"></i> Uso de Cupons
                </h6>
            </div>
            <div class="card-body">
                <?php if (empty($cupom_usage_report)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-tags fa-2x mb-2"></i>
                        <p>Nenhum cupom utilizado</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Tipo</th>
                                    <th>Valor</th>
                                    <th>Usos</th>
                                    <th>Limite</th>
                                    <th>Taxa de Uso</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cupom_usage_report as $cupom): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($cupom['codigo']); ?></strong></td>
                                        <td>
                                            <?php if ($cupom['tipo'] === 'percentual'): ?>
                                                <span class="badge bg-info">Percentual</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Valor Fixo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($cupom['tipo'] === 'percentual'): ?>
                                                <?php echo number_format($cupom['valor'], 1); ?>%
                                            <?php else: ?>
                                                R$ <?php echo number_format($cupom['valor'], 2, ',', '.'); ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-primary"><?php echo $cupom['quantidade_usada']; ?></span></td>
                                        <td>
                                            <?php if ($cupom['quantidade_max']): ?>
                                                <?php echo $cupom['quantidade_max']; ?>
                                            <?php else: ?>
                                                <span class="text-muted">Ilimitado</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($cupom['quantidade_max']): ?>
                                                <?php 
                                                $taxa = ($cupom['quantidade_usada'] / $cupom['quantidade_max']) * 100;
                                                $cor = $taxa >= 90 ? 'danger' : ($taxa >= 70 ? 'warning' : 'success');
                                                ?>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-<?php echo $cor; ?>" 
                                                         style="width: <?php echo min($taxa, 100); ?>%">
                                                        <?php echo number_format($taxa, 1); ?>%
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($cupom['ativo']): ?>
                                                <span class="badge bg-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inativo</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Configurar gráfico de vendas
const salesData = <?php echo json_encode($sales_report ?? []); ?>;
const salesLabels = salesData.map(item => new Date(item.data_pedido).toLocaleDateString('pt-BR'));
const salesValues = salesData.map(item => parseFloat(item.total_vendas || 0));

const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: salesLabels,
        datasets: [{
            label: 'Vendas (R$)',
            data: salesValues,
            borderColor: 'rgb(54, 162, 235)',
            backgroundColor: 'rgba(54, 162, 235, 0.1)',
            tension: 0.1,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'R$ ' + value.toLocaleString('pt-BR');
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Vendas: R$ ' + context.parsed.y.toLocaleString('pt-BR', {minimumFractionDigits: 2});
                    }
                }
            }
        }
    }
});

// Função para definir períodos predefinidos
function setPeriod(period) {
    const hoje = new Date();
    let dataInicio, dataFim;
    
    switch(period) {
        case 'today':
            dataInicio = dataFim = hoje.toISOString().split('T')[0];
            break;
        case 'yesterday':
            const ontem = new Date(hoje);
            ontem.setDate(hoje.getDate() - 1);
            dataInicio = dataFim = ontem.toISOString().split('T')[0];
            break;
        case 'this_week':
            const inicioSemana = new Date(hoje);
            inicioSemana.setDate(hoje.getDate() - hoje.getDay());
            dataInicio = inicioSemana.toISOString().split('T')[0];
            dataFim = hoje.toISOString().split('T')[0];
            break;
        case 'last_week':
            const inicioSemanaPassada = new Date(hoje);
            inicioSemanaPassada.setDate(hoje.getDate() - hoje.getDay() - 7);
            const fimSemanaPassada = new Date(inicioSemanaPassada);
            fimSemanaPassada.setDate(inicioSemanaPassada.getDate() + 6);
            dataInicio = inicioSemanaPassada.toISOString().split('T')[0];
            dataFim = fimSemanaPassada.toISOString().split('T')[0];
            break;
        case 'this_month':
            dataInicio = new Date(hoje.getFullYear(), hoje.getMonth(), 1).toISOString().split('T')[0];
            dataFim = hoje.toISOString().split('T')[0];
            break;
        case 'last_month':
            const mesPassado = new Date(hoje.getFullYear(), hoje.getMonth() - 1, 1);
            const fimMesPassado = new Date(hoje.getFullYear(), hoje.getMonth(), 0);
            dataInicio = mesPassado.toISOString().split('T')[0];
            dataFim = fimMesPassado.toISOString().split('T')[0];
            break;
        case 'last_30_days':
            const ultimos30 = new Date(hoje);
            ultimos30.setDate(hoje.getDate() - 30);
            dataInicio = ultimos30.toISOString().split('T')[0];
            dataFim = hoje.toISOString().split('T')[0];
            break;
        case 'last_90_days':
            const ultimos90 = new Date(hoje);
            ultimos90.setDate(hoje.getDate() - 90);
            dataInicio = ultimos90.toISOString().split('T')[0];
            dataFim = hoje.toISOString().split('T')[0];
            break;
        default:
            return;
    }
    
    document.getElementById('data_inicio').value = dataInicio;
    document.getElementById('data_fim').value = dataFim;
}

// Função para exportar relatórios
function exportReport(type) {
    const dataInicio = document.getElementById('data_inicio').value;
    const dataFim = document.getElementById('data_fim').value;
    
    let url = '<?php echo BASE_URL; ?>admin/export/' + type + '?';
    if (dataInicio) url += 'data_inicio=' + dataInicio + '&';
    if (dataFim) url += 'data_fim=' + dataFim;
    
    window.open(url, '_blank');
}

// CSS para impressão
const printStyles = `
    @media print {
        .btn, .card-header .dropdown, .no-print { display: none !important; }
        .card { border: 1px solid #ddd !important; margin-bottom: 20px; }
        .table { font-size: 12px; }
        .progress { background-color: #f0f0f0 !important; }
    }
`;
const styleSheet = document.createElement("style");
styleSheet.innerText = printStyles;
document.head.appendChild(styleSheet);
</script>
