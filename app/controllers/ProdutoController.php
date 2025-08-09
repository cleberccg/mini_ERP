<?php
/**
 * Controlador de produtos
 */

class ProdutoController extends BaseController {
    
    private $produtoModel;
    private $variacaoModel;
    private $estoqueModel;

    public function __construct() {
        $this->produtoModel = new ProdutoModel();
        $this->variacaoModel = new ProdutoVariacaoModel();
        $this->estoqueModel = new EstoqueModel();
    }

    /**
     * Listar todos os produtos
     */
    public function index() {
        try {
            $produtos = $this->produtoModel->findAllWithVariacoes();
            
            // Processar dados dos produtos para a view
            $produtosProcessados = [];
            $produtosBaixoEstoque = 0;
            
            foreach ($produtos as $produto) {
                // Calcular informações de preço
                $precoMin = $produto['preco'];
                $precoMax = $produto['preco'];
                $estoqueTotal = 0;
                $totalVariacoes = count($produto['variacoes']);
                
                foreach ($produto['variacoes'] as $variacao) {
                    $precoVariacao = $produto['preco'] + $variacao['preco_adicional'];
                    $precoMin = min($precoMin, $precoVariacao);
                    $precoMax = max($precoMax, $precoVariacao);
                    $estoqueTotal += $variacao['estoque_quantidade'] ?? 0;
                }
                
                // Se não tem variações, buscar estoque direto do produto
                if ($totalVariacoes == 0) {
                    $estoqueProduto = $this->estoqueModel->findByProdutoId($produto['id']);
                    $estoqueTotal = $estoqueProduto['quantidade'] ?? 0;
                }
                
                // Verificar se está com baixo estoque
                if ($estoqueTotal <= 5) {
                    $produtosBaixoEstoque++;
                }
                
                $produto['preco_min'] = $precoMin;
                $produto['preco_max'] = $precoMax;
                $produto['estoque_total'] = $estoqueTotal;
                $produto['total_variacoes'] = $totalVariacoes;
                $produto['imagem'] = $produto['imagem'] ?? null;
                $produto['categoria'] = $produto['categoria'] ?? null;
                $produto['ativo'] = $produto['ativo'] ?? 1;
                $produto['produtos_baixo_estoque'] = $produtosBaixoEstoque;
                
                $produtosProcessados[] = $produto;
            }
            
            // Paginação simples
            $totalProdutos = count($produtosProcessados);
            $itensPorPagina = 10;
            $paginaAtual = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $totalPaginas = ceil($totalProdutos / $itensPorPagina);
            
            $offset = ($paginaAtual - 1) * $itensPorPagina;
            $produtosPaginados = array_slice($produtosProcessados, $offset, $itensPorPagina);
            
            $data = [
                'produtos' => $produtosPaginados,
                'total_produtos' => $totalProdutos,
                'total_paginas' => $totalPaginas,
                'pagina_atual' => $paginaAtual,
                'produtos_baixo_estoque' => $produtosBaixoEstoque,
                'page_title' => 'Gerenciar Produtos - Mini ERP',
                'success_message' => $this->getSuccessMessage(),
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('admin/produtos/index', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar produtos: ' . $e->getMessage());
            $this->render('admin/produtos/index', [
                'produtos' => [],
                'total_produtos' => 0,
                'total_paginas' => 0,
                'pagina_atual' => 1,
                'produtos_baixo_estoque' => 0,
                'page_title' => 'Gerenciar Produtos - Mini ERP',
                'error_message' => $this->getErrorMessage()
            ]);
        }
    }

    /**
     * Formulário para criar novo produto
     */
    public function create() {
        $data = [
            'page_title' => 'Novo Produto - Mini ERP',
            'error_message' => $this->getErrorMessage()
        ];
        
        $this->render('admin/produtos/form', $data);
    }

    /**
     * Salvar novo produto
     */
    public function store() {
        if (!$this->isPost()) {
            $this->redirect(BASE_URL . 'admin/produtos');
        }

        $dadosProduto = [
            'nome' => $this->getPost('nome'),
            'preco' => (float) str_replace(',', '.', $this->getPost('preco')),
            'descricao' => $this->getPost('descricao')
        ];

        // Validar dados obrigatórios
        $errors = $this->validateRequired($dadosProduto, ['nome', 'preco']);
        
        if (!empty($errors)) {
            $this->setErrorMessage(implode('<br>', $errors));
            $this->redirect(BASE_URL . 'admin/produtos/create');
        }

        if ($dadosProduto['preco'] <= 0) {
            $this->setErrorMessage('O preço deve ser maior que zero');
            $this->redirect(BASE_URL . 'admin/produtos/create');
        }

        try {
            $produtoId = $this->produtoModel->create($dadosProduto);
            
            if ($produtoId) {
                // Criar variação padrão se especificada
                $variacaoNome = $this->getPost('variacao_nome');
                $variacaoCodigo = $this->getPost('variacao_codigo');
                $estoqueQuantidade = (int) $this->getPost('estoque_quantidade', 0);
                $estoqueMinimo = (int) $this->getPost('estoque_minimo', 5);
                
                if (!empty($variacaoNome)) {
                    $dadosVariacao = [
                        'produto_id' => $produtoId,
                        'nome' => $variacaoNome,
                        'codigo' => $variacaoCodigo,
                        'preco_adicional' => 0.00
                    ];
                    
                    $dadosEstoque = [
                        'quantidade' => $estoqueQuantidade,
                        'estoque_minimo' => $estoqueMinimo
                    ];
                    
                    $this->variacaoModel->createWithEstoque($dadosVariacao, $dadosEstoque);
                }
                
                $this->setSuccessMessage('Produto criado com sucesso!');
                $this->redirect(BASE_URL . 'admin/produtos');
            } else {
                $this->setErrorMessage('Erro ao criar produto');
                $this->redirect(BASE_URL . 'admin/produtos/create');
            }
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao criar produto: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin/produtos/create');
        }
    }

    /**
     * Formulário para editar produto
     */
    public function edit() {
        $id = $this->getGet('id');
        
        if (empty($id)) {
            $this->setErrorMessage('ID do produto é obrigatório');
            $this->redirect(BASE_URL . 'admin/produtos');
        }

        try {
            $produto = $this->produtoModel->findByIdWithVariacoes($id);
            
            if (!$produto) {
                $this->setErrorMessage('Produto não encontrado');
                $this->redirect(BASE_URL . 'admin/produtos');
            }
            
            $data = [
                'produto' => $produto,
                'page_title' => 'Editar Produto - Mini ERP',
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('admin/produtos/form', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar produto: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin/produtos');
        }
    }

    /**
     * Atualizar produto
     */
    public function update() {
        if (!$this->isPost()) {
            $this->redirect(BASE_URL . 'admin/produtos');
        }

        $id = $this->getPost('id');
        
        if (empty($id)) {
            $this->setErrorMessage('ID do produto é obrigatório');
            $this->redirect(BASE_URL . 'admin/produtos');
        }

        $dadosProduto = [
            'nome' => $this->getPost('nome'),
            'preco' => (float) str_replace(',', '.', $this->getPost('preco')),
            'descricao' => $this->getPost('descricao')
        ];

        // Validar dados obrigatórios
        $errors = $this->validateRequired($dadosProduto, ['nome', 'preco']);
        
        if (!empty($errors)) {
            $this->setErrorMessage(implode('<br>', $errors));
            $this->redirect(BASE_URL . 'admin/produtos/edit?id=' . $id);
        }

        if ($dadosProduto['preco'] <= 0) {
            $this->setErrorMessage('O preço deve ser maior que zero');
            $this->redirect(BASE_URL . 'admin/produtos/edit?id=' . $id);
        }

        try {
            $success = $this->produtoModel->update($id, $dadosProduto);
            
            if ($success) {
                $this->setSuccessMessage('Produto atualizado com sucesso!');
            } else {
                $this->setErrorMessage('Erro ao atualizar produto');
            }
            
            $this->redirect(BASE_URL . 'admin/produtos');
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao atualizar produto: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin/produtos/edit?id=' . $id);
        }
    }

    /**
     * Adicionar variação a um produto
     */
    public function addVariacao() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $produtoId = $this->getPost('produto_id');
        $dadosVariacao = [
            'produto_id' => $produtoId,
            'nome' => $this->getPost('nome'),
            'codigo' => $this->getPost('codigo'),
            'preco_adicional' => (float) str_replace(',', '.', $this->getPost('preco_adicional', '0'))
        ];
        
        $dadosEstoque = [
            'quantidade' => (int) $this->getPost('quantidade', 0),
            'estoque_minimo' => (int) $this->getPost('estoque_minimo', 5)
        ];

        // Validar dados obrigatórios
        $errors = $this->validateRequired($dadosVariacao, ['produto_id', 'nome']);
        
        if (!empty($errors)) {
            $this->json(['success' => false, 'message' => implode(', ', $errors)]);
        }

        try {
            $variacaoId = $this->variacaoModel->createWithEstoque($dadosVariacao, $dadosEstoque);
            
            if ($variacaoId) {
                $this->json(['success' => true, 'message' => 'Variação adicionada com sucesso!']);
            } else {
                $this->json(['success' => false, 'message' => 'Erro ao adicionar variação']);
            }
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao adicionar variação: ' . $e->getMessage()]);
        }
    }

    /**
     * Atualizar estoque de uma variação
     */
    public function updateEstoque() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $variacaoId = $this->getPost('variacao_id');
        $quantidade = (int) $this->getPost('quantidade');
        $estoqueMinimo = (int) $this->getPost('estoque_minimo', 5);

        if (empty($variacaoId) || $quantidade < 0) {
            $this->json(['success' => false, 'message' => 'Dados inválidos']);
        }

        try {
            $dadosEstoque = [
                'quantidade' => $quantidade,
                'estoque_minimo' => $estoqueMinimo
            ];
            
            $success = $this->estoqueModel->updateByVariacaoId($variacaoId, $dadosEstoque);
            
            if ($success) {
                $this->json(['success' => true, 'message' => 'Estoque atualizado com sucesso!']);
            } else {
                $this->json(['success' => false, 'message' => 'Erro ao atualizar estoque']);
            }
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao atualizar estoque: ' . $e->getMessage()]);
        }
    }

    /**
     * Excluir produto
     */
    public function delete() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $id = $this->getPost('id');
        
        if (empty($id)) {
            $this->json(['success' => false, 'message' => 'ID do produto é obrigatório']);
        }

        try {
            $success = $this->produtoModel->delete($id);
            
            if ($success) {
                $this->json(['success' => true, 'message' => 'Produto excluído com sucesso!']);
            } else {
                $this->json(['success' => false, 'message' => 'Erro ao excluir produto']);
            }
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao excluir produto: ' . $e->getMessage()]);
        }
    }

    /**
     * Relatório de produtos com estoque baixo
     */
    public function lowStock() {
        try {
            $produtosBaixoEstoque = $this->produtoModel->findLowStock();
            
            $data = [
                'produtos' => $produtosBaixoEstoque,
                'page_title' => 'Produtos com Estoque Baixo - Mini ERP'
            ];
            
            $this->render('admin/produtos/low_stock', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar relatório: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin/produtos');
        }
    }
}
