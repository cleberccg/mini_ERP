<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-tags"></i> Cupons de Desconto</h1>
            <div>
                <a href="<?php echo BASE_URL; ?>admin/cupons/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Novo Cupom
                </a>
                <a href="<?php echo BASE_URL; ?>admin/cupons/export" class="btn btn-outline-success">
                    <i class="fas fa-download"></i> Exportar CSV
                </a>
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
                       placeholder="Código do cupom...">
            </div>
            <div class="col-md-2">
                <label for="filter" class="form-label">Status</label>
                <select class="form-select" id="filter" name="filter">
                    <option value="all" <?php echo ($filter ?? '') === 'all' ? 'selected' : ''; ?>>Todos</option>
                    <option value="active" <?php echo ($filter ?? '') === 'active' ? 'selected' : ''; ?>>Ativos</option>
                    <option value="inactive" <?php echo ($filter ?? '') === 'inactive' ? 'selected' : ''; ?>>Inativos</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="tipo" class="form-label">Tipo</label>
                <select class="form-select" id="tipo" name="tipo">
                    <option value="">Todos</option>
                    <option value="percentual" <?php echo ($_GET['tipo'] ?? '') === 'percentual' ? 'selected' : ''; ?>>Percentual</option>
                    <option value="valor_fixo" <?php echo ($_GET['tipo'] ?? '') === 'valor_fixo' ? 'selected' : ''; ?>>Valor Fixo</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="vencimento" class="form-label">Vencimento</label>
                <select class="form-select" id="vencimento" name="vencimento">
                    <option value="">Todos</option>
                    <option value="vigente" <?php echo ($_GET['vencimento'] ?? '') === 'vigente' ? 'selected' : ''; ?>>Vigente</option>
                    <option value="vencido" <?php echo ($_GET['vencimento'] ?? '') === 'vencido' ? 'selected' : ''; ?>>Vencido</option>
                    <option value="futuro" <?php echo ($_GET['vencimento'] ?? '') === 'futuro' ? 'selected' : ''; ?>>Futuro</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="ordenar" class="form-label">Ordenar por</label>
                <select class="form-select" id="ordenar" name="ordenar">
                    <option value="created_at DESC" <?php echo ($_GET['ordenar'] ?? '') === 'created_at DESC' ? 'selected' : ''; ?>>Mais Recentes</option>
                    <option value="codigo" <?php echo ($_GET['ordenar'] ?? '') === 'codigo' ? 'selected' : ''; ?>>Código</option>
                    <option value="data_fim" <?php echo ($_GET['ordenar'] ?? '') === 'data_fim' ? 'selected' : ''; ?>>Vencimento</option>
                    <option value="quantidade_usada DESC" <?php echo ($_GET['ordenar'] ?? '') === 'quantidade_usada DESC' ? 'selected' : ''; ?>>Mais Usados</option>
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

