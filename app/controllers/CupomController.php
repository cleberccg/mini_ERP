<?php
/**
 * Controlador de cupons
 */

class CupomController extends BaseController {
    
    private $cupomModel;

    public function __construct() {
        $this->cupomModel = new CupomModel();
    }

    /**
     * Listar cupons
     */
    public function index() {
        try {
            $filter = $this->getGet('filter', 'all');
            
            switch ($filter) {
                case 'active':
                    $cupons = $this->cupomModel->findAtivos();
                    break;
                case 'inactive':
                    $cupons = $this->cupomModel->findInativos();
                    break;
                default:
                    $cupons = $this->cupomModel->getUsageReport();
                    break;
            }
            
            $data = [
                'cupons' => $cupons,
                'filter' => $filter,
                'page_title' => 'Gerenciar Cupons - Mini ERP',
                'success_message' => $this->getSuccessMessage(),
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('admin/cupons/index', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar cupons: ' . $e->getMessage());
            $this->render('admin/cupons/index', [
                'cupons' => [],
                'filter' => 'all',
                'page_title' => 'Gerenciar Cupons - Mini ERP',
                'error_message' => $this->getErrorMessage()
            ]);
        }
    }

    /**
     * Formulário para criar novo cupom
     */
    public function create() {
        $data = [
            'page_title' => 'Novo Cupom - Mini ERP',
            'error_message' => $this->getErrorMessage()
        ];
        
        $this->render('admin/cupons/form', $data);
    }

    /**
     * Salvar novo cupom
     */
    public function store() {
        if (!$this->isPost()) {
            $this->redirect(BASE_URL . 'admin/cupons');
        }

        $dados = [
            'codigo' => strtoupper($this->getPost('codigo')),
            'tipo' => $this->getPost('tipo'),
            'valor' => (float) str_replace(',', '.', $this->getPost('valor')),
            'valor_minimo' => (float) str_replace(',', '.', $this->getPost('valor_minimo', '0')),
            'data_inicio' => $this->getPost('data_inicio'),
            'data_fim' => $this->getPost('data_fim'),
            'ativo' => $this->getPost('ativo') ? 1 : 0,
            'quantidade_max' => $this->getPost('quantidade_max') ? (int) $this->getPost('quantidade_max') : null,
            'quantidade_usada' => 0
        ];

        // Validar dados obrigatórios
        $errors = $this->validateRequired($dados, ['codigo', 'tipo', 'valor', 'data_inicio', 'data_fim']);
        
        if (!empty($errors)) {
            $this->setErrorMessage(implode('<br>', $errors));
            $this->redirect(BASE_URL . 'admin/cupons/create');
        }

        // Validações específicas
        if (!in_array($dados['tipo'], ['percentual', 'valor_fixo'])) {
            $this->setErrorMessage('Tipo de cupom inválido');
            $this->redirect(BASE_URL . 'admin/cupons/create');
        }

        if ($dados['valor'] <= 0) {
            $this->setErrorMessage('O valor deve ser maior que zero');
            $this->redirect(BASE_URL . 'admin/cupons/create');
        }

        if ($dados['tipo'] === 'percentual' && $dados['valor'] > 100) {
            $this->setErrorMessage('Desconto percentual não pode ser maior que 100%');
            $this->redirect(BASE_URL . 'admin/cupons/create');
        }

        if ($dados['data_inicio'] > $dados['data_fim']) {
            $this->setErrorMessage('Data de início não pode ser maior que data de fim');
            $this->redirect(BASE_URL . 'admin/cupons/create');
        }

        // Verificar se código já existe
        $existente = $this->cupomModel->findByCodigo($dados['codigo']);
        if ($existente) {
            $this->setErrorMessage('Código do cupom já existe');
            $this->redirect(BASE_URL . 'admin/cupons/create');
        }

        try {
            $cupomId = $this->cupomModel->create($dados);
            
            if ($cupomId) {
                $this->setSuccessMessage('Cupom criado com sucesso!');
                $this->redirect(BASE_URL . 'admin/cupons');
            } else {
                $this->setErrorMessage('Erro ao criar cupom');
                $this->redirect(BASE_URL . 'admin/cupons/create');
            }
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao criar cupom: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin/cupons/create');
        }
    }

    /**
     * Formulário para editar cupom
     */
    public function edit() {
        $id = $this->getGet('id');
        
        if (empty($id)) {
            $this->setErrorMessage('ID do cupom é obrigatório');
            $this->redirect(BASE_URL . 'admin/cupons');
        }

        try {
            $cupom = $this->cupomModel->findById($id);
            
            if (!$cupom) {
                $this->setErrorMessage('Cupom não encontrado');
                $this->redirect(BASE_URL . 'admin/cupons');
            }
            
            $data = [
                'cupom' => $cupom,
                'page_title' => 'Editar Cupom - Mini ERP',
                'error_message' => $this->getErrorMessage()
            ];
            
            $this->render('admin/cupons/form', $data);
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao carregar cupom: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin/cupons');
        }
    }

    /**
     * Atualizar cupom
     */
    public function update() {
        if (!$this->isPost()) {
            $this->redirect(BASE_URL . 'admin/cupons');
        }

        $id = $this->getPost('id');
        
        if (empty($id)) {
            $this->setErrorMessage('ID do cupom é obrigatório');
            $this->redirect(BASE_URL . 'admin/cupons');
        }

        $dados = [
            'codigo' => strtoupper($this->getPost('codigo')),
            'tipo' => $this->getPost('tipo'),
            'valor' => (float) str_replace(',', '.', $this->getPost('valor')),
            'valor_minimo' => (float) str_replace(',', '.', $this->getPost('valor_minimo', '0')),
            'data_inicio' => $this->getPost('data_inicio'),
            'data_fim' => $this->getPost('data_fim'),
            'ativo' => $this->getPost('ativo') ? 1 : 0,
            'quantidade_max' => $this->getPost('quantidade_max') ? (int) $this->getPost('quantidade_max') : null
        ];

        // Validar dados obrigatórios
        $errors = $this->validateRequired($dados, ['codigo', 'tipo', 'valor', 'data_inicio', 'data_fim']);
        
        if (!empty($errors)) {
            $this->setErrorMessage(implode('<br>', $errors));
            $this->redirect(BASE_URL . 'admin/cupons/edit?id=' . $id);
        }

        // Validações específicas
        if (!in_array($dados['tipo'], ['percentual', 'valor_fixo'])) {
            $this->setErrorMessage('Tipo de cupom inválido');
            $this->redirect(BASE_URL . 'admin/cupons/edit?id=' . $id);
        }

        if ($dados['valor'] <= 0) {
            $this->setErrorMessage('O valor deve ser maior que zero');
            $this->redirect(BASE_URL . 'admin/cupons/edit?id=' . $id);
        }

        if ($dados['tipo'] === 'percentual' && $dados['valor'] > 100) {
            $this->setErrorMessage('Desconto percentual não pode ser maior que 100%');
            $this->redirect(BASE_URL . 'admin/cupons/edit?id=' . $id);
        }

        if ($dados['data_inicio'] > $dados['data_fim']) {
            $this->setErrorMessage('Data de início não pode ser maior que data de fim');
            $this->redirect(BASE_URL . 'admin/cupons/edit?id=' . $id);
        }

        // Verificar se código já existe em outro cupom
        $existente = $this->cupomModel->findByCodigo($dados['codigo']);
        if ($existente && $existente['id'] != $id) {
            $this->setErrorMessage('Código do cupom já existe');
            $this->redirect(BASE_URL . 'admin/cupons/edit?id=' . $id);
        }

        try {
            $success = $this->cupomModel->update($id, $dados);
            
            if ($success) {
                $this->setSuccessMessage('Cupom atualizado com sucesso!');
            } else {
                $this->setErrorMessage('Erro ao atualizar cupom');
            }
            
            $this->redirect(BASE_URL . 'admin/cupons');
            
        } catch (Exception $e) {
            $this->setErrorMessage('Erro ao atualizar cupom: ' . $e->getMessage());
            $this->redirect(BASE_URL . 'admin/cupons/edit?id=' . $id);
        }
    }

    /**
     * Ativar/desativar cupom
     */
    public function toggleStatus() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $id = $this->getPost('id');
        
        if (empty($id)) {
            $this->json(['success' => false, 'message' => 'ID do cupom é obrigatório']);
        }

        try {
            $success = $this->cupomModel->toggleStatus($id);
            
            if ($success) {
                $this->json(['success' => true, 'message' => 'Status alterado com sucesso!']);
            } else {
                $this->json(['success' => false, 'message' => 'Erro ao alterar status']);
            }
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao alterar status: ' . $e->getMessage()]);
        }
    }

    /**
     * Excluir cupom
     */
    public function delete() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $id = $this->getPost('id');
        
        if (empty($id)) {
            $this->json(['success' => false, 'message' => 'ID do cupom é obrigatório']);
        }

        try {
            $success = $this->cupomModel->delete($id);
            
            if ($success) {
                $this->json(['success' => true, 'message' => 'Cupom excluído com sucesso!']);
            } else {
                $this->json(['success' => false, 'message' => 'Erro ao excluir cupom']);
            }
            
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Erro ao excluir cupom: ' . $e->getMessage()]);
        }
    }

    /**
     * Validar cupom via AJAX
     */
    public function validate() {
        if (!$this->isPost()) {
            $this->json(['success' => false, 'message' => 'Método não permitido'], 405);
        }

        $codigo = $this->getPost('codigo');
        $subtotal = (float) $this->getPost('subtotal', 0);

        if (empty($codigo)) {
            $this->json(['success' => false, 'message' => 'Código do cupom é obrigatório']);
        }

        try {
            $validation = $this->cupomModel->validateCupom($codigo, $subtotal);
            
            if ($validation['valid']) {
                $desconto = $this->cupomModel->calculateDiscount($validation['cupom'], $subtotal);
                $this->json([
                    'valid' => true,
                    'desconto' => $desconto,
                    'cupom' => $validation['cupom'],
                    'message' => 'Cupom válido!'
                ]);
            } else {
                $this->json($validation);
            }
            
        } catch (Exception $e) {
            $this->json(['valid' => false, 'message' => 'Erro ao validar cupom: ' . $e->getMessage()]);
        }
    }
}
