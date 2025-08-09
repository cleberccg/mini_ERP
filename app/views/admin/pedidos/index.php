<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-shopping-cart"></i> Pedidos</h1>
            <div>
                <a href="<?php echo BASE_URL; ?>admin/pedidos/export" class="btn btn-outline-success">
                    <i class="fas fa-download"></i> Exportar CSV
                </a>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary dropdown-toggle" 
                            data-bs-toggle="dropdown">
                        <i class="fas fa-filter"></i> Filtros Rápidos
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="?status=pendente">Pendentes</a></li>
                        <li><a class="dropdown-item" href="?status=confirmado">Confirmados</a></li>
                        <li><a class="dropdown-item" href="?status=enviado">Enviados</a></li>
                        <li><a class="dropdown-item" href="?status=entregue">Entregues</a></li>
                        <li><a class="dropdown-item" href="?status=cancelado">Cancelados</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="?periodo=hoje">Hoje</a></li>
                        <li><a class="dropdown-item" href="?periodo=semana">Esta Semana</a></li>
                        <li><a class="dropdown-item" href="?periodo=mes">Este Mês</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estatísticas -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-left-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total de Pedidos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo number_format($stats['total_pedidos']); ?>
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
        <div class="card border-left-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Pendentes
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
        <div class="card border-left-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Faturamento (Mês)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            R$ <?php echo number_format($stats['faturamento_mes'], 2, ',', '.'); ?>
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
                            Ticket Médio
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            R$ <?php echo number_format($stats['ticket_medio'], 2, ',', '.'); ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Buscar</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" 
                       placeholder="ID, nome, email...">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Todos</option>
                    <option value="pendente" <?php echo ($_GET['status'] ?? '') === 'pendente' ? 'selected' : ''; ?>>Pendente</option>
                    <option value="confirmado" <?php echo ($_GET['status'] ?? '') === 'confirmado' ? 'selected' : ''; ?>>Confirmado</option>
                    <option value="processando" <?php echo ($_GET['status'] ?? '') === 'processando' ? 'selected' : ''; ?>>Processando</option>
                    <option value="enviado" <?php echo ($_GET['status'] ?? '') === 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                    <option value="entregue" <?php echo ($_GET['status'] ?? '') === 'entregue' ? 'selected' : ''; ?>>Entregue</option>
                    <option value="cancelado" <?php echo ($_GET['status'] ?? '') === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="data_inicio" class="form-label">Data Início</label>
                <input type="date" class="form-control" id="data_inicio" name="data_inicio" 
                       value="<?php echo $_GET['data_inicio'] ?? ''; ?>">
            </div>
            <div class="col-md-2">
                <label for="data_fim" class="form-label">Data Fim</label>
                <input type="date" class="form-control" id="data_fim" name="data_fim" 
                       value="<?php echo $_GET['data_fim'] ?? ''; ?>">
            </div>
            <div class="col-md-2">
                <label for="ordenar" class="form-label">Ordenar por</label>
                <select class="form-select" id="ordenar" name="ordenar">
                    <option value="created_at_desc" <?php echo ($_GET['ordenar'] ?? '') === 'created_at_desc' ? 'selected' : ''; ?>>Mais Recentes</option>
                    <option value="created_at_asc" <?php echo ($_GET['ordenar'] ?? '') === 'created_at_asc' ? 'selected' : ''; ?>>Mais Antigos</option>
                    <option value="total_desc" <?php echo ($_GET['ordenar'] ?? '') === 'total_desc' ? 'selected' : ''; ?>>Maior Valor</option>
                    <option value="total_asc" <?php echo ($_GET['ordenar'] ?? '') === 'total_asc' ? 'selected' : ''; ?>>Menor Valor</option>
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Lista de pedidos -->
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Lista de Pedidos
                <span class="badge bg-secondary"><?php echo $total_pedidos; ?></span>
            </h5>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-warning" onclick="toggleSelection()">
                    <i class="fas fa-check-square"></i> Selecionar Todos
                </button>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" 
                            data-bs-toggle="dropdown" id="actionsBtn" style="display: none;">
                        <i class="fas fa-cogs"></i> Ações em Lote
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="updateStatusSelected('confirmado')">
                            <i class="fas fa-check text-success"></i> Confirmar Selecionados
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="updateStatusSelected('processando')">
                            <i class="fas fa-cogs text-info"></i> Marcar como Processando
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="updateStatusSelected('enviado')">
                            <i class="fas fa-truck text-primary"></i> Marcar como Enviado
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="updateStatusSelected('entregue')">
                            <i class="fas fa-check-circle text-success"></i> Marcar como Entregue
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="updateStatusSelected('cancelado')">
                            <i class="fas fa-times text-danger"></i> Cancelar Selecionados
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($pedidos)): ?>
            <div class="p-4 text-center text-muted">
                <i class="fas fa-inbox fa-3x mb-3"></i><br>
                <h5>Nenhum pedido encontrado</h5>
                <p>Os pedidos aparecerão aqui conforme forem sendo realizados.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="40">
                                <input type="checkbox" class="form-check-input" id="selectAll">
                            </th>
                            <th>Pedido</th>
                            <th>Cliente</th>
                            <th>Itens</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Data</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $pedido): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input pedido-checkbox" 
                                           value="<?php echo $pedido['id']; ?>">
                                </td>
                                <td>
                                    <div>
                                        <strong>
                                            <a href="<?php echo BASE_URL; ?>admin/pedidos/view?id=<?php echo $pedido['id']; ?>" 
                                               class="text-decoration-none">
                                                #<?php echo $pedido['id']; ?>
                                            </a>
                                        </strong>
                                        <?php if (!empty($pedido['cupom_codigo'])): ?>
                                            <br><small class="text-success">
                                                <i class="fas fa-ticket-alt"></i> <?php echo htmlspecialchars($pedido['cupom_codigo']); ?>
                                                (-R$ <?php echo number_format($pedido['desconto'], 2, ',', '.'); ?>)
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong><?php echo htmlspecialchars($pedido['cliente_nome']); ?></strong>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($pedido['cliente_email']); ?></small>
                                        <?php if (!empty($pedido['cliente_telefone'])): ?>
                                            <br><small class="text-muted">
                                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($pedido['cliente_telefone']); ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        <?php echo $pedido['total_itens']; ?> 
                                        <?php echo $pedido['total_itens'] == 1 ? 'item' : 'itens'; ?>
                                    </span>
                                    <br><small class="text-muted">
                                        <?php echo $pedido['quantidade_total']; ?> unidades
                                    </small>
                                </td>
                                <td>
                                    <div>
                                        <strong>R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></strong>
                                        <?php if ($pedido['frete'] > 0): ?>
                                            <br><small class="text-muted">
                                                Frete: R$ <?php echo number_format($pedido['frete'], 2, ',', '.'); ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge status-<?php echo $pedido['status']; ?>">
                                        <?php echo ucfirst($pedido['status']); ?>
                                    </span>
                                    
                                    <?php if ($pedido['status'] === 'enviado' && !empty($pedido['codigo_rastreamento'])): ?>
                                        <br><small class="text-muted">
                                            <i class="fas fa-truck"></i> <?php echo htmlspecialchars($pedido['codigo_rastreamento']); ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div>
                                        <small><?php echo date('d/m/Y', strtotime($pedido['created_at'])); ?></small>
                                        <br><small class="text-muted"><?php echo date('H:i', strtotime($pedido['created_at'])); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo BASE_URL; ?>admin/pedidos/view?id=<?php echo $pedido['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Visualizar">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-info dropdown-toggle" 
                                                    data-bs-toggle="dropdown" title="Alterar Status">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <?php if ($pedido['status'] === 'pendente'): ?>
                                                    <li><a class="dropdown-item" href="#" 
                                                           onclick="updateStatus(<?php echo $pedido['id']; ?>, 'confirmado')">
                                                        <i class="fas fa-check text-success"></i> Confirmar
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="#" 
                                                           onclick="updateStatus(<?php echo $pedido['id']; ?>, 'cancelado')">
                                                        <i class="fas fa-times text-danger"></i> Cancelar
                                                    </a></li>
                                                <?php elseif ($pedido['status'] === 'confirmado'): ?>
                                                    <li><a class="dropdown-item" href="#" 
                                                           onclick="updateStatus(<?php echo $pedido['id']; ?>, 'processando')">
                                                        <i class="fas fa-cogs text-info"></i> Processando
                                                    </a></li>
                                                <?php elseif ($pedido['status'] === 'processando'): ?>
                                                    <li><a class="dropdown-item" href="#" 
                                                           onclick="showEnvioModal(<?php echo $pedido['id']; ?>)">
                                                        <i class="fas fa-truck text-primary"></i> Marcar como Enviado
                                                    </a></li>
                                                <?php elseif ($pedido['status'] === 'enviado'): ?>
                                                    <li><a class="dropdown-item" href="#" 
                                                           onclick="updateStatus(<?php echo $pedido['id']; ?>, 'entregue')">
                                                        <i class="fas fa-check-circle text-success"></i> Marcar como Entregue
                                                    </a></li>
                                                <?php endif; ?>
                                                
                                                <?php if (!in_array($pedido['status'], ['cancelado', 'entregue'])): ?>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item" href="#" 
                                                           onclick="updateStatus(<?php echo $pedido['id']; ?>, 'cancelado')">
                                                        <i class="fas fa-times text-danger"></i> Cancelar
                                                    </a></li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                        
                                        <a href="<?php echo BASE_URL; ?>admin/pedidos/print?id=<?php echo $pedido['id']; ?>" 
                                           class="btn btn-sm btn-outline-secondary" target="_blank" title="Imprimir">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if ($total_paginas > 1): ?>
        <div class="card-footer">
            <nav aria-label="Navegação de páginas">
                <ul class="pagination justify-content-center mb-0">
                    <?php if ($pagina_atual > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagina_atual - 1])); ?>">
                                <i class="fas fa-chevron-left"></i> Anterior
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $pagina_atual - 2); $i <= min($total_paginas, $pagina_atual + 2); $i++): ?>
                        <li class="page-item <?php echo $i === $pagina_atual ? 'active' : ''; ?>">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($pagina_atual < $total_paginas): ?>
                        <li class="page-item">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagina_atual + 1])); ?>">
                                Próxima <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <div class="text-center mt-2">
                <small class="text-muted">
                    Página <?php echo $pagina_atual; ?> de <?php echo $total_paginas; ?> 
                    (<?php echo $total_pedidos; ?> pedidos no total)
                </small>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal de Código de Rastreamento -->
