<?php
/**
 * Modelo para gerenciar cupons
 */

class CupomModel extends BaseModel {
    protected $table = 'cupons';

    /**
     * Busca cupom por código
     */
    public function findByCodigo($codigo) {
        $sql = "SELECT * FROM cupons WHERE codigo = :codigo";
        return $this->fetch($sql, [':codigo' => $codigo]);
    }

    /**
     * Valida se um cupom pode ser usado
     */
    public function validateCupom($codigo, $valorSubtotal) {
        $cupom = $this->findByCodigo($codigo);
        
        if (!$cupom) {
            return ['valid' => false, 'message' => 'Cupom não encontrado'];
        }

        if (!$cupom['ativo']) {
            return ['valid' => false, 'message' => 'Cupom inativo'];
        }

        $dataAtual = date('Y-m-d');
        if ($dataAtual < $cupom['data_inicio']) {
            return ['valid' => false, 'message' => 'Cupom ainda não está válido'];
        }

        if ($dataAtual > $cupom['data_fim']) {
            return ['valid' => false, 'message' => 'Cupom expirado'];
        }

        if ($valorSubtotal < $cupom['valor_minimo']) {
            return [
                'valid' => false, 
                'message' => 'Valor mínimo de R$ ' . number_format($cupom['valor_minimo'], 2, ',', '.') . ' não atingido'
            ];
        }

        if ($cupom['quantidade_max'] && $cupom['quantidade_usada'] >= $cupom['quantidade_max']) {
            return ['valid' => false, 'message' => 'Cupom esgotado'];
        }

        return ['valid' => true, 'cupom' => $cupom];
    }

    /**
     * Calcula o desconto do cupom
     */
    public function calculateDiscount($cupom, $valorSubtotal) {
        if ($cupom['tipo'] === 'percentual') {
            return ($valorSubtotal * $cupom['valor']) / 100;
        } else {
            return min($cupom['valor'], $valorSubtotal);
        }
    }

    /**
     * Incrementa uso do cupom
     */
    public function incrementUsage($codigo) {
        $sql = "UPDATE cupons SET quantidade_usada = quantidade_usada + 1 WHERE codigo = :codigo";
        return $this->query($sql, [':codigo' => $codigo]);
    }

    /**
     * Busca cupons ativos
     */
    public function findAtivos() {
        $sql = "
            SELECT * FROM cupons 
            WHERE ativo = 1 
            AND data_inicio <= CURDATE() 
            AND data_fim >= CURDATE()
            AND (quantidade_max IS NULL OR quantidade_usada < quantidade_max)
            ORDER BY data_fim ASC
        ";
        
        return $this->fetchAll($sql);
    }

    /**
     * Busca cupons expirados ou inativos
     */
    public function findInativos() {
        $sql = "
            SELECT * FROM cupons 
            WHERE ativo = 0 
            OR data_fim < CURDATE()
            OR (quantidade_max IS NOT NULL AND quantidade_usada >= quantidade_max)
            ORDER BY data_fim DESC
        ";
        
        return $this->fetchAll($sql);
    }

    /**
     * Ativa/desativa cupom
     */
    public function toggleStatus($id) {
        $sql = "UPDATE cupons SET ativo = !ativo WHERE id = :id";
        return $this->query($sql, [':id' => $id]);
    }

    /**
     * Relatório de uso de cupons
     */
    public function getUsageReport() {
        $sql = "
            SELECT 
                c.*,
                CASE 
                    WHEN c.quantidade_max IS NULL THEN 'Ilimitado'
                    ELSE CONCAT(c.quantidade_usada, '/', c.quantidade_max)
                END as uso_status,
                CASE 
                    WHEN c.ativo = 0 THEN 'Inativo'
                    WHEN c.data_fim < CURDATE() THEN 'Expirado'
                    WHEN c.data_inicio > CURDATE() THEN 'Futuro'
                    WHEN c.quantidade_max IS NOT NULL AND c.quantidade_usada >= c.quantidade_max THEN 'Esgotado'
                    ELSE 'Ativo'
                END as status_descricao
            FROM cupons c
            ORDER BY c.created_at DESC
        ";
        
        return $this->fetchAll($sql);
    }
}
