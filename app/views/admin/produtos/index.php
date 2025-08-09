<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-box"></i> Produtos</h1>
            <div>
                <a href="<?php echo BASE_URL; ?>admin/produtos/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Novo Produto
                </a>
                <a href="<?php echo BASE_URL; ?>admin/produtos/export" class="btn btn-outline-success">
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
                       placeholder="Nome do produto...">
            </div>
            <div class="col-md-2">
                <label for="categoria" class="form-label">Categoria</label>
                <select class="form-select" id="categoria" name="categoria">
                    <option value="">Todas</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?php echo htmlspecialchars($categoria); ?>" 
                                <?php echo ($_GET['categoria'] ?? '') === $categoria ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($categoria); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Todos</option>
                    <option value="ativo" <?php echo ($_GET['status'] ?? '') === 'ativo' ? 'selected' : ''; ?>>Ativo</option>
                    <option value="inativo" <?php echo ($_GET['status'] ?? '') === 'inativo' ? 'selected' : ''; ?>>Inativo</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="estoque" class="form-label">Estoque</label>
                <select class="form-select" id="estoque" name="estoque">
                    <option value="">Todos</option>
                    <option value="baixo" <?php echo ($_GET['estoque'] ?? '') === 'baixo' ? 'selected' : ''; ?>>Baixo</option>
                    <option value="zero" <?php echo ($_GET['estoque'] ?? '') === 'zero' ? 'selected' : ''; ?>>Zerado</option>
                    <option value="normal" <?php echo ($_GET['estoque'] ?? '') === 'normal' ? 'selected' : ''; ?>>Normal</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="ordenar" class="form-label">Ordenar por</label>
                <select class="form-select" id="ordenar" name="ordenar">
                    <option value="nome" <?php echo ($_GET['ordenar'] ?? '') === 'nome' ? 'selected' : ''; ?>>Nome</option>
                    <option value="preco" <?php echo ($_GET['ordenar'] ?? '') === 'preco' ? 'selected' : ''; ?>>Preço</option>
                    <option value="created_at" <?php echo ($_GET['ordenar'] ?? '') === 'created_at' ? 'selected' : ''; ?>>Data</option>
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

