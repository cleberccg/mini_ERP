<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-shopping-cart"></i> Carrinho de Compras</h1>
            <a href="<?php echo BASE_URL; ?>" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Continuar Comprando
            </a>
        </div>
    </div>
</div>

<?php if (empty($cartSummary['itens'])): ?>
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                <h4>Seu carrinho está vazio</h4>
                <p>Que tal adicionar alguns produtos?</p>
                <a href="<?php echo BASE_URL; ?>" class="btn btn-primary">
                    <i class="fas fa-store"></i> Ver Produtos
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <!-- Itens do carrinho -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list"></i> Itens do Pedido
                        <span class="badge bg-primary ms-2"><?php echo $cartSummary['total_itens']; ?> itens</span>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço</th>
                                    <th width="150">Quantidade</th>
                                    <th>Subtotal</th>
                                    <th width="50">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="cart-items">
                                <?php foreach ($cartSummary['itens'] as $key => $item): ?>
                                    <tr data-key="<?php echo $key; ?>">
                                        <td>
                                            <div>
                                                <strong><?php echo htmlspecialchars($item['produto_nome']); ?></strong><br>
                                                <small class="text-muted"><?php echo htmlspecialchars($item['variacao_nome']); ?></small>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-bold">R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></span>
                                        </td>
                                        <td class="align-middle">
                                            <div class="input-group input-group-sm">
                                                <button class="btn btn-outline-secondary quantity-btn" type="button" data-action="decrease">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" 
                                                       class="form-control text-center quantity-input" 
                                                       value="<?php echo $item['quantidade']; ?>"
                                                       min="1"
                                                       data-produto-id="<?php echo $item['produto_id']; ?>"
                                                       data-variacao-id="<?php echo $item['variacao_id']; ?>">
                                                <button class="btn btn-outline-secondary quantity-btn" type="button" data-action="increase">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <span class="fw-bold item-subtotal">
                                                R$ <?php echo number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.'); ?>
                                            </span>
                                        </td>
                                        <td class="align-middle">
                                            <button class="btn btn-danger btn-sm remove-item-btn" 
                                                    data-produto-id="<?php echo $item['produto_id']; ?>"
                                                    data-variacao-id="<?php echo $item['variacao_id']; ?>"
                                                    title="Remover item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Resumo do pedido -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calculator"></i> Resumo do Pedido</h5>
                </div>
                <div class="card-body">
                    <!-- Aplicar cupom -->
                    <div class="mb-3">
                        <label for="cupom-codigo" class="form-label">Cupom de Desconto:</label>
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control" 
                                   id="cupom-codigo" 
                                   placeholder="Digite o código"
                                   value="<?php echo $cartSummary['cupom'] ? $cartSummary['cupom']['codigo'] : ''; ?>">
                            <button class="btn btn-outline-secondary" type="button" id="apply-cupom-btn">
                                <i class="fas fa-tag"></i> Aplicar
                            </button>
                        </div>
                        
                        <?php if ($cartSummary['cupom']): ?>
                            <div class="mt-2">
                                <div class="alert alert-success py-2 mb-0">
                                    <small>
                                        <i class="fas fa-check"></i> 
                                        Cupom <strong><?php echo $cartSummary['cupom']['codigo']; ?></strong> aplicado!
                                        <button type="button" class="btn btn-link btn-sm p-0 ms-2" id="remove-cupom-btn">
                                            <i class="fas fa-times"></i> Remover
                                        </button>
                                    </small>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <hr>
                    
                    <!-- Valores -->
                    <div class="summary-values">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="cart-subtotal">R$ <?php echo number_format($cartSummary['subtotal'], 2, ',', '.'); ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Frete:</span>
                            <span id="cart-frete">
                                <?php if ($cartSummary['frete'] == 0): ?>
                                    <span class="text-success">GRÁTIS</span>
                                <?php else: ?>
                                    R$ <?php echo number_format($cartSummary['frete'], 2, ',', '.'); ?>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <?php if ($cartSummary['desconto'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Desconto:</span>
                                <span id="cart-desconto">-R$ <?php echo number_format($cartSummary['desconto'], 2, ',', '.'); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong class="text-success" id="cart-total">R$ <?php echo number_format($cartSummary['total'], 2, ',', '.'); ?></strong>
                        </div>
                    </div>
                    
                    <!-- Informações sobre frete -->
                    <div class="frete-info mb-3">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i>
                            <?php if ($cartSummary['subtotal'] >= FRETE_GRATUITO_VALOR): ?>
                                Parabéns! Você ganhou frete grátis!
                            <?php elseif ($cartSummary['subtotal'] >= FRETE_PROMOCIONAL_MIN && $cartSummary['subtotal'] <= FRETE_PROMOCIONAL_MAX): ?>
                                Frete promocional aplicado!
                            <?php else: ?>
                                <?php 
                                $faltaParaFreteGratis = FRETE_GRATUITO_VALOR - $cartSummary['subtotal'];
                                if ($faltaParaFreteGratis > 0):
                                ?>
                                    Faltam R$ <?php echo number_format($faltaParaFreteGratis, 2, ',', '.'); ?> para frete grátis!
                                <?php endif; ?>
                            <?php endif; ?>
                        </small>
                    </div>
                    
                    <!-- Botão finalizar -->
                    <div class="d-grid">
                        <a href="<?php echo BASE_URL; ?>checkout" class="btn btn-success btn-lg">
                            <i class="fas fa-credit-card"></i> Finalizar Pedido
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Informações adicionais -->
            <div class="card mt-3">
                <div class="card-body">
                    <h6><i class="fas fa-truck"></i> Informações de Entrega</h6>
                    <small class="text-muted">
                        • Frete grátis para pedidos acima de R$ <?php echo number_format(FRETE_GRATUITO_VALOR, 2, ',', '.'); ?><br>
                        • Frete promocional (R$ <?php echo number_format(FRETE_PROMOCIONAL_VALOR, 2, ',', '.'); ?>) para pedidos entre R$ <?php echo number_format(FRETE_PROMOCIONAL_MIN, 2, ',', '.'); ?> e R$ <?php echo number_format(FRETE_PROMOCIONAL_MAX, 2, ',', '.'); ?><br>
                        • Prazo de entrega: 5 a 10 dias úteis
                    </small>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
$(document).ready(function() {
    // Atualizar quantidade
    $('.quantity-btn').on('click', function() {
        const action = $(this).data('action');
        const input = $(this).closest('.input-group').find('.quantity-input');
        let currentValue = parseInt(input.val());
        
        if (action === 'increase') {
            currentValue++;
        } else if (action === 'decrease' && currentValue > 1) {
            currentValue--;
        }
        
        input.val(currentValue).trigger('change');
    });
    
    // Alterar quantidade diretamente no input
    $('.quantity-input').on('change', function() {
        const produtoId = $(this).data('produto-id');
        const variacaoId = $(this).data('variacao-id');
        const quantidade = parseInt($(this).val()) || 1;
        
        if (quantidade < 1) {
            $(this).val(1);
            return;
        }
        
        updateCartQuantity(produtoId, variacaoId, quantidade);
    });
    
    // Remover item
    $('.remove-item-btn').on('click', function() {
        const produtoId = $(this).data('produto-id');
        const variacaoId = $(this).data('variacao-id');
        
        if (confirm('Tem certeza que deseja remover este item do carrinho?')) {
            removeFromCart(produtoId, variacaoId);
        }
    });
    
    // Aplicar cupom
    $('#apply-cupom-btn').on('click', function() {
        const codigo = $('#cupom-codigo').val().trim();
        if (!codigo) {
            showToast('Digite o código do cupom', 'error');
            return;
        }
        
        applyCupom(codigo);
    });
    
    // Remover cupom
    $('#remove-cupom-btn').on('click', function() {
        removeCupom();
    });
    
    // Enter no campo de cupom
    $('#cupom-codigo').on('keypress', function(e) {
        if (e.which === 13) {
            $('#apply-cupom-btn').click();
        }
    });
});

function updateCartQuantity(produtoId, variacaoId, quantidade) {
    $.ajax({
        url: BASE_URL + 'cart/update',
        method: 'POST',
        data: {
            produto_id: produtoId,
            variacao_id: variacaoId,
            quantidade: quantidade
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                updateCartDisplay(response.cartSummary);
            } else {
                showToast(response.message, 'error');
                location.reload(); // Recarregar para corrigir valores
            }
        },
        error: function() {
            showToast('Erro ao atualizar carrinho', 'error');
            location.reload();
        }
    });
}

function removeFromCart(produtoId, variacaoId) {
    $.ajax({
        url: BASE_URL + 'cart/remove',
        method: 'POST',
        data: {
            produto_id: produtoId,
            variacao_id: variacaoId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast('Item removido do carrinho', 'success');
                
                if (Object.keys(response.cartSummary.itens).length === 0) {
                    location.reload(); // Recarregar para mostrar carrinho vazio
                } else {
                    updateCartDisplay(response.cartSummary);
                    $(`tr[data-key="${produtoId}_${variacaoId}"]`).fadeOut(function() {
                        $(this).remove();
                    });
                }
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function() {
            showToast('Erro ao remover item', 'error');
        }
    });
}

function applyCupom(codigo) {
    const btn = $('#apply-cupom-btn');
    const originalText = btn.html();
    btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
    
    $.ajax({
        url: BASE_URL + 'cart/cupom/apply',
        method: 'POST',
        data: {
            cupom_codigo: codigo
        },
        dataType: 'json',
        success: function(response) {
            if (response.valid) {
                showToast(response.message, 'success');
                location.reload(); // Recarregar para mostrar cupom aplicado
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function() {
            showToast('Erro ao aplicar cupom', 'error');
        },
        complete: function() {
            btn.html(originalText).prop('disabled', false);
        }
    });
}

function removeCupom() {
    $.ajax({
        url: BASE_URL + 'cart/cupom/remove',
        method: 'POST',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showToast(response.message, 'success');
                location.reload(); // Recarregar para remover cupom
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function() {
            showToast('Erro ao remover cupom', 'error');
        }
    });
}
</script>
