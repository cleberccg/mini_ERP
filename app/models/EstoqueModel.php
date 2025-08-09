<?php
/**
 * Modelo para gerenciar estoque
 */

class EstoqueModel extends BaseModel {
    protected $table = 'estoque';

    /**
     * Busca estoque por variação
     */
    public function findByVariacaoId($variacaoId) {
        $sql = "SELECT * FROM estoque WHERE variacao_id = :variacao_id";
        return $this->fetch($sql, [':variacao_id' => $variacaoId]);
    }

    /**
     * Busca estoque por produto e variação
     */
    public function findByProdutoAndVariacao($produtoId, $variacaoId) {
        $sql = "
            SELECT * FROM estoque 
            WHERE produto_id = :produto_id 
            AND variacao_id = :variacao_id
        ";
        
        return $this->fetch($sql, [
            ':produto_id' => $produtoId,
            ':variacao_id' => $variacaoId
        ]);
    }

    /**
     * Busca estoque por produto ID (para produtos sem variação)
     */
    public function findByProdutoId($produtoId) {
        $sql = "
            SELECT SUM(quantidade) as quantidade 
            FROM estoque 
            WHERE produto_id = :produto_id
        ";
        
        return $this->fetch($sql, [':produto_id' => $produtoId]);
    }

    /**
     * Atualiza estoque por variação ID
     */
    public function updateByVariacaoId($variacaoId, $data) {
        $fields = array_keys($data);
        $setClause = implode(' = :', $fields) . ' = :';
        $setClause = str_replace(' = :', ' = :', $setClause);

        $sql = "UPDATE estoque SET {$setClause} WHERE variacao_id = :variacao_id";
        $stmt = $this->db->prepare($sql);

        foreach ($data as $field => $value) {
            $stmt->bindValue(':' . $field, $value);
        }
        $stmt->bindValue(':variacao_id', $variacaoId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Remove estoque por variação ID
     */
    public function deleteByVariacaoId($variacaoId) {
        $sql = "DELETE FROM estoque WHERE variacao_id = :variacao_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':variacao_id', $variacaoId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Atualiza quantidade em estoque
     */
    public function updateQuantidade($produtoId, $variacaoId, $novaQuantidade) {
        $sql = "
            UPDATE estoque 
            SET quantidade = :quantidade, updated_at = NOW()
            WHERE produto_id = :produto_id 
            AND variacao_id = :variacao_id
        ";
        
        return $this->query($sql, [
            ':quantidade' => $novaQuantidade,
            ':produto_id' => $produtoId,
            ':variacao_id' => $variacaoId
        ]);
    }

    /**
     * Busca produtos com estoque baixo
     */
    public function findLowStock() {
        $sql = "
            SELECT 
                p.nome as produto_nome,
                pv.nome as variacao_nome,
                pv.codigo as variacao_codigo,
                e.quantidade,
                e.estoque_minimo
            FROM estoque e
            JOIN produtos p ON e.produto_id = p.id
            JOIN produto_variacoes pv ON e.variacao_id = pv.id
            WHERE e.quantidade <= e.estoque_minimo
            ORDER BY e.quantidade ASC
        ";
        
        return $this->fetchAll($sql);
    }

    /**
     * Relatório de estoque geral
     */
    public function getEstoqueReport() {
        $sql = "
            SELECT 
                p.id as produto_id,
                p.nome as produto_nome,
                p.preco as produto_preco,
                pv.id as variacao_id,
                pv.nome as variacao_nome,
                pv.codigo as variacao_codigo,
                pv.preco_adicional,
                e.quantidade,
                e.estoque_minimo,
                (p.preco + pv.preco_adicional) * e.quantidade as valor_total_estoque
            FROM estoque e
            JOIN produtos p ON e.produto_id = p.id
            JOIN produto_variacoes pv ON e.variacao_id = pv.id
            ORDER BY p.nome, pv.nome
        ";
        
        return $this->fetchAll($sql);
    }
}
