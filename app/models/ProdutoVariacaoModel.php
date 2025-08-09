<?php
/**
 * Modelo para gerenciar variações de produtos
 */

class ProdutoVariacaoModel extends BaseModel {
    protected $table = 'produto_variacoes';

    /**
     * Busca variações por produto ID
     */
    public function findByProdutoId($produtoId) {
        $sql = "
            SELECT 
                pv.*,
                e.quantidade as estoque_quantidade,
                e.estoque_minimo
            FROM produto_variacoes pv
            LEFT JOIN estoque e ON pv.id = e.variacao_id
            WHERE pv.produto_id = :produto_id
            ORDER BY pv.nome
        ";
        
        return $this->fetchAll($sql, [':produto_id' => $produtoId]);
    }

    /**
     * Cria uma variação com estoque
     */
    public function createWithEstoque($data, $estoqueData) {
        try {
            $this->db->beginTransaction();

            // Criar variação
            $variacaoId = $this->create($data);
            
            if ($variacaoId) {
                // Criar registro de estoque
                $estoqueModel = new EstoqueModel();
                $estoqueData['produto_id'] = $data['produto_id'];
                $estoqueData['variacao_id'] = $variacaoId;
                
                $estoqueModel->create($estoqueData);
            }

            $this->db->commit();
            return $variacaoId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Atualiza variação com estoque
     */
    public function updateWithEstoque($id, $data, $estoqueData) {
        try {
            $this->db->beginTransaction();

            // Atualizar variação
            $this->update($id, $data);
            
            // Atualizar estoque
            $estoqueModel = new EstoqueModel();
            $estoqueModel->updateByVariacaoId($id, $estoqueData);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Remove variação e seu estoque
     */
    public function deleteWithEstoque($id) {
        try {
            $this->db->beginTransaction();

            // Remover estoque
            $estoqueModel = new EstoqueModel();
            $estoqueModel->deleteByVariacaoId($id);
            
            // Remover variação
            $this->delete($id);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
