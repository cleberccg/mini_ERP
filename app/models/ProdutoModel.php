<?php
/**
 * Modelo para gerenciar produtos
 */

class ProdutoModel extends BaseModel {
    protected $table = 'produtos';

    /**
     * Busca produtos com suas variações e estoque
     */
    public function findAllWithVariacoes() {
        $sql = "
            SELECT 
                p.*,
                pv.id as variacao_id,
                pv.nome as variacao_nome,
                pv.codigo as variacao_codigo,
                pv.preco_adicional,
                e.quantidade as estoque_quantidade,
                e.estoque_minimo
            FROM produtos p
            LEFT JOIN produto_variacoes pv ON p.id = pv.produto_id
            LEFT JOIN estoque e ON pv.id = e.variacao_id
            ORDER BY p.id, pv.id
        ";
        
        $result = $this->fetchAll($sql);
        return $this->groupProductsWithVariations($result);
    }

    /**
     * Busca um produto específico com variações
     */
    public function findByIdWithVariacoes($id) {
        $sql = "
            SELECT 
                p.*,
                pv.id as variacao_id,
                pv.nome as variacao_nome,
                pv.codigo as variacao_codigo,
                pv.preco_adicional,
                e.quantidade as estoque_quantidade,
                e.estoque_minimo
            FROM produtos p
            LEFT JOIN produto_variacoes pv ON p.id = pv.produto_id
            LEFT JOIN estoque e ON pv.id = e.variacao_id
            WHERE p.id = :id
            ORDER BY pv.id
        ";
        
        $result = $this->fetchAll($sql, [':id' => $id]);
        $grouped = $this->groupProductsWithVariations($result);
        return isset($grouped[0]) ? $grouped[0] : null;
    }

    /**
     * Agrupa produtos com suas variações
     */
    private function groupProductsWithVariations($data) {
        $products = [];
        $currentProduct = null;

        foreach ($data as $row) {
            if ($currentProduct === null || $currentProduct['id'] != $row['id']) {
                if ($currentProduct !== null) {
                    $products[] = $currentProduct;
                }

                $currentProduct = [
                    'id' => $row['id'],
                    'nome' => $row['nome'],
                    'preco' => $row['preco'],
                    'descricao' => $row['descricao'],
                    'created_at' => $row['created_at'],
                    'updated_at' => $row['updated_at'],
                    'variacoes' => []
                ];
            }

            if ($row['variacao_id']) {
                $currentProduct['variacoes'][] = [
                    'id' => $row['variacao_id'],
                    'nome' => $row['variacao_nome'],
                    'codigo' => $row['variacao_codigo'],
                    'preco_adicional' => $row['preco_adicional'],
                    'estoque_quantidade' => $row['estoque_quantidade'],
                    'estoque_minimo' => $row['estoque_minimo']
                ];
            }
        }

        if ($currentProduct !== null) {
            $products[] = $currentProduct;
        }

        return $products;
    }

    /**
     * Verifica se um produto tem estoque disponível
     */
    public function hasStock($produtoId, $variacaoId, $quantidade = 1) {
        $sql = "
            SELECT e.quantidade 
            FROM estoque e 
            WHERE e.produto_id = :produto_id 
            AND e.variacao_id = :variacao_id
        ";
        
        $result = $this->fetch($sql, [
            ':produto_id' => $produtoId,
            ':variacao_id' => $variacaoId
        ]);

        return $result && $result['quantidade'] >= $quantidade;
    }

    /**
     * Reduz o estoque de um produto
     */
    public function reduceStock($produtoId, $variacaoId, $quantidade) {
        $sql = "
            UPDATE estoque 
            SET quantidade = quantidade - :quantidade 
            WHERE produto_id = :produto_id 
            AND variacao_id = :variacao_id
            AND quantidade >= :quantidade
        ";
        
        $stmt = $this->query($sql, [
            ':quantidade' => $quantidade,
            ':produto_id' => $produtoId,
            ':variacao_id' => $variacaoId
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Aumenta o estoque de um produto (para cancelamentos)
     */
    public function increaseStock($produtoId, $variacaoId, $quantidade) {
        $sql = "
            UPDATE estoque 
            SET quantidade = quantidade + :quantidade 
            WHERE produto_id = :produto_id 
            AND variacao_id = :variacao_id
        ";
        
        $this->query($sql, [
            ':quantidade' => $quantidade,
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
                e.quantidade,
                e.estoque_minimo
            FROM produtos p
            JOIN produto_variacoes pv ON p.id = pv.produto_id
            JOIN estoque e ON pv.id = e.variacao_id
            WHERE e.quantidade <= e.estoque_minimo
            ORDER BY p.nome, pv.nome
        ";
        
        return $this->fetchAll($sql);
    }
}