<div class="modal fade" id="envioModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-truck"></i> Marcar como Enviado
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>admin/pedidos/update-status">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                    <input type="hidden" name="pedido_id" id="envioPedidoId">
                    <input type="hidden" name="status" value="enviado">
                    
                    <div class="mb-3">
                        <label for="codigoRastreamento" class="form-label">Código de Rastreamento (opcional):</label>
                        <input type="text" class="form-control" id="codigoRastreamento" 
                               name="codigo_rastreamento" maxlength="50"
                               placeholder="Ex: BR123456789BR">
                        <div class="form-text">
                            Código fornecido pelos Correios ou transportadora
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="observacaoEnvio" class="form-label">Observações (opcional):</label>
                        <textarea class="form-control" id="observacaoEnvio" 
                                  name="observacao" rows="3" maxlength="500"
                                  placeholder="Informações adicionais sobre o envio..."></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="enviarEmailCliente" 
                               name="enviar_email" value="1" checked>
                        <label class="form-check-label" for="enviarEmailCliente">
                            Enviar email de confirmação para o cliente
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-truck"></i> Confirmar Envio
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let selectedPedidos = [];

$(document).ready(function() {
    // Seleção múltipla
    $('#selectAll').on('change', function() {
        $('.pedido-checkbox').prop('checked', this.checked);
        updateSelectedPedidos();
    });
    
    $('.pedido-checkbox').on('change', function() {
        updateSelectedPedidos();
        
        // Atualizar estado do checkbox "Selecionar Todos"
        const total = $('.pedido-checkbox').length;
        const checked = $('.pedido-checkbox:checked').length;
        
        $('#selectAll').prop('indeterminate', checked > 0 && checked < total);
        $('#selectAll').prop('checked', checked === total);
    });
    
    // Auto-submit dos filtros
    $('#search, #status, #data_inicio, #data_fim, #ordenar').on('change', function() {
        $(this).closest('form').submit();
    });
});

