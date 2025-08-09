<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-store"></i> Produtos Disponíveis</h1>
            <div>
                <span class="badge bg-info">
                    <i class="fas fa-shopping-cart"></i> 
                    <span id="cart-items-count"><?php echo isset($cartSummary['total_itens']) ? $cartSummary['total_itens'] : 0; ?></span> 
                    itens no carrinho
                </span>
                <?php if (!empty($cartSummary['itens'])): ?>
                    <a href="<?php echo BASE_URL; ?>cart" class="btn btn-primary btn-sm ms-2">
                        <i class="fas fa-eye"></i> Ver Carrinho
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (empty($produtos)): ?>
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <h4>Nenhum produto disponível</h4>
                <p>No momento não há produtos cadastrados no sistema.</p>
                <a href="<?php echo BASE_URL; ?>admin/produtos/create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Cadastrar Primeiro Produto
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($produtos as $produto): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 product-card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-box"></i> <?php echo htmlspecialchars($produto['nome']); ?>
                        </h5>
                    </div>
                    
                    <div class="card-body">
                        <?php if (!empty($produto['descricao'])): ?>
                            <p class="card-text text-muted small mb-3">
                                <?php echo htmlspecialchars($produto['descricao']); ?>
                            </p>
                        <?php endif; ?>
                        
                        <div class="price-info mb-3">
                            <span class="h4 text-success">
                                R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                            </span>
                            <small class="text-muted">preço base</small>
                        </div>
                        
                        <?php if (!empty($produto['variacoes'])): ?>
                            <div class="variations-info">
                                <h6 class="text-muted">
                                    <i class="fas fa-list"></i> Variações Disponíveis:
                                </h6>
                                
                                <?php foreach ($produto['variacoes'] as $variacao): ?>
                                    <div class="variation-item border rounded p-2 mb-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong><?php echo htmlspecialchars($variacao['nome']); ?></strong>
                                                <?php if (!empty($variacao['codigo'])): ?>
                                                    <br><small class="text-muted">Código: <?php echo htmlspecialchars($variacao['codigo']); ?></small>
                                                <?php endif; ?>
                                                
                                                <?php if ($variacao['preco_adicional'] > 0): ?>
                                                    <br><small class="text-info">
                                                        + R$ <?php echo number_format($variacao['preco_adicional'], 2, ',', '.'); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="text-end">
                                                <?php 
                                                $precoFinal = $produto['preco'] + $variacao['preco_adicional'];
                                                $estoque = $variacao['estoque_quantidade'];
                                                ?>
                                                <div class="price">
                                                    <strong class="text-success">
                                                        R$ <?php echo number_format($precoFinal, 2, ',', '.'); ?>
                                                    </strong>
                                                </div>
                                                
                                                <div class="stock-info">
                                                    <?php if ($estoque > 0): ?>
                                                        <small class="text-success">
                                                            <i class="fas fa-check"></i> <?php echo $estoque; ?> em estoque
                                                        </small>
                                                    <?php else: ?>
                                                        <small class="text-danger">
                                                            <i class="fas fa-times"></i> Sem estoque
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <?php if ($estoque > 0): ?>
                                            <div class="mt-2">
                                                <button type="button" 
                                                        class="btn btn-primary btn-sm w-100 add-to-cart-btn"
                                                        data-produto-id="<?php echo $produto['id']; ?>"
                                                        data-variacao-id="<?php echo $variacao['id']; ?>"
                                                        data-produto-nome="<?php echo htmlspecialchars($produto['nome']); ?>"
                                                        data-variacao-nome="<?php echo htmlspecialchars($variacao['nome']); ?>"
                                                        data-preco="<?php echo $precoFinal; ?>"
                                                        data-estoque="<?php echo $estoque; ?>">
                                                    <i class="fas fa-cart-plus"></i> Adicionar ao Carrinho
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-secondary btn-sm w-100" disabled>
                                                    <i class="fas fa-times"></i> Indisponível
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Produto sem variações cadastradas
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-footer bg-light">
                        <small class="text-muted">
                            <i class="fas fa-calendar"></i>
                            Cadastrado em <?php echo date('d/m/Y', strtotime($produto['created_at'])); ?>
                        </small>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Botão para ir ao carrinho (fixo na tela) -->
    <?php if (!empty($cartSummary['itens'])): ?>
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1000;">
            <a href="<?php echo BASE_URL; ?>cart" class="btn btn-success btn-lg rounded-pill shadow">
                <i class="fas fa-shopping-cart"></i>
                <span id="floating-cart-count"><?php echo $cartSummary['total_itens']; ?></span>
                <span class="d-none d-md-inline">itens</span>
                <br>
                <small>R$ <?php echo number_format($cartSummary['subtotal'], 2, ',', '.'); ?></small>
            </a>
        </div>
    <?php endif; ?>
<?php endif; ?>

<script>
$(document).ready(function() {
    // Adicionar ao carrinho com seleção rápida
    $('.add-to-cart-btn').on('click', function() {
        const produtoId = $(this).data('produto-id');
        const variacaoId = $(this).data('variacao-id');
        const produtoNome = $(this).data('produto-nome');
        const variacaoNome = $(this).data('variacao-nome');
        const preco = $(this).data('preco');
        const estoque = $(this).data('estoque');
        
        // Mostrar loading no botão
        const btn = $(this);
        const originalText = btn.html();
        btn.html('<i class="fas fa-spinner fa-spin"></i> Adicionando...').prop('disabled', true);
        
        // Fazer requisição AJAX
        $.ajax({
            url: BASE_URL + 'cart/add',
            method: 'POST',
            data: {
                produto_id: produtoId,
                variacao_id: variacaoId,
                quantidade: 1
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showToast('Produto adicionado ao carrinho!', 'success');
                    updateCartDisplay(response.cartSummary);
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function() {
                showToast('Erro ao adicionar produto ao carrinho', 'error');
            },
            complete: function() {
                btn.html(originalText).prop('disabled', false);
            }
        });
    });
});
</script>