<!-- Lista de cupons -->
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Lista de Cupons
                <span class="badge bg-secondary"><?php echo count($cupons ?? []); ?></span>
            </h5>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-warning" onclick="toggleSelection()">
                    <i class="fas fa-check-square"></i> Selecionar Todos
                </button>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" 
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-cog"></i> Ações em Lote
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="bulkAction('activate')">
                            <i class="fas fa-check-circle text-success"></i> Ativar Selecionados
                        </a></li>
                        <li><a class="dropdown-item" href="#" onclick="bulkAction('deactivate')">
                            <i class="fas fa-times-circle text-warning"></i> Desativar Selecionados
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#" onclick="bulkAction('delete')">
                            <i class="fas fa-trash"></i> Excluir Selecionados
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <?php if (empty($cupons)): ?>
            <div class="text-center py-5">
                <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Nenhum cupom encontrado</h5>
                <p class="text-muted">Os cupons aparecerão aqui conforme forem sendo criados.</p>
                <a href="<?php echo BASE_URL; ?>admin/cupons/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Criar Primeiro Cupom
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;">
                                <input type="checkbox" class="form-check-input" id="selectAll" onchange="toggleSelectAll()">
                            </th>
                            <th>Código</th>
                            <th>Tipo</th>
                            <th>Valor</th>
                            <th>Valor Mínimo</th>
                            <th>Período</th>
                            <th>Uso</th>
                            <th>Status</th>
                            <th style="width: 150px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cupons as $cupom): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input item-checkbox" 
                                           value="<?php echo $cupom['id']; ?>">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <strong><?php echo htmlspecialchars($cupom['codigo']); ?></strong>
                                            <br>
                                            <small class="text-muted">ID: <?php echo $cupom['id']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($cupom['tipo'] === 'percentual'): ?>
                                        <span class="badge bg-info">
                                            <i class="fas fa-percentage"></i> Percentual
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-dollar-sign"></i> Valor Fixo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($cupom['tipo'] === 'percentual'): ?>
                                        <strong><?php echo number_format($cupom['valor'], 1); ?>%</strong>
                                    <?php else: ?>
                                        <strong>R$ <?php echo number_format($cupom['valor'], 2, ',', '.'); ?></strong>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($cupom['valor_minimo'] > 0): ?>
                                        R$ <?php echo number_format($cupom['valor_minimo'], 2, ',', '.'); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Sem mínimo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small>
                                        <strong>Início:</strong> <?php echo date('d/m/Y', strtotime($cupom['data_inicio'])); ?><br>
                                        <strong>Fim:</strong> <?php echo date('d/m/Y', strtotime($cupom['data_fim'])); ?>
                                    </small>
                                    <?php
                                    $hoje = new DateTime();
                                    $inicio = new DateTime($cupom['data_inicio']);
                                    $fim = new DateTime($cupom['data_fim']);
                                    
                                    if ($hoje < $inicio): ?>
                                        <br><span class="badge bg-secondary">Futuro</span>
                                    <?php elseif ($hoje > $fim): ?>
                                        <br><span class="badge bg-danger">Vencido</span>
                                    <?php else: ?>
                                        <br><span class="badge bg-success">Vigente</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="text-center">
                                        <strong><?php echo number_format($cupom['quantidade_usada'] ?? 0); ?></strong>
                                        <?php if (!empty($cupom['quantidade_max'])): ?>
                                            / <?php echo number_format($cupom['quantidade_max']); ?>
                                            <?php 
                                            $percentual = ($cupom['quantidade_usada'] / $cupom['quantidade_max']) * 100;
                                            $cor = $percentual >= 90 ? 'danger' : ($percentual >= 70 ? 'warning' : 'success');
                                            ?>
                                            <div class="progress mt-1" style="height: 4px;">
                                                <div class="progress-bar bg-<?php echo $cor; ?>" 
                                                     style="width: <?php echo min($percentual, 100); ?>%"></div>
                                            </div>
                                        <?php else: ?>
                                            <br><small class="text-muted">Ilimitado</small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($cupom['ativo']): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Ativo
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times"></i> Inativo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo BASE_URL; ?>admin/cupons/view?id=<?php echo $cupom['id']; ?>" 
                                           class="btn btn-sm btn-outline-info" title="Visualizar">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>admin/cupons/edit?id=<?php echo $cupom['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="deleteCupom(<?php echo $cupom['id']; ?>)" title="Excluir">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Scripts para funcionalidades da página -->
<script>
// Toggle de seleção
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.item-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function toggleSelection() {
    const selectAll = document.getElementById('selectAll');
    selectAll.checked = !selectAll.checked;
    toggleSelectAll();
}

// Ações em lote
function bulkAction(action) {
    const selectedIds = Array.from(document.querySelectorAll('.item-checkbox:checked'))
                            .map(checkbox => checkbox.value);
    
    if (selectedIds.length === 0) {
        alert('Selecione pelo menos um cupom');
        return;
    }
    
    let confirmMessage = '';
    switch (action) {
        case 'activate':
            confirmMessage = `Ativar ${selectedIds.length} cupom(ns) selecionado(s)?`;
            break;
        case 'deactivate':
            confirmMessage = `Desativar ${selectedIds.length} cupom(ns) selecionado(s)?`;
            break;
        case 'delete':
            confirmMessage = `Excluir ${selectedIds.length} cupom(ns) selecionado(s)? Esta ação não pode ser desfeita.`;
            break;
    }
    
    if (confirm(confirmMessage)) {
        // Enviar requisição AJAX
        fetch('<?php echo BASE_URL; ?>admin/cupons/bulk', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: action,
                ids: selectedIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro: ' + (data.message || 'Falha na operação'));
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro na comunicação com o servidor');
        });
    }
}

// Excluir cupom individual
function deleteCupom(id) {
    if (confirm('Excluir este cupom? Esta ação não pode ser desfeita.')) {
        fetch('<?php echo BASE_URL; ?>admin/cupons/delete', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erro: ' + (data.message || 'Falha ao excluir'));
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro na comunicação com o servidor');
        });
    }
}

// Auto-refresh da página a cada 30 segundos (opcional)
// setInterval(() => location.reload(), 30000);
</script>