function updateSelectedPedidos() {
    selectedPedidos = [];
    $('.pedido-checkbox:checked').each(function() {
        selectedPedidos.push($(this).val());
    });
    
    if (selectedPedidos.length > 0) {
        $('#actionsBtn').show();
    } else {
        $('#actionsBtn').hide();
    }
}

function toggleSelection() {
    const allChecked = $('.pedido-checkbox:checked').length === $('.pedido-checkbox').length;
    $('.pedido-checkbox').prop('checked', !allChecked);
    $('#selectAll').prop('checked', !allChecked);
    updateSelectedPedidos();
}

function updateStatus(pedidoId, novoStatus) {
    if (confirm(`Tem certeza que deseja alterar o status do pedido #${pedidoId} para "${novoStatus}"?`)) {
        const form = $('<form>', {
            method: 'POST',
            action: '<?php echo BASE_URL; ?>admin/pedidos/update-status'
        });
        
        form.append($('<input>', {
            type: 'hidden',
            name: 'pedido_id',
            value: pedidoId
        }));
        
        form.append($('<input>', {
            type: 'hidden',
            name: 'status',
            value: novoStatus
        }));
        
        form.append($('<input>', {
            type: 'hidden',
            name: 'csrf_token',
            value: $('meta[name="csrf-token"]').attr('content')
        }));
        
        $('body').append(form);
        form.submit();
    }
}

function updateStatusSelected(novoStatus) {
    if (selectedPedidos.length === 0) {
        alert('Nenhum pedido selecionado.');
        return;
    }
    
    if (confirm(`Tem certeza que deseja alterar o status de ${selectedPedidos.length} pedido(s) para "${novoStatus}"?`)) {
        const form = $('<form>', {
            method: 'POST',
            action: '<?php echo BASE_URL; ?>admin/pedidos/update-status-multiple'
        });
        
        selectedPedidos.forEach(function(id) {
            form.append($('<input>', {
                type: 'hidden',
                name: 'pedidos[]',
                value: id
            }));
        });
        
        form.append($('<input>', {
            type: 'hidden',
            name: 'status',
            value: novoStatus
        }));
        
        form.append($('<input>', {
            type: 'hidden',
            name: 'csrf_token',
            value: $('meta[name="csrf-token"]').attr('content')
        }));
        
        $('body').append(form);
        form.submit();
    }
}

function showEnvioModal(pedidoId) {
    $('#envioPedidoId').val(pedidoId);
    $('#codigoRastreamento').val('');
    $('#observacaoEnvio').val('');
    $('#enviarEmailCliente').prop('checked', true);
    $('#envioModal').modal('show');
}
</script>
