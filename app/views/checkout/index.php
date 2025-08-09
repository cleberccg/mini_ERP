<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Produtos</a></li>
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>cart">Carrinho</a></li>
                <li class="breadcrumb-item active">Finalizar Pedido</li>
            </ol>
        </nav>
        
        <h1 class="mb-4"><i class="fas fa-credit-card"></i> Finalizar Pedido</h1>
    </div>
</div>

<form id="checkout-form" method="POST" action="<?php echo BASE_URL; ?>checkout/process">
    <div class="row">
        <!-- Formulário de dados -->
        <div class="col-lg-8">
            <!-- Dados pessoais -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Dados Pessoais</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="cliente_nome" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control" id="cliente_nome" name="cliente_nome" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="cliente_telefone" class="form-label">Telefone</label>
                            <input type="text" class="form-control mask-phone" id="cliente_telefone" name="cliente_telefone">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="cliente_email" class="form-label">E-mail *</label>
                        <input type="email" class="form-control" id="cliente_email" name="cliente_email" required>
                    </div>
                </div>
            </div>
            
            <!-- Endereço de entrega -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> Endereço de Entrega</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="cep" class="form-label">CEP *</label>
                            <div class="input-group">
                                <input type="text" class="form-control mask-cep" id="cep" name="cep" required>
                                <button class="btn btn-outline-secondary" type="button" id="buscar-cep">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="endereco" class="form-label">Endereço *</label>
                            <input type="text" class="form-control" id="endereco" name="endereco" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="numero" class="form-label">Número *</label>
                            <input type="text" class="form-control" id="numero" name="numero" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="complemento" class="form-label">Complemento</label>
                            <input type="text" class="form-control" id="complemento" name="complemento">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="bairro" class="form-label">Bairro *</label>
                            <input type="text" class="form-control" id="bairro" name="bairro" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="cidade" class="form-label">Cidade *</label>
                            <input type="text" class="form-control" id="cidade" name="cidade" required>
                        </div>
                        <div class="col-md-1 mb-3">
                            <label for="estado" class="form-label">UF *</label>
                            <input type="text" class="form-control text-uppercase" id="estado" name="estado" maxlength="2" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Resumo do pedido -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-receipt"></i> Resumo do Pedido</h5>
                </div>
                <div class="card-body">
                    <!-- Itens -->
                    <div class="order-items mb-3">
                        <h6 class="text-muted mb-2">Itens (<?php echo $cartSummary['total_itens']; ?>):</h6>
                        <?php foreach ($cartSummary['itens'] as $item): ?>
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                <div class="flex-grow-1">
                                    <small>
                                        <strong><?php echo htmlspecialchars($item['produto_nome']); ?></strong><br>
                                        <span class="text-muted"><?php echo htmlspecialchars($item['variacao_nome']); ?></span><br>
                                        <span class="text-muted">Qtd: <?php echo $item['quantidade']; ?></span>
                                    </small>
                                </div>
                                <div class="text-end">
                                    <small class="fw-bold">
                                        R$ <?php echo number_format($item['preco_unitario'] * $item['quantidade'], 2, ',', '.'); ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <hr>
                    
                    <!-- Valores -->
                    <div class="order-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>R$ <?php echo number_format($cartSummary['subtotal'], 2, ',', '.'); ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Frete:</span>
                            <span>
                                <?php if ($cartSummary['frete'] == 0): ?>
                                    <span class="text-success">GRÁTIS</span>
                                <?php else: ?>
                                    R$ <?php echo number_format($cartSummary['frete'], 2, ',', '.'); ?>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <?php if ($cartSummary['desconto'] > 0): ?>
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Desconto (<?php echo $cartSummary['cupom']['codigo']; ?>):</span>
                                <span>-R$ <?php echo number_format($cartSummary['desconto'], 2, ',', '.'); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong class="text-success">R$ <?php echo number_format($cartSummary['total'], 2, ',', '.'); ?></strong>
                        </div>
                    </div>
                    
                    <!-- Informações importantes -->
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle"></i>
                            <strong>Informações importantes:</strong><br>
                            • Você receberá um e-mail de confirmação<br>
                            • Prazo de entrega: 5 a 10 dias úteis<br>
                            • Campos marcados com * são obrigatórios
                        </small>
                    </div>
                    
                    <!-- Botões -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg" id="finalizar-btn">
                            <i class="fas fa-check"></i> Finalizar Pedido
                        </button>
                        <a href="<?php echo BASE_URL; ?>cart" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Voltar ao Carrinho
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
$(document).ready(function() {
    // Buscar CEP
    $('#buscar-cep').on('click', function() {
        const cep = $('#cep').val().replace(/\D/g, '');
        
        if (cep.length !== 8) {
            showToast('CEP deve conter 8 dígitos', 'error');
            return;
        }
        
        buscarCEP(cep);
    });
    
    // Buscar CEP ao sair do campo
    $('#cep').on('blur', function() {
        const cep = $(this).val().replace(/\D/g, '');
        if (cep.length === 8) {
            buscarCEP(cep);
        }
    });
    
    // Submissão do formulário
    $('#checkout-form').on('submit', function(e) {
        e.preventDefault();
        
        // Validar campos obrigatórios
        const requiredFields = [
            'cliente_nome', 'cliente_email', 'cep', 'endereco', 
            'numero', 'bairro', 'cidade', 'estado'
        ];
        
        let hasErrors = false;
        requiredFields.forEach(field => {
            const input = $(`#${field}`);
            if (!input.val().trim()) {
                input.addClass('is-invalid');
                hasErrors = true;
            } else {
                input.removeClass('is-invalid');
            }
        });
        
        // Validar email
        const email = $('#cliente_email').val();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email && !emailRegex.test(email)) {
            $('#cliente_email').addClass('is-invalid');
            hasErrors = true;
            showToast('E-mail inválido', 'error');
        }
        
        if (hasErrors) {
            showToast('Preencha todos os campos obrigatórios', 'error');
            return;
        }
        
        // Confirmar pedido
        if (!confirm('Confirmar finalização do pedido?')) {
            return;
        }
        
        // Mostrar loading
        const btn = $('#finalizar-btn');
        const originalText = btn.html();
        btn.html('<i class="fas fa-spinner fa-spin"></i> Processando...').prop('disabled', true);
        
        // Submeter formulário
        this.submit();
    });
    
    // Máscara de estado em maiúsculo
    $('#estado').on('input', function() {
        $(this).val($(this).val().toUpperCase());
    });
});

function buscarCEP(cep) {
    const btn = $('#buscar-cep');
    const originalText = btn.html();
    btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
    
    $.ajax({
        url: BASE_URL + 'cep/consultar',
        method: 'POST',
        data: { cep: cep },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                const endereco = response.endereco;
                $('#endereco').val(endereco.logradouro);
                $('#bairro').val(endereco.bairro);
                $('#cidade').val(endereco.localidade);
                $('#estado').val(endereco.uf);
                
                // Focar no campo número
                $('#numero').focus();
                
                showToast('CEP encontrado!', 'success');
            } else {
                showToast(response.message, 'error');
            }
        },
        error: function() {
            showToast('Erro ao consultar CEP', 'error');
        },
        complete: function() {
            btn.html(originalText).prop('disabled', false);
        }
    });
}
</script>
