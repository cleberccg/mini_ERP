<?php
/**
 * Controlador de pedidos
 */

class PedidoController extends BaseController {
    
    private $pedidoModel;
    private $cartManager;

    public function __construct() {
        $this->pedidoModel = new PedidoModel();
        $this->cartManager = new CartManager();
    }

    /**
     * Página de checkout
     */
    public function checkout() {
        try {
            // Verificar se carrinho não está vazio
            if ($this->cartManager->isEmpty()) {
                $this->setErrorMessage('Carrinho vazio. Adicione produtos antes de finalizar o pedido.');
                $this->redirect(BASE_URL);
            }

            // Validar estoque
            $stockErrors = $this->cartManager->validateStock();
            if (!empty($stockErrors)) {
                $this->setErrorMessage('Problemas de estoque:<br>' . implode('<br>', $stockErrors));
                $this->redirect(BASE_URL . 'cart');
            }

            $cartSummary = $this->cartManager->getSummary();
            
            $data = [
                'cartSummary' => $cartSummary,
                'page_title' => 'Finalizar Pedido - Mini ERP',
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('checkout/index', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar checkout: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'cart');
        }
    }

    /**
     * Processar pedido
     */
    public function process() {
        if (!$this->isPost()) {
            $this->redirect(BASE_URL);
        }

        try {
            // Verificar se carrinho não está vazio
            if ($this->cartManager->isEmpty()) {
                $this->setErrorMessage('Carrinho vazio');
                $this->redirect(BASE_URL);
            }

            // Validar estoque novamente
            $stockErrors = $this->cartManager->validateStock();
            if (!empty($stockErrors)) {
                $this->setErrorMessage('Problemas de estoque:<br>' . implode('<br>', $stockErrors));
                $this->redirect(BASE_URL . 'cart');
            }

            // Obter dados do formulário
            $dadosCliente = [
                'cliente_nome' => $this->getPost('cliente_nome'),
                'cliente_email' => $this->getPost('cliente_email'),
                'cliente_telefone' => $this->getPost('cliente_telefone'),
                'cep' => $this->getPost('cep'),
                'endereco' => $this->getPost('endereco'),
                'numero' => $this->getPost('numero'),
                'complemento' => $this->getPost('complemento'),
                'bairro' => $this->getPost('bairro'),
                'cidade' => $this->getPost('cidade'),
                'estado' => $this->getPost('estado')
            ];

            // Validar dados obrigatórios
            $requiredFields = ['cliente_nome', 'cliente_email', 'cep', 'endereco', 'numero', 'bairro', 'cidade', 'estado'];
            $errors = $this->validateRequired($dadosCliente, $requiredFields);
            
            if (!empty($errors)) {
                $this->setErrorMessage('Dados obrigatórios:<br>' . implode('<br>', $errors));
                $this->redirect(BASE_URL . 'checkout');
            }

            // Validar email
            if (!ExternalServices::validateEmail($dadosCliente['cliente_email'])) {
                $this->setErrorMessage('Email inválido');
                $this->redirect(BASE_URL . 'checkout');
            }

            // Calcular valores
            $cartSummary = $this->cartManager->getSummary();
            $subtotal = $cartSummary['subtotal'];
            $frete = $cartSummary['frete'];
            $desconto = $cartSummary['desconto'];
            $total = $cartSummary['total'];

            // Preparar dados do pedido
            $dadosPedido = array_merge($dadosCliente, [
                'subtotal' => $subtotal,
                'valor_frete' => $frete,
                'desconto_cupom' => $desconto,
                'total' => $total,
                'cupom_codigo' => $cartSummary['cupom'] ? $cartSummary['cupom']['codigo'] : null,
                'status' => 'pendente'
            ]);

            // Preparar itens do pedido
            $itensPedido = $this->cartManager->getPedidoItens();

            // Reduzir estoque
            $stockErrors = $this->cartManager->reduceStock();
            if (!empty($stockErrors)) {
                $this->setErrorMessage('Erro ao reduzir estoque:<br>' . implode('<br>', $stockErrors));
                $this->redirect(BASE_URL . 'checkout');
            }

            // Criar pedido
            $pedidoId = $this->pedidoModel->createWithItens($dadosPedido, $itensPedido);
            
            if ($pedidoId) {
                // Buscar pedido completo para email
                $pedidoCompleto = $this->pedidoModel->findByIdWithItens($pedidoId);
                
                // Enviar email de confirmação
                try {
                    ExternalServices::enviarEmailPedido($pedidoCompleto, $pedidoCompleto['itens']);
                } catch (Exception $e) {
                    // Log do erro, mas não falha o pedido
                    error_log('Erro ao enviar email: ' . $e->getMessage());
                }

                // Limpar carrinho
                $this->cartManager->clear();

                // Redirecionar para página de sucesso
                $this->setSuccessMessage('Pedido realizado com sucesso! Número do pedido: #' . $pedidoId);
                $this->redirect(BASE_URL . 'pedido/success?id=' . $pedidoId);
            } else {
                $this->setErrorMessage('Erro ao processar pedido');
                $this->redirect(BASE_URL . 'checkout');
            }
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao processar pedido: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'checkout');
        }
    }

