<?php
/**
 * Controlador da página inicial
 */

class HomeController extends BaseController {
    
    private $produtoModel;
    private $cartManager;

    public function __construct() {
        $this->produtoModel = new ProdutoModel();
        $this->cartManager = new CartManager();
    }

    /**
     * Página inicial - listagem de produtos
     */
    public function index() {
        try {
            $produtos = $this->produtoModel->findAllWithVariacoes();
            $cartSummary = $this->cartManager->getSummary();
            
            $data = [
                'produtos' => $produtos,
                'cartSummary' => $cartSummary,
                'page_title' => 'Produtos - Mini ERP',
                'success_message' => $this->getSuccessMessage(),
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('produtos/index', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar produtos: ' . $e->getMessage());
            $this->render('produtos/index', [
                'produtos' => [],
                'cartSummary' => $this->cartManager->getSummary(),
                'page_title' => 'Produtos - Mini ERP',
                'error_message' => $this->getErrorMessage()
            ]);
        }
    }

    /**
     * Adicionar produto ao carrinho
     */
    public function addToCart() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $produtoId = $this->getPost('produto_id');
        $variacaoId = $this->getPost('variacao_id');
        $quantidade = (int) $this->getPost('quantidade', 1);

        if (empty($produtoId) || empty($variacaoId)) {
            $this->json(['success' => false, 'message' => 'Dados incompletos']);
        }

        try {
            $result = $this->cartManager->addItem($produtoId, $variacaoId, $quantidade);
            
            if ($result['success']) {
                $cartSummary = $this->cartManager->getSummary();
                $result['cartSummary'] = $cartSummary;
            }
            
            $this->json($result);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao adicionar item: ' . $e->getMessage()]);
        }
    }

    /**
     * Remover item do carrinho
     */
    public function removeFromCart() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $produtoId = $this->getPost('produto_id');
        $variacaoId = $this->getPost('variacao_id');

        if (empty($produtoId) || empty($variacaoId)) {
            $this->json(['success' => false, 'message' => 'Dados incompletos']);
        }

        try {
            $result = $this->cartManager->removeItem($produtoId, $variacaoId);
            
            if ($result['success']) {
                $cartSummary = $this->cartManager->getSummary();
                $result['cartSummary'] = $cartSummary;
            }
            
            $this->json($result);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao remover item: ' . $e->getMessage()]);
        }
    }

    /**
     * Atualizar quantidade no carrinho
     */
    public function updateCartQuantity() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $produtoId = $this->getPost('produto_id');
        $variacaoId = $this->getPost('variacao_id');
        $quantidade = (int) $this->getPost('quantidade');

        if (empty($produtoId) || empty($variacaoId) || $quantidade < 0) {
            $this->json(['success' => false, 'message' => 'Dados inválidos']);
        }

        try {
            $result = $this->cartManager->updateQuantity($produtoId, $variacaoId, $quantidade);
            
            if ($result['success']) {
                $cartSummary = $this->cartManager->getSummary();
                $result['cartSummary'] = $cartSummary;
            }
            
            $this->json($result);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao atualizar quantidade: ' . $e->getMessage()]);
        }
    }

    /**
     * Obter resumo do carrinho (AJAX)
     */
    public function getCartSummary() {
        try {
            $cartSummary = $this->cartManager->getSummary();
            $this->json(['success' => true, 'cartSummary' => $cartSummary]);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao obter carrinho: ' . $e->getMessage()]);
        }
    }

    /**
     * Página do carrinho
     */
    public function cart() {
        try {
            $cartSummary = $this->cartManager->getSummary();
            
            $data = [
                'cartSummary' => $cartSummary,
                'page_title' => 'Carrinho - Mini ERP',
                'success_message' => $this->getSuccessMessage(),
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('carrinho/index', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar carrinho: ' . $e->getMessage());
            $this->redirect(BASE_URL);
        }
    }

    /**
     * Aplicar cupom de desconto
     */
    public function applyCupom() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $codigoCupom = $this->getPost('cupom_codigo');

        if (empty($codigoCupom)) {
            $this->json(['success' => false, 'message' => 'Código do cupom é obrigatório']);
        }

        try {
            $result = $this->cartManager->applyCupom($codigoCupom);
            
            if ($result['valid']) {
                $cartSummary = $this->cartManager->getSummary();
                $result['cartSummary'] = $cartSummary;
            }
            
            $this->json($result);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao aplicar cupom: ' . $e->getMessage()]);
        }
    }

    /**
     * Remover cupom
     */
    public function removeCupom() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        try {
            $this->cartManager->removeCupom();
            $cartSummary = $this->cartManager->getSummary();
            
            $this->json([
                'success' => true, 
                'message' => 'Cupom removido',
                'cartSummary' => $cartSummary
            ]);
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao remover cupom: ' . $e->getMessage()]);
        }
    }

    /**
     * Consultar CEP via AJAX
     */
    public function consultarCep() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $cep = $this->getPost('cep');

        if (empty($cep)) {
            $this->json(['success' => false, 'message' => 'CEP é obrigatório']);
        }

        try {
            $result = ExternalServices::consultarCEP($cep);
            
            if ($result['error']) {
                $this->json(['success' => false, 'message' => $result['message']]);
            } else {
                $this->json(['success' => true, 'endereco' => $result]);
            }
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao consultar CEP: ' . $e->getMessage()]);
        }
    }
}
