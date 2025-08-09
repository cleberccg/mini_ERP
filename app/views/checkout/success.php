<div class="row">
    <div class="col-12">
        <div class="text-center mb-4">
            <div class="success-icon mb-3">
                <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
            </div>
            <h1 class="text-success">Pedido Realizado com Sucesso!</h1>
            <p class="lead">Obrigado por comprar conosco!</p>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Informações do pedido -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-receipt"></i> 
                    Pedido #<?php echo $pedido['id']; ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-user"></i> Dados do Cliente</h6>
                        <p class="mb-1"><strong>Nome:</strong> <?php echo htmlspecialchars($pedido['cliente_nome']); ?></p>
                        <p class="mb-1"><strong>E-mail:</strong> <?php echo htmlspecialchars($pedido['cliente_email']); ?></p>
                        <?php if ($pedido['cliente_telefone']): ?>
                            <p class="mb-1"><strong>Telefone:</strong> <?php echo htmlspecialchars($pedido['cliente_telefone']); ?></p>
                        <?php endif; ?>
                        <p class="mb-3"><strong>Data:</strong> <?php echo date('d/m/Y H:i', strtotime($pedido['created_at'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-map-marker-alt"></i> Endereço de Entrega</h6>
                        <address>
                            <?php echo htmlspecialchars($pedido['endereco']); ?>, <?php echo htmlspecialchars($pedido['numero']); ?><br>
                            <?php if ($pedido['complemento']): ?>
                                <?php echo htmlspecialchars($pedido['complemento']); ?><br>
                            <?php endif; ?>
                            <?php echo htmlspecialchars($pedido['bairro']); ?><br>
                            <?php echo htmlspecialchars($pedido['cidade']); ?> - <?php echo htmlspecialchars($pedido['estado']); ?><br>
                            CEP: <?php echo htmlspecialchars($pedido['cep']); ?>
                        </address>
                    </div>
                </div>
                
                <hr>
                
                <!-- Itens do pedido -->
                <h6><i class="fas fa-list"></i> Itens do Pedido</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Preço Unit.</th>
                                <th>Qtd</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pedido['itens'] as $item): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($item['produto_nome']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($item['variacao_nome']); ?></small>
                                    </td>
                                    <td>R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></td>
                                    <td><?php echo $item['quantidade']; ?></td>
                                    <td>R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <hr>
                
                <!-- Resumo financeiro -->
                <div class="row">
                    <div class="col-md-6 offset-md-6">
                        <div class="summary-section">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>R$ <?php echo number_format($pedido['subtotal'], 2, ',', '.'); ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Frete:</span>
                                <span>
                                    <?php if ($pedido['valor_frete'] == 0): ?>
                                        <span class="text-success">GRÁTIS</span>
                                    <?php else: ?>
                                        R$ <?php echo number_format($pedido['valor_frete'], 2, ',', '.'); ?>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <?php if ($pedido['desconto_cupom'] > 0): ?>
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>Desconto (<?php echo htmlspecialchars($pedido['cupom_codigo']); ?>):</span>
                                    <span>-R$ <?php echo number_format($pedido['desconto_cupom'], 2, ',', '.'); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between">
                                <strong>Total:</strong>
                                <strong class="text-success">R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Informações importantes -->
        <div class="card mt-4">
            <div class="card-body">
                <h6><i class="fas fa-info-circle text-info"></i> Próximos Passos</h6>
                <ul class="mb-0">
                    <li>Você receberá um e-mail de confirmação em breve</li>
                    <li>Seu pedido será processado em até 1 dia útil</li>
                    <li>O prazo de entrega é de 5 a 10 dias úteis após o envio</li>
                    <li>Você receberá o código de rastreamento por e-mail</li>
                </ul>
            </div>
        </div>
        
        <!-- Botões de ação -->
        <div class="text-center mt-4 mb-5">
            <a href="<?php echo BASE_URL; ?>" class="btn btn-primary me-2">
                <i class="fas fa-store"></i> Continuar Comprando
            </a>
            <button class="btn btn-outline-secondary" onclick="window.print()">
                <i class="fas fa-print"></i> Imprimir Pedido
            </button>
        </div>
    </div>
</div>

<!-- Estilos para impressão -->
<style>
@media print {
    .navbar, .btn, .card-header, footer {
        display: none !important;
    }
    
    .container {
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .success-icon {
        display: none !important;
    }
    
    h1 {
        font-size: 1.5rem !important;
        margin-bottom: 1rem !important;
    }
    
    .alert, .mt-4, .mb-5 {
        margin: 0.5rem 0 !important;
    }
}

.success-icon {
    animation: bounceIn 1s ease-in-out;
}

@keyframes bounceIn {
    0% {
        opacity: 0;
        transform: scale(0.3);
    }
    50% {
        opacity: 1;
        transform: scale(1.05);
    }
    70% {
        transform: scale(0.9);
    }
    100% {
        opacity: 1;
        transform: scale(1);
    }
}
</style>

<script>
$(document).ready(function() {
    // Confetti effect (opcional - pode ser removido)
    if (typeof confetti !== 'undefined') {
        confetti({
            particleCount: 100,
            spread: 70,
            origin: { y: 0.6 }
        });
    }
    
    // Scroll suave para o topo
    $('html, body').animate({ scrollTop: 0 }, 'slow');
});
</script>