<!-- Lista de produtos -->
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> Lista de Produtos
                <span class="badge bg-secondary"><?php echo $total_produtos; ?></span>
            </h5>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-warning" onclick="toggleSelection()">
                    <i class="fas fa-check-square"></i> Selecionar Todos
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteSelected()" id="deleteSelectedBtn" style="display: none;">
                    <i class="fas fa-trash"></i> Excluir Selecionados
                </button>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if (empty($produtos)): ?>
            <div class="p-4 text-center text-muted">
                <i class="fas fa-box-open fa-3x mb-3"></i><br>
                <h5>Nenhum produto encontrado</h5>
                <p>Clique no botão "Novo Produto" para começar.</p>
                <a href="<?php echo BASE_URL; ?>admin/produtos/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Criar Primeiro Produto
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="40">
                                <input type="checkbox" class="form-check-input" id="selectAll">
                            </th>
                            <th width="80">Imagem</th>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th>Preço</th>
                            <th>Estoque</th>
                            <th>Status</th>
                            <th>Data</th>
                            <th width="120">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input product-checkbox" 
                                           value="<?php echo $produto['id']; ?>">
                                </td>
                                <td>
                                    <?php if ($produto['imagem']): ?>
                                        <img src="<?php echo BASE_URL . 'uploads/' . $produto['imagem']; ?>" 
                                             alt="<?php echo htmlspecialchars($produto['nome']); ?>" 
                                             class="rounded border" style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light rounded border d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div>
                                        <strong><?php echo htmlspecialchars($produto['nome']); ?></strong>
                                        <?php if (!empty($produto['descricao'])): ?>
                                            <br><small class="text-muted text-truncate d-block" style="max-width: 200px;">
                                                <?php echo htmlspecialchars($produto['descricao']); ?>
                                            </small>
                                        <?php endif; ?>
                                        <?php if ($produto['total_variacoes'] > 0): ?>
                                            <br><small class="text-info">
                                                <i class="fas fa-layer-group"></i> <?php echo $produto['total_variacoes']; ?> variações
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($produto['categoria'])): ?>
                                        <span class="badge bg-light text-dark">
                                            <?php echo htmlspecialchars($produto['categoria']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($produto['preco_min'] === $produto['preco_max']): ?>
                                        <strong>R$ <?php echo number_format($produto['preco_min'], 2, ',', '.'); ?></strong>
                                    <?php else: ?>
                                        <div class="small">
                                            <strong>R$ <?php echo number_format($produto['preco_min'], 2, ',', '.'); ?></strong><br>
                                            <span class="text-muted">até R$ <?php echo number_format($produto['preco_max'], 2, ',', '.'); ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $estoque_total = $produto['estoque_total'];
                                    $estoque_class = 'success';
                                    
                                    if ($estoque_total == 0) {
                                        $estoque_class = 'danger';
                                    } elseif ($estoque_total <= 10) {
                                        $estoque_class = 'warning';
                                    }
                                    ?>
                                    <span class="badge bg-<?php echo $estoque_class; ?>">
                                        <?php echo $estoque_total; ?> unidades
                                    </span>
                                    <?php if ($produto['produtos_baixo_estoque'] > 0): ?>
                                        <br><small class="text-warning">
                                            <i class="fas fa-exclamation-triangle"></i> 
                                            <?php echo $produto['produtos_baixo_estoque']; ?> com estoque baixo
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($produto['ativo']): ?>
                                        <span class="badge bg-success">Ativo</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inativo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small><?php echo date('d/m/Y', strtotime($produto['created_at'])); ?></small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo BASE_URL; ?>admin/produtos/edit?id=<?php echo $produto['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>admin/produtos/view?id=<?php echo $produto['id']; ?>" 
                                           class="btn btn-sm btn-outline-info" title="Visualizar">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmDelete(<?php echo $produto['id']; ?>, '<?php echo addslashes($produto['nome']); ?>')" 
                                                title="Excluir">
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
                    (<?php echo $total_produtos; ?> produtos no total)
                </small>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal de Confirmação de Exclusão -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning"></i> Confirmar Exclusão
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja excluir o produto <strong id="productName"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i>
                    Esta ação não pode ser desfeita. Todas as variações e histórico de estoque serão perdidos.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash"></i> Excluir
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let selectedProducts = [];
let productToDelete = null;

$(document).ready(function() {
    // Seleção múltipla
    $('#selectAll').on('change', function() {
        $('.product-checkbox').prop('checked', this.checked);
        updateSelectedProducts();
    });
    
    $('.product-checkbox').on('change', function() {
        updateSelectedProducts();
        
        // Atualizar estado do checkbox "Selecionar Todos"
        const total = $('.product-checkbox').length;
        const checked = $('.product-checkbox:checked').length;
        
        $('#selectAll').prop('indeterminate', checked > 0 && checked < total);
        $('#selectAll').prop('checked', checked === total);
    });
    
    // Auto-submit do formulário de filtros
    $('#search, #categoria, #status, #estoque, #ordenar').on('change', function() {
        $(this).closest('form').submit();
    });
});

function updateSelectedProducts() {
    selectedProducts = [];
    $('.product-checkbox:checked').each(function() {
        selectedProducts.push($(this).val());
    });
    
    if (selectedProducts.length > 0) {
        $('#deleteSelectedBtn').show();
    } else {
        $('#deleteSelectedBtn').hide();
    }
}

function toggleSelection() {
    const allChecked = $('.product-checkbox:checked').length === $('.product-checkbox').length;
    $('.product-checkbox').prop('checked', !allChecked);
    $('#selectAll').prop('checked', !allChecked);
    updateSelectedProducts();
}

function confirmDelete(id, name) {
    productToDelete = id;
    $('#productName').text(name);
    $('#deleteModal').modal('show');
}

$('#confirmDeleteBtn').on('click', function() {
    if (productToDelete) {
        const form = $('<form>', {
            method: 'POST',
            action: '<?php echo BASE_URL; ?>admin/produtos/delete'
        });
        
        form.append($('<input>', {
            type: 'hidden',
            name: 'id',
            value: productToDelete
        }));
        
        form.append($('<input>', {
            type: 'hidden',
            name: 'csrf_token',
            value: $('meta[name="csrf-token"]').attr('content')
        }));
        
        $('body').append(form);
        form.submit();
    }
});

function deleteSelected() {
    if (selectedProducts.length === 0) {
        alert('Nenhum produto selecionado.');
        return;
    }
    
    if (confirm(`Tem certeza que deseja excluir ${selectedProducts.length} produto(s) selecionado(s)?`)) {
        const form = $('<form>', {
            method: 'POST',
            action: '<?php echo BASE_URL; ?>admin/produtos/delete-multiple'
        });
        
        selectedProducts.forEach(function(id) {
            form.append($('<input>', {
                type: 'hidden',
                name: 'ids[]',
                value: id
            }));
        });
        
        form.append($('<input>', {
            type: 'hidden',
            name: 'csrf_token',
            value: $('meta[name="csrf-token"]').attr('content')
        }));
        
        $('body').append(form);
        form.submit();
    }
}
</script>