    /**
     * Página de sucesso do pedido
     */
    public function success() {
        $pedidoId = $this->getGet('id');
        
        if (empty($pedidoId)) {
            $this->redirect(BASE_URL);
        }

        try {
            $pedido = $this->pedidoModel->findByIdWithItens($pedidoId);
            
            if (!$pedido) {
                $this->setErrorMessage('Pedido não encontrado');
                $this->redirect(BASE_URL);
            }
            
            $data = [
                'pedido' => $pedido,
                'page_title' => 'Pedido Finalizado - Mini ERP',
                'success_message' => $this->getSuccessMessage()
            ];
            
            $this->render('checkout/success', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar pedido: ' . $e->getMessage());
            $this->redirect(BASE_URL);
        }
    }

    /**
     * Listar pedidos (admin)
     */
    public function index() {
        try {
            $status = $this->getGet('status');
            $search = $this->getGet('search');
            $order = $this->getGet('order', 'created_at DESC');
            $page = (int) $this->getGet('page', 1);
            $limit = 20;
            $offset = ($page - 1) * $limit;
            
            // Buscar pedidos com filtros
            $pedidos = $this->pedidoModel->findWithFilters($status, $search, $order, $limit, $offset);
            
            // Contar total para paginação
            $total_pedidos = $this->pedidoModel->countWithFilters($status, $search);
            $total_paginas = ceil($total_pedidos / $limit);
            
            // Buscar estatísticas
            $stats = $this->pedidoModel->getStatistics();
            
            $data = [
                'pedidos' => $pedidos,
                'stats' => $stats,
                'total_pedidos' => $total_pedidos,
                'total_paginas' => $total_paginas,
                'pagina_atual' => $page,
                'status_filter' => $status,
                'search_filter' => $search,
                'order_filter' => $order,
                'page_title' => 'Gerenciar Pedidos - Mini ERP',
                'success_message' => $this->getSuccessMessage(),
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('admin/pedidos/index', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar pedidos: ' . $e->getMessage());
            
            // Valores padrão em caso de erro
            $data = [
                'pedidos' => [],
                'stats' => [
                    'total_pedidos' => 0,
                    'pedidos_pendentes' => 0,
                    'faturamento_mes' => 0.00,
                    'ticket_medio' => 0.00
                ],
                'total_pedidos' => 0,
                'total_paginas' => 0,
                'pagina_atual' => 1,
                'status_filter' => null,
                'search_filter' => null,
                'order_filter' => 'created_at DESC',
                'page_title' => 'Gerenciar Pedidos - Mini ERP',
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('admin/pedidos/index', $data);
        }
    }

    /**
     * Visualizar detalhes do pedido
     */
    public function view() {
        $id = $this->getGet('id');
        
        if (empty($id)) {
            $this->setErrorMessage('ID do pedido é obrigatório');
            $this->redirect(BASE_URL . 'admin/pedidos');
        }

        try {
            $pedido = $this->pedidoModel->findByIdWithItens($id);
            
            if (!$pedido) {
                $this->setErrorMessage('Pedido não encontrado');
                $this->redirect(BASE_URL . 'admin/pedidos');
            }
            
            $data = [
                'pedido' => $pedido,
                'page_title' => 'Pedido #' . $id . ' - Mini ERP'
            ];
            
            $this->render('admin/pedidos/view', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar pedido: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin/pedidos');
        }
    }

    /**
     * Atualizar status do pedido
     */
    public function updateStatus() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $id = $this->getPost('id');
        $status = $this->getPost('status');

        if (empty($id) || empty($status)) {
            $this->json(['success' => false, 'message' => 'Dados obrigatórios']);
        }

        $statusValidos = ['pendente', 'confirmado', 'enviado', 'entregue', 'cancelado'];
        if (!in_array($status, $statusValidos)) {
            $this->json(['success' => false, 'message' => 'Status inválido']);
        }

        try {
            // Se está cancelando, restaurar estoque
            if ($status === 'cancelado') {
                $this->pedidoModel->cancelPedido($id);
                $message = 'Pedido cancelado e estoque restaurado';
            } else {
                $this->pedidoModel->updateStatus($id, $status);
                $message = 'Status atualizado com sucesso';
            }
            
            $this->json(['success' => true, 'message' => $message]);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao atualizar status: ' . $e->getMessage()]);
        }
    }

    /**
     * Webhook para receber atualizações de status
     */
    public function webhook() {
        if (!$this->isPost()) {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            exit;
        }

        // Obter dados JSON do body
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!$data || !isset($data['id']) || !isset($data['status'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid data']);
            exit;
        }

        $pedidoId = $data['id'];
        $status = $data['status'];

        try {
            // Log do webhook (opcional)
            error_log("Webhook received: Pedido {$pedidoId} -> Status {$status}");

            if ($status === 'cancelado') {
                $this->pedidoModel->cancelPedido($pedidoId);
            } else {
                $statusValidos = ['pendente', 'confirmado', 'enviado', 'entregue'];
                if (in_array($status, $statusValidos)) {
                    $this->pedidoModel->updateStatus($pedidoId, $status);
                }
            }

            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Status updated']);
            
        } catch (Exception $e) {
            error_log("Webhook error: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Internal server error']);
        }
        exit;
    }
}
