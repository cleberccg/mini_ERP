<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>
                <i class="fas fa-eye"></i> Visualizar Produto
            </h1>
            <div>
                <a href="<?php echo BASE_URL; ?>admin/produtos" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
                <a href="<?php echo BASE_URL; ?>admin/produtos/edit?id=<?php echo $produto['id']; ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <a href="<?php echo BASE_URL; ?>produtos/view?id=<?php echo $produto['id']; ?>" 
                   class="btn btn-outline-info" target="_blank">
                    <i class="fas fa-external-link-alt"></i> Ver na Loja
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Informações principais -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> 
                        <?php echo htmlspecialchars($produto['nome']); ?>
                    </h5>
                    <div>
                        <?php if ($produto['ativo']): ?>
                            <span class="badge bg-success">Ativo</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Inativo</span>
                        <?php endif; ?>
                        
                        <?php if ($produto['destaque']): ?>
                            <span class="badge bg-warning">Destaque</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="120">ID:</th>
                                <td>#<?php echo $produto['id']; ?></td>
                            </tr>
                            <tr>
                                <th>Categoria:</th>
                                <td>
                                    <?php if (!empty($produto['categoria'])): ?>
                                        <span class="badge bg-light text-dark">
                                            <?php echo htmlspecialchars($produto['categoria']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Criado em:</th>
                                <td><?php echo date('d/m/Y H:i', strtotime($produto['created_at'])); ?></td>
                            </tr>
                            <?php if ($produto['updated_at']): ?>
                            <tr>
                                <th>Atualizado em:</th>
                                <td><?php echo date('d/m/Y H:i', strtotime($produto['updated_at'])); ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th width="120">Peso:</th>
                                <td><?php echo $produto['peso'] ? $produto['peso'] . ' kg' : '-'; ?></td>
                            </tr>
                            <tr>
                                <th>Dimensões:</th>
                                <td>
                                    <?php if ($produto['largura'] || $produto['altura'] || $produto['comprimento']): ?>
                                        <?php echo $produto['largura'] ?: '-'; ?> x 
                                        <?php echo $produto['altura'] ?: '-'; ?> x 
                                        <?php echo $produto['comprimento'] ?: '-'; ?> cm
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Variações:</th>
                                <td>
                                    <span class="badge bg-info">
                                        <?php echo count($variacoes); ?> variação(ões)
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Estoque Total:</th>
                                <td>
                                    <?php 
                                    $estoque_total = array_sum(array_column($variacoes, 'estoque_atual'));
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
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <?php if (!empty($produto['descricao'])): ?>
                <hr>
                <div>
                    <h6>Descrição:</h6>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($produto['descricao'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Variações -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-layer-group"></i> Variações do Produto
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Variação</th>
                                <th>Preço</th>
                                <th>Estoque Atual</th>
                                <th>Estoque Mínimo</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($variacoes as $variacao): ?>
                                <tr>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($variacao['nome']); ?></strong>
                                            <?php if (!empty($variacao['descricao'])): ?>
                                                <br><small class="text-muted">
                                                    <?php echo htmlspecialchars($variacao['descricao']); ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong>R$ <?php echo number_format($variacao['preco'], 2, ',', '.'); ?></strong>
                                    </td>
                                    <td>
                                        <?php 
                                        $estoque = $variacao['estoque_atual'];
                                        $estoque_class = 'success';
                                        
                                        if ($estoque == 0) {
                                            $estoque_class = 'danger';
                                        } elseif ($estoque <= $variacao['estoque_minimo']) {
                                            $estoque_class = 'warning';
                                        }
                                        ?>
                                        <span class="badge bg-<?php echo $estoque_class; ?>">
                                            <?php echo $estoque; ?> unidades
                                        </span>
                                        
                                        <?php if ($estoque <= $variacao['estoque_minimo'] && $estoque > 0): ?>
                                            <br><small class="text-warning">
                                                <i class="fas fa-exclamation-triangle"></i> Estoque baixo
                                            </small>
                                        <?php elseif ($estoque == 0): ?>
                                            <br><small class="text-danger">
                                                <i class="fas fa-times-circle"></i> Sem estoque
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $variacao['estoque_minimo']; ?></td>
                                    <td>
                                        <?php if ($variacao['ativo']): ?>
                                            <span class="badge bg-success">Ativa</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inativa</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-primary" 
                                                    onclick="showEstoqueModal(<?php echo $variacao['id']; ?>, '<?php echo addslashes($variacao['nome']); ?>', <?php echo $variacao['estoque_atual']; ?>)"
                                                    title="Ajustar Estoque">
                                                <i class="fas fa-boxes"></i>
                                            </button>
                                            <a href="<?php echo BASE_URL; ?>admin/produtos/edit?id=<?php echo $produto['id']; ?>#variacao-<?php echo $variacao['id']; ?>" 
                                               class="btn btn-outline-info" title="Editar Variação">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Histórico de Movimentações de Estoque -->
        <?php if (!empty($movimentacoes_estoque)): ?>
        <div class="card mt-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history"></i> Histórico de Estoque
                    </h5>
                    <a href="<?php echo BASE_URL; ?>admin/estoque/produto?id=<?php echo $produto['id']; ?>" 
                       class="btn btn-sm btn-outline-primary">
                        Ver Completo
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Variação</th>
                                <th>Tipo</th>
                                <th>Quantidade</th>
                                <th>Observação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($movimentacoes_estoque, 0, 10) as $mov): ?>
                                <tr>
                                    <td>
                                        <small><?php echo date('d/m/Y H:i', strtotime($mov['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <small><?php echo htmlspecialchars($mov['variacao_nome']); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($mov['tipo'] === 'entrada'): ?>
                                            <span class="badge bg-success">Entrada</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Saída</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($mov['tipo'] === 'entrada'): ?>
                                            <span class="text-success">+<?php echo $mov['quantidade']; ?></span>
                                        <?php else: ?>
                                            <span class="text-danger">-<?php echo $mov['quantidade']; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($mov['observacao'] ?: '-'); ?>
                                        </small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if (count($movimentacoes_estoque) > 10): ?>
                    <div class="card-footer text-center">
                        <small class="text-muted">
                            Mostrando últimas 10 movimentações de <?php echo count($movimentacoes_estoque); ?> total
                        </small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Imagem do produto -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-image"></i> Imagem do Produto
                </h5>
            </div>
            <div class="card-body text-center">
                <?php if (!empty($produto['imagem'])): ?>
                    <img src="<?php echo BASE_URL . 'uploads/' . $produto['imagem']; ?>" 
                         alt="<?php echo htmlspecialchars($produto['nome']); ?>" 
                         class="img-fluid rounded border" 
                         style="max-height: 300px;">
                <?php else: ?>
                    <div class="bg-light rounded border d-flex align-items-center justify-content-center" 
                         style="height: 200px;">
                        <div class="text-center text-muted">
                            <i class="fas fa-image fa-3x mb-2"></i><br>
                            Nenhuma imagem
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Estatísticas rápidas -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar"></i> Estatísticas
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <div class="h4 text-primary mb-0">
                            <?php 
                            $preco_min = min(array_column($variacoes, 'preco'));
                            $preco_max = max(array_column($variacoes, 'preco'));
                            
                            if ($preco_min === $preco_max) {
                                echo 'R$ ' . number_format($preco_min, 2, ',', '.');
                            } else {
                                echo 'R$ ' . number_format($preco_min, 2, ',', '.') . ' - ' . number_format($preco_max, 2, ',', '.');
                            }
                            ?>
                        </div>
                        <small class="text-muted">Preço</small>
                    </div>
                    <div class="col-6">
                        <div class="h4 text-info mb-0">
                            <?php echo array_sum(array_column($variacoes, 'estoque_atual')); ?>
                        </div>
                        <small class="text-muted">Estoque Total</small>
                    </div>
                </div>
                
                <hr>
                
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <div class="h5 text-success mb-0">
                            <?php echo count(array_filter($variacoes, function($v) { return $v['ativo']; })); ?>
                        </div>
                        <small class="text-muted">Variações Ativas</small>
                    </div>
                    <div class="col-6">
                        <div class="h5 text-warning mb-0">
                            <?php 
                            $baixo_estoque = 0;
                            foreach ($variacoes as $v) {
                                if ($v['estoque_atual'] <= $v['estoque_minimo']) {
                                    $baixo_estoque++;
                                }
                            }
                            echo $baixo_estoque;
                            ?>
                        </div>
                        <small class="text-muted">Estoque Baixo</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ações rápidas -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt"></i> Ações Rápidas
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?php echo BASE_URL; ?>admin/produtos/edit?id=<?php echo $produto['id']; ?>" 
                       class="btn btn-primary">
                        <i class="fas fa-edit"></i> Editar Produto
                    </a>
                    
                    <button type="button" class="btn btn-outline-success" 
                            onclick="showEstoqueModal(0, 'Todas as variações', 0)">
                        <i class="fas fa-boxes"></i> Ajustar Estoque
                    </button>
                    
                    <a href="<?php echo BASE_URL; ?>admin/produtos/duplicate?id=<?php echo $produto['id']; ?>" 
                       class="btn btn-outline-info">
                        <i class="fas fa-copy"></i> Duplicar Produto
                    </a>
                    
                    <hr>
                    
                    <button type="button" class="btn btn-outline-danger" 
                            onclick="confirmDelete(<?php echo $produto['id']; ?>, '<?php echo addslashes($produto['nome']); ?>')">
                        <i class="fas fa-trash"></i> Excluir Produto
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Ajuste de Estoque -->
<div class="modal fade" id="estoqueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-boxes"></i> Ajustar Estoque
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>admin/estoque/ajustar">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">
                    <input type="hidden" name="variacao_id" id="estoqueVariacaoId">
                    
                    <div class="mb-3">
                        <label class="form-label">Variação:</label>
                        <div id="estoqueVariacaoNome" class="form-control-plaintext"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Estoque Atual:</label>
                        <div id="estoqueAtual" class="form-control-plaintext text-primary"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipoMovimentacao" class="form-label">Tipo de Movimentação:</label>
                        <select class="form-select" id="tipoMovimentacao" name="tipo" required>
                            <option value="">Selecione...</option>
                            <option value="entrada">Entrada (+)</option>
                            <option value="saida">Saída (-)</option>
                            <option value="ajuste">Ajuste (definir quantidade exata)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quantidade" class="form-label">Quantidade:</label>
                        <input type="number" class="form-control" id="quantidade" name="quantidade" 
                               min="0" required>
                        <div class="form-text" id="quantidadeHelp"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="observacao" class="form-label">Observação:</label>
                        <textarea class="form-control" id="observacao" name="observacao" 
                                  rows="3" maxlength="500"></textarea>
                        <div class="form-text">Descreva o motivo da movimentação</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Confirmar Ajuste
                    </button>
                </div>
            </form>
        </div>
    </div>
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
                <a href="#" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash"></i> Excluir
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function showEstoqueModal(variacaoId, variacaoNome, estoqueAtual) {
    $('#estoqueVariacaoId').val(variacaoId);
    $('#estoqueVariacaoNome').text(variacaoNome);
    $('#estoqueAtual').text(estoqueAtual + ' unidades');
    
    // Limpar formulário
    $('#tipoMovimentacao').val('');
    $('#quantidade').val('');
    $('#observacao').val('');
    updateQuantidadeHelp();
    
    $('#estoqueModal').modal('show');
}

$('#tipoMovimentacao').on('change', function() {
    updateQuantidadeHelp();
});

function updateQuantidadeHelp() {
    const tipo = $('#tipoMovimentacao').val();
    const estoqueAtual = parseInt($('#estoqueAtual').text());
    
    let help = '';
    
    switch (tipo) {
        case 'entrada':
            help = 'Quantidade a ser adicionada ao estoque atual';
            break;
        case 'saida':
            help = 'Quantidade a ser removida do estoque atual (máx: ' + estoqueAtual + ')';
            $('#quantidade').attr('max', estoqueAtual);
            break;
        case 'ajuste':
            help = 'Quantidade final que o estoque deve ter';
            $('#quantidade').removeAttr('max');
            break;
        default:
            help = '';
            $('#quantidade').removeAttr('max');
    }
    
    $('#quantidadeHelp').text(help);
}

function confirmDelete(id, name) {
    $('#productName').text(name);
    $('#confirmDeleteBtn').attr('href', '<?php echo BASE_URL; ?>admin/produtos/delete?id=' + id);
    $('#deleteModal').modal('show');
}

$(document).ready(function() {
    // Adicionar tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
});
</script>
