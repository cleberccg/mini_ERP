<?php
/**
 * Modelo para gerenciar pedidos
 */

class PedidoModel extends BaseModel {
    protected $table = 'pedidos';

    /**
     * Cria um pedido com seus itens
     */
    public function createWithItens($dadosPedido, $itens) {
        try {
            $this->db->beginTransaction();

            // Criar pedido
            $pedidoId = $this->create($dadosPedido);
            
            if ($pedidoId) {
                // Criar itens do pedido
                $pedidoItemModel = new PedidoItemModel();
                foreach ($itens as $item) {
                    $item['pedido_id'] = $pedidoId;
                    $pedidoItemModel->create($item);
                }

                // Incrementar uso do cupom se houver
                if (!empty($dadosPedido['cupom_codigo'])) {
                    $cupomModel = new CupomModel();
                    $cupomModel->incrementUsage($dadosPedido['cupom_codigo']);
                }
            }

            $this->db->commit();
            return $pedidoId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Busca pedido com seus itens
     */
    public function findByIdWithItens($id) {
        // Buscar pedido
        $pedido = $this->findById($id);
        if (!$pedido) {
            return null;
        }

        // Buscar itens
        $sql = "
            SELECT 
                pi.*,
                p.nome as produto_nome,
                pv.nome as variacao_nome,
                pv.codigo as variacao_codigo
            FROM pedido_itens pi
            JOIN produtos p ON pi.produto_id = p.id
            LEFT JOIN produto_variacoes pv ON pi.variacao_id = pv.id
            WHERE pi.pedido_id = :pedido_id
            ORDER BY pi.id
        ";
        
        $itens = $this->fetchAll($sql, [':pedido_id' => $id]);
        $pedido['itens'] = $itens;

        return $pedido;
    }

    /**
     * Busca todos os pedidos com resumo
     */
    public function findAllWithSummary() {
        $sql = "
            SELECT 
                p.*,
                COUNT(pi.id) as total_itens,
                SUM(pi.quantidade) as total_produtos
            FROM pedidos p
            LEFT JOIN pedido_itens pi ON p.id = pi.pedido_id
            GROUP BY p.id
            ORDER BY p.created_at DESC
        ";
        
        return $this->fetchAll($sql);
    }

    /**
     * Atualiza status do pedido
     */
    public function updateStatus($id, $status) {
        $sql = "UPDATE pedidos SET status = :status, updated_at = NOW() WHERE id = :id";
        return $this->query($sql, [
            ':status' => $status,
            ':id' => $id
        ]);
    }

    /**
     * Cancela um pedido e restaura o estoque
     */
    public function cancelPedido($id) {
        try {
            $this->db->beginTransaction();

            // Buscar itens do pedido
            $pedido = $this->findByIdWithItens($id);
            if (!$pedido) {
                throw new Exception('Pedido não encontrado');
            }

            // Restaurar estoque
            $produtoModel = new ProdutoModel();
            foreach ($pedido['itens'] as $item) {
                $produtoModel->increaseStock(
                    $item['produto_id'],
                    $item['variacao_id'],
                    $item['quantidade']
                );
            }

            // Atualizar status
            $this->updateStatus($id, 'cancelado');

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Calcula o valor do frete baseado no subtotal
     */
    public static function calculateFrete($subtotal) {
        if ($subtotal >= FRETE_GRATUITO_VALOR) {
            return 0.00;
        } elseif ($subtotal >= FRETE_PROMOCIONAL_MIN && $subtotal <= FRETE_PROMOCIONAL_MAX) {
            return FRETE_PROMOCIONAL_VALOR;
        } else {
            return FRETE_NORMAL_VALOR;
        }
    }

    /**
     * Busca pedidos por status
     */
    public function findByStatus($status) {
        $sql = "
            SELECT 
                p.*,
                COUNT(pi.id) as total_itens,
                SUM(pi.quantidade) as total_produtos
            FROM pedidos p
            LEFT JOIN pedido_itens pi ON p.id = pi.pedido_id
            WHERE p.status = :status
            GROUP BY p.id
            ORDER BY p.created_at DESC
        ";
        
        return $this->fetchAll($sql, [':status' => $status]);
    }

    /**
     * Relatório de vendas por período
     */
    public function getSalesReport($dataInicio = null, $dataFim = null) {
        $where = "WHERE p.status NOT IN ('cancelado')";
        $params = [];

        if ($dataInicio) {
            $where .= " AND DATE(p.created_at) >= :data_inicio";
            $params[':data_inicio'] = $dataInicio;
        }

        if ($dataFim) {
            $where .= " AND DATE(p.created_at) <= :data_fim";
            $params[':data_fim'] = $dataFim;
        }

        $sql = "
            SELECT 
                DATE(p.created_at) as data_pedido,
                COUNT(p.id) as total_pedidos,
                SUM(p.subtotal) as total_subtotal,
                SUM(p.valor_frete) as total_frete,
                SUM(p.desconto_cupom) as total_descontos,
                SUM(p.total) as total_vendas
            FROM pedidos p
            {$where}
            GROUP BY DATE(p.created_at)
            ORDER BY data_pedido DESC
        ";
        
        return $this->fetchAll($sql, $params);
    }

    /**
     * Busca pedidos recentes
     */
    public function findRecent($limit = 10) {
        $sql = "
            SELECT 
                p.*,
                COUNT(pi.id) as total_itens
            FROM pedidos p
            LEFT JOIN pedido_itens pi ON p.id = pi.pedido_id
            GROUP BY p.id
            ORDER BY p.created_at DESC
            LIMIT :limit
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Busca pedidos com filtros
     */
    public function findWithFilters($status = null, $search = null, $order = 'created_at DESC', $limit = 20, $offset = 0) {
        $where = "1=1";
        $params = [];

        if ($status) {
            $where .= " AND p.status = :status";
            $params[':status'] = $status;
        }

        if ($search) {
            $where .= " AND (p.id LIKE :search OR p.cliente_nome LIKE :search OR p.cliente_email LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $sql = "
            SELECT 
                p.*,
                COUNT(pi.id) as total_itens
            FROM pedidos p
            LEFT JOIN pedido_itens pi ON p.id = pi.pedido_id
            WHERE {$where}
            GROUP BY p.id
            ORDER BY {$order}
            LIMIT :limit OFFSET :offset
        ";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Conta pedidos com filtros
     */
    public function countWithFilters($status = null, $search = null) {
        $where = "1=1";
        $params = [];

        if ($status) {
            $where .= " AND status = :status";
            $params[':status'] = $status;
        }

        if ($search) {
            $where .= " AND (id LIKE :search OR cliente_nome LIKE :search OR cliente_email LIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $sql = "SELECT COUNT(*) FROM pedidos WHERE {$where}";
        return $this->fetchScalar($sql, $params);
    }

    /**
     * Busca estatísticas dos pedidos
     */
    public function getStatistics() {
        $sql = "
            SELECT 
                COUNT(*) as total_pedidos,
                SUM(CASE WHEN status = 'pendente' THEN 1 ELSE 0 END) as pedidos_pendentes,
                COALESCE(SUM(CASE WHEN DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN total ELSE 0 END), 0) as faturamento_mes,
                COALESCE(AVG(total), 0) as ticket_medio
            FROM pedidos
        ";
        
        return $this->fetchOne($sql);
    }
}
