<?php
/**
 * Classe para gerenciar o carrinho de compras em sessão
 */

class CartManager {
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * Adiciona item ao carrinho
     */
    public function addItem($produtoId, $variacaoId, $quantidade = 1) {
        $key = $produtoId . '_' . $variacaoId;
        
        // Verificar se há estoque
        $produtoModel = new ProdutoModel();
        $quantidadeAtual = isset($_SESSION['cart'][$key]) ? $_SESSION['cart'][$key]['quantidade'] : 0;
        $quantidadeTotal = $quantidadeAtual + $quantidade;
        
        if (!$produtoModel->hasStock($produtoId, $variacaoId, $quantidadeTotal)) {
            return ['success' => false, 'message' => 'Estoque insuficiente'];
        }

        // Buscar dados do produto/variação
        $produto = $produtoModel->findByIdWithVariacoes($produtoId);
        if (!$produto) {
            return ['success' => false, 'message' => 'Produto não encontrado'];
        }

        $variacao = null;
        foreach ($produto['variacoes'] as $v) {
            if ($v['id'] == $variacaoId) {
                $variacao = $v;
                break;
            }
        }

        if (!$variacao) {
            return ['success' => false, 'message' => 'Variação não encontrada'];
        }

        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantidade'] += $quantidade;
        } else {
            $_SESSION['cart'][$key] = [
                'produto_id' => $produtoId,
                'variacao_id' => $variacaoId,
                'produto_nome' => $produto['nome'],
                'variacao_nome' => $variacao['nome'],
                'preco_unitario' => $produto['preco'] + $variacao['preco_adicional'],
                'quantidade' => $quantidade
            ];
        }

        return ['success' => true, 'message' => 'Item adicionado ao carrinho'];
    }

    /**
     * Remove item do carrinho
     */
    public function removeItem($produtoId, $variacaoId) {
        $key = $produtoId . '_' . $variacaoId;
        unset($_SESSION['cart'][$key]);
        return ['success' => true, 'message' => 'Item removido do carrinho'];
    }

    /**
     * Atualiza quantidade de um item
     */
    public function updateQuantity($produtoId, $variacaoId, $quantidade) {
        $key = $produtoId . '_' . $variacaoId;
        
        if ($quantidade <= 0) {
            return $this->removeItem($produtoId, $variacaoId);
        }

        // Verificar estoque
        $produtoModel = new ProdutoModel();
        if (!$produtoModel->hasStock($produtoId, $variacaoId, $quantidade)) {
            return ['success' => false, 'message' => 'Estoque insuficiente'];
        }

        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantidade'] = $quantidade;
            return ['success' => true, 'message' => 'Quantidade atualizada'];
        }

        return ['success' => false, 'message' => 'Item não encontrado no carrinho'];
    }

    /**
     * Obtém todos os itens do carrinho
     */
    public function getItems() {
        return $_SESSION['cart'];
    }

    /**
     * Calcula o subtotal do carrinho
     */
    public function getSubtotal() {
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += $item['preco_unitario'] * $item['quantidade'];
        }
        return $subtotal;
    }

    /**
     * Conta total de itens no carrinho
     */
    public function getTotalItems() {
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['quantidade'];
        }
        return $total;
    }

    /**
     * Verifica se o carrinho está vazio
     */
    public function isEmpty() {
        return empty($_SESSION['cart']);
    }

    /**
     * Limpa o carrinho
     */
    public function clear() {
        $_SESSION['cart'] = [];
    }

    /**
     * Valida se todos os itens têm estoque disponível
     */
    public function validateStock() {
        $produtoModel = new ProdutoModel();
        $errors = [];

        foreach ($_SESSION['cart'] as $key => $item) {
            if (!$produtoModel->hasStock($item['produto_id'], $item['variacao_id'], $item['quantidade'])) {
                $errors[] = "Estoque insuficiente para: {$item['produto_nome']} - {$item['variacao_nome']}";
            }
        }

        return $errors;
    }

    /**
     * Reduz estoque dos itens do carrinho
     */
    public function reduceStock() {
        $produtoModel = new ProdutoModel();
        $errors = [];

        foreach ($_SESSION['cart'] as $item) {
            if (!$produtoModel->reduceStock($item['produto_id'], $item['variacao_id'], $item['quantidade'])) {
                $errors[] = "Erro ao reduzir estoque: {$item['produto_nome']} - {$item['variacao_nome']}";
            }
        }

        return $errors;
    }

    /**
     * Prepara dados para criação do pedido
     */
    public function getPedidoItens() {
        $itens = [];
        
        foreach ($_SESSION['cart'] as $item) {
            $itens[] = [
                'produto_id' => $item['produto_id'],
                'variacao_id' => $item['variacao_id'],
                'quantidade' => $item['quantidade'],
                'preco_unitario' => $item['preco_unitario'],
                'subtotal' => $item['preco_unitario'] * $item['quantidade']
            ];
        }

        return $itens;
    }

    /**
     * Aplica cupom de desconto
     */
    public function applyCupom($codigoCupom) {
        $cupomModel = new CupomModel();
        $subtotal = $this->getSubtotal();
        
        $validation = $cupomModel->validateCupom($codigoCupom, $subtotal);
        
        if (!$validation['valid']) {
            return $validation;
        }

        $desconto = $cupomModel->calculateDiscount($validation['cupom'], $subtotal);
        
        $_SESSION['cart_cupom'] = [
            'codigo' => $codigoCupom,
            'desconto' => $desconto,
            'cupom' => $validation['cupom']
        ];

        return [
            'valid' => true, 
            'desconto' => $desconto,
            'message' => 'Cupom aplicado com sucesso!'
        ];
    }

    /**
     * Remove cupom aplicado
     */
    public function removeCupom() {
        unset($_SESSION['cart_cupom']);
    }

    /**
     * Obtém desconto do cupom aplicado
     */
    public function getCupomDesconto() {
        return isset($_SESSION['cart_cupom']) ? $_SESSION['cart_cupom']['desconto'] : 0;
    }

    /**
     * Obtém dados do cupom aplicado
     */
    public function getCupomData() {
        return isset($_SESSION['cart_cupom']) ? $_SESSION['cart_cupom'] : null;
    }

    /**
     * Calcula total final com frete e desconto
     */
    public function getTotal() {
        $subtotal = $this->getSubtotal();
        $frete = PedidoModel::calculateFrete($subtotal);
        $desconto = $this->getCupomDesconto();
        
        return $subtotal + $frete - $desconto;
    }

    /**
     * Obtém resumo completo do carrinho
     */
    public function getSummary() {
        $subtotal = $this->getSubtotal();
        $frete = PedidoModel::calculateFrete($subtotal);
        $desconto = $this->getCupomDesconto();
        $total = $subtotal + $frete - $desconto;

        return [
            'itens' => $this->getItems(),
            'total_itens' => $this->getTotalItems(),
            'subtotal' => $subtotal,
            'frete' => $frete,
            'desconto' => $desconto,
            'total' => $total,
            'cupom' => $this->getCupomData()
        ];
    }
}
