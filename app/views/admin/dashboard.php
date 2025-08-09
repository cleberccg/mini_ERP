<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-chart-bar"></i> Dashboard</h1>
            <div>
                <span class="badge bg-info">
                    <i class="fas fa-clock"></i> <?php echo date('d/m/Y H:i'); ?>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Cards de estatísticas -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total de Produtos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo number_format($stats['total_produtos']); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Vendas do Mês
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            R$ <?php echo number_format($stats['vendas_mes'], 2, ',', '.'); ?>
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
        <div class="card border-left-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Pedidos Pendentes
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo number_format($stats['pedidos_pendentes']); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Estoque Baixo
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo number_format($stats['produtos_baixo_estoque']); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Pedidos recentes -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-shopping-cart"></i> Pedidos Recentes
                    <a href="<?php echo BASE_URL; ?>admin/pedidos" class="btn btn-sm btn-outline-primary float-end">
                        Ver Todos
                    </a>
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pedidos_recentes)): ?>
                    <div class="p-3 text-center text-muted">
                        <i class="fas fa-inbox fa-2x mb-2"></i><br>
                        Nenhum pedido encontrado
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Pedido</th>
                                    <th>Cliente</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Data</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pedidos_recentes as $pedido): ?>
                                    <tr>
                                        <td>
                                            <a href="<?php echo BASE_URL; ?>admin/pedidos/view?id=<?php echo $pedido['id']; ?>" 
                                               class="text-decoration-none">
                                                #<?php echo $pedido['id']; ?>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 150px;">
                                                <?php echo htmlspecialchars($pedido['cliente_nome']); ?>
                                            </div>
                                            <small class="text-muted"><?php echo htmlspecialchars($pedido['cliente_email']); ?></small>
                                        </td>
                                        <td>R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge status-<?php echo $pedido['status']; ?>">
                                                <?php echo ucfirst($pedido['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small><?php echo date('d/m/Y H:i', strtotime($pedido['created_at'])); ?></small>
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

    <!-- Produtos com estoque baixo -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle text-warning"></i> Estoque Baixo
                    <a href="<?php echo BASE_URL; ?>admin/produtos/low-stock" class="btn btn-sm btn-outline-warning float-end">
                        Ver Todos
                    </a>
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($produtos_baixo_estoque)): ?>
                    <div class="p-3 text-center text-muted">
                        <i class="fas fa-check-circle fa-2x mb-2 text-success"></i><br>
                        Todos os produtos têm estoque adequado
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th>Variação</th>
                                    <th>Estoque</th>
                                    <th>Mínimo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $count = 0;
                                foreach ($produtos_baixo_estoque as $produto): 
                                    if ($count >= 5) break; // Mostrar apenas 5 no dashboard
                                    $count++;
                                ?>
                                    <tr>
                                        <td>
                                            <div class="text-truncate" style="max-width: 120px;">
                                                <?php echo htmlspecialchars($produto['produto_nome']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 120px;">
                                                <?php echo htmlspecialchars($produto['variacao_nome']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger">
                                                <?php echo $produto['quantidade']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo $produto['estoque_minimo']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (count($produtos_baixo_estoque) > 5): ?>
                        <div class="card-footer text-center">
                            <small class="text-muted">
                                E mais <?php echo count($produtos_baixo_estoque) - 5; ?> produto(s) com estoque baixo
                            </small>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Cupons ativos -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-ticket-alt"></i> Cupons Ativos
                    <a href="<?php echo BASE_URL; ?>admin/cupons" class="btn btn-sm btn-outline-success float-end">
                        Gerenciar
                    </a>
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($cupons_ativos)): ?>
                    <div class="p-3 text-center text-muted">
                        <i class="fas fa-tag fa-2x mb-2"></i><br>
                        Nenhum cupom ativo no momento
                        <br><br>
                        <a href="<?php echo BASE_URL; ?>admin/cupons/create" class="btn btn-sm btn-success">
                            <i class="fas fa-plus"></i> Criar Cupom
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Código</th>
                                    <th>Tipo</th>
                                    <th>Valor</th>
                                    <th>Usado</th>
                                    <th>Válido até</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $count = 0;
                                foreach ($cupons_ativos as $cupom): 
                                    if ($count >= 5) break; // Mostrar apenas 5 no dashboard
                                    $count++;
                                ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary"><?php echo htmlspecialchars($cupom['codigo']); ?></span>
                                        </td>
                                        <td>
                                            <?php echo $cupom['tipo'] === 'percentual' ? 'Percentual' : 'Valor Fixo'; ?>
                                        </td>
                                        <td>
                                            <?php if ($cupom['tipo'] === 'percentual'): ?>
                                                <?php echo $cupom['valor']; ?>%
                                            <?php else: ?>
                                                R$ <?php echo number_format($cupom['valor'], 2, ',', '.'); ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo $cupom['quantidade_usada']; ?>/<?php echo $cupom['quantidade_max'] ?: '∞'; ?>
                                        </td>
                                        <td>
                                            <small><?php echo date('d/m/Y', strtotime($cupom['data_fim'])); ?></small>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (count($cupons_ativos) > 5): ?>
                        <div class="card-footer text-center">
                            <small class="text-muted">
                                E mais <?php echo count($cupons_ativos) - 5; ?> cupom(s) ativo(s)
                            </small>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Ações rápidas -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt"></i> Ações Rápidas
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo BASE_URL; ?>admin/produtos/create" class="btn btn-outline-primary">
                        <i class="fas fa-plus"></i> Novo Produto
                    </a>
                    <a href="<?php echo BASE_URL; ?>admin/cupons/create" class="btn btn-outline-success">
                        <i class="fas fa-ticket-alt"></i> Novo Cupom
                    </a>
                    <a href="<?php echo BASE_URL; ?>admin/pedidos" class="btn btn-outline-info">
                        <i class="fas fa-list"></i> Ver Pedidos
                    </a>
                    <a href="<?php echo BASE_URL; ?>admin/reports" class="btn btn-outline-warning">
                        <i class="fas fa-chart-line"></i> Relatórios
                    </a>
                </div>
            </div>
        </div>

        <!-- Estatísticas rápidas -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle"></i> Hoje
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="h4 text-success mb-0">
                            R$ <?php echo number_format($stats['vendas_hoje'], 2, ',', '.'); ?>
                        </div>
                        <small class="text-muted">Vendas</small>
                    </div>
                    <div class="col-6">
                        <div class="h4 text-info mb-0">
                            <?php echo $stats['cupons_ativos']; ?>
                        </div>
                        <small class="text-muted">Cupons Ativos</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Atualizar dados a cada 5 minutos
    setInterval(function() {
        location.reload();
    }, 300000); // 5 minutos
    
    // Adicionar tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});
</script>
