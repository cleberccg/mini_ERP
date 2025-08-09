<?php
/**
 * Modelo para gerenciar itens dos pedidos
 */

class PedidoItemModel extends BaseModel {
    protected $table = 'pedido_itens';

    /**
     * Busca itens por pedido ID
     */
    public function findByPedidoId($pedidoId) {
        $sql = "
            SELECT 
                pi.*,
                p.nome as produto_nome,
                p.preco as produto_preco,
                pv.nome as variacao_nome,
                pv.codigo as variacao_codigo,
                pv.preco_adicional
            FROM pedido_itens pi
            JOIN produtos p ON pi.produto_id = p.id
            LEFT JOIN produto_variacoes pv ON pi.variacao_id = pv.id
            WHERE pi.pedido_id = :pedido_id
            ORDER BY pi.id
        ";
        
        return $this->fetchAll($sql, [':pedido_id' => $pedidoId]);
    }

    /**
     * Produtos mais vendidos
     */
    public function getMostSoldProducts($limit = 10) {
        $sql = "
            SELECT 
                p.id,
                p.nome as produto_nome,
                pv.nome as variacao_nome,
                SUM(pi.quantidade) as total_vendido,
                COUNT(DISTINCT pi.pedido_id) as total_pedidos,
                AVG(pi.preco_unitario) as preco_medio
            FROM pedido_itens pi
            JOIN produtos p ON pi.produto_id = p.id
            LEFT JOIN produto_variacoes pv ON pi.variacao_id = pv.id
            JOIN pedidos ped ON pi.pedido_id = ped.id
            WHERE ped.status NOT IN ('cancelado')
            GROUP BY pi.produto_id, pi.variacao_id
            ORDER BY total_vendido DESC
            LIMIT :limit
        ";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Relatório de vendas por produto
     */
    public function getProductSalesReport($dataInicio = null, $dataFim = null) {
        $where = "WHERE ped.status NOT IN ('cancelado')";
        $params = [];

        if ($dataInicio) {
            $where .= " AND DATE(ped.created_at) >= :data_inicio";
            $params[':data_inicio'] = $dataInicio;
        }

        if ($dataFim) {
            $where .= " AND DATE(ped.created_at) <= :data_fim";
            $params[':data_fim'] = $dataFim;
        }

        $sql = "
            SELECT 
                p.id as produto_id,
                p.nome as produto_nome,
                pv.nome as variacao_nome,
                pv.codigo as variacao_codigo,
                SUM(pi.quantidade) as quantidade_vendida,
                COUNT(DISTINCT pi.pedido_id) as pedidos_count,
                SUM(pi.subtotal) as receita_total,
                AVG(pi.preco_unitario) as preco_medio,
                MIN(ped.created_at) as primeira_venda,
                MAX(ped.created_at) as ultima_venda
            FROM pedido_itens pi
            JOIN produtos p ON pi.produto_id = p.id
            LEFT JOIN produto_variacoes pv ON pi.variacao_id = pv.id
            JOIN pedidos ped ON pi.pedido_id = ped.id
            {$where}
            GROUP BY pi.produto_id, pi.variacao_id
            ORDER BY receita_total DESC
        ";
        
        return $this->fetchAll($sql, $params);
    }

    /**
     * Remove todos os itens de um pedido
     */
    public function deleteByPedidoId($pedidoId) {
        $sql = "DELETE FROM pedido_itens WHERE pedido_id = :pedido_id";
        return $this->query($sql, [':pedido_id' => $pedidoId]);
    }
}
