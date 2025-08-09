    </div> <!-- Fim do container principal -->

    <!-- Footer -->
    <footer class="bg-dark text-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-store"></i> Mini ERP</h5>
                    <p class="mb-0">Sistema de gestão completo para pequenos negócios.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        <small>© <?php echo date('Y'); ?> Mini ERP. Desenvolvido com PHP puro.</small>
                    </p>
                    <p class="mb-0">
                        <small>
                            <a href="<?php echo BASE_URL; ?>admin" class="text-light">
                                <i class="fas fa-cog"></i> Painel Administrativo
                            </a>
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modais -->
    
    <!-- Modal de confirmação -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="confirm-message">Tem certeza que deseja continuar?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="confirm-yes">Confirmar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de adicionar ao carrinho -->
    <div class="modal fade" id="addToCartModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Adicionar ao Carrinho</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addToCartForm">
                    <div class="modal-body">
                        <input type="hidden" id="modal-produto-id" name="produto_id">
                        
                        <div class="mb-3">
                            <label for="modal-variacao" class="form-label">Variação:</label>
                            <select class="form-select" id="modal-variacao" name="variacao_id" required>
                                <option value="">Selecione uma variação</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="modal-quantidade" class="form-label">Quantidade:</label>
                            <input type="number" class="form-control" id="modal-quantidade" name="quantidade" value="1" min="1" required>
                        </div>
                        
                        <div id="modal-estoque-info" class="text-muted small"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-cart-plus"></i> Adicionar ao Carrinho
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast para notificações -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="notificationToast" class="toast align-items-center border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body" id="toast-message">
                    Mensagem aqui
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript customizado -->
    <script src="<?php echo BASE_URL; ?>public/js/app.js"></script>
    
    <script>
        // Variáveis globais JavaScript
        const BASE_URL = '<?php echo BASE_URL; ?>';
        
        // Inicializar aplicação
        $(document).ready(function() {
            // Atualizar contador do carrinho ao carregar a página
            updateCartCounter();
            
            // Aplicar máscaras
            $('.mask-money').mask('#.##0,00', {reverse: true});
            $('.mask-cep').mask('00000-000');
            $('.mask-phone').mask('(00) 00000-0000');
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
        });
    </script>
</body>
</html>
