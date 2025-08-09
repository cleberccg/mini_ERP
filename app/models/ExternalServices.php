<?php
/**
 * Classe para serviços externos (ViaCEP, Email, etc.)
 */

class ExternalServices {
    
    /**
     * Consulta CEP via API ViaCEP
     */
    public static function consultarCEP($cep) {
        // Remove caracteres não numéricos
        $cep = preg_replace('/[^0-9]/', '', $cep);
        
        if (strlen($cep) !== 8) {
            return ['error' => true, 'message' => 'CEP deve conter 8 dígitos'];
        }

        $url = "https://viacep.com.br/ws/{$cep}/json/";
        
        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 10,
                    'method' => 'GET'
                ]
            ]);
            
            $response = file_get_contents($url, false, $context);
            
            if ($response === false) {
                return ['error' => true, 'message' => 'Erro ao consultar CEP'];
            }
            
            $data = json_decode($response, true);
            
            if (isset($data['erro'])) {
                return ['error' => true, 'message' => 'CEP não encontrado'];
            }
            
            return [
                'error' => false,
                'cep' => $data['cep'],
                'logradouro' => $data['logradouro'],
                'complemento' => $data['complemento'],
                'bairro' => $data['bairro'],
                'localidade' => $data['localidade'],
                'uf' => $data['uf'],
                'ibge' => $data['ibge'],
                'gia' => $data['gia'],
                'ddd' => $data['ddd'],
                'siafi' => $data['siafi']
            ];
            
        } catch (Exception $e) {
            return ['error' => true, 'message' => 'Erro ao consultar CEP: ' . $e->getMessage()];
        }
    }

    /**
     * Envia email de confirmação do pedido
     */
    public static function enviarEmailPedido($dadosPedido, $itensPedido) {
        try {
            $to = $dadosPedido['cliente_email'];
            $subject = "Confirmação do Pedido #{$dadosPedido['id']} - Mini ERP";
            
            // Montar HTML do email
            $html = self::buildEmailTemplate($dadosPedido, $itensPedido);
            
            // Headers
            $headers = [
                'MIME-Version: 1.0',
                'Content-type: text/html; charset=UTF-8',
                'From: ' . FROM_NAME . ' <' . FROM_EMAIL . '>',
                'Reply-To: ' . FROM_EMAIL,
                'X-Mailer: PHP/' . phpversion()
            ];
            
            // Enviar email
            $success = mail($to, $subject, $html, implode("\r\n", $headers));
            
            return [
                'success' => $success,
                'message' => $success ? 'Email enviado com sucesso' : 'Erro ao enviar email'
            ];
            
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Erro ao enviar email: ' . $e->getMessage()];
        }
    }

    /**
     * Monta template HTML do email
     */
    private static function buildEmailTemplate($pedido, $itens) {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Confirmação do Pedido</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f4f4; }
                .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 20px; border-radius: 8px; }
                .header { text-align: center; background-color: #007bff; color: white; padding: 20px; margin: -20px -20px 20px -20px; border-radius: 8px 8px 0 0; }
                .pedido-info { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
                .item { border-bottom: 1px solid #dee2e6; padding: 10px 0; }
                .item:last-child { border-bottom: none; }
                .totais { background-color: #e9ecef; padding: 15px; border-radius: 5px; margin-top: 20px; }
                .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6; color: #6c757d; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Pedido Confirmado!</h1>
                    <p>Pedido #' . $pedido['id'] . '</p>
                </div>
                
                <div class="pedido-info">
                    <h3>Dados do Pedido</h3>
                    <p><strong>Cliente:</strong> ' . htmlspecialchars($pedido['cliente_nome']) . '</p>
                    <p><strong>Email:</strong> ' . htmlspecialchars($pedido['cliente_email']) . '</p>
                    <p><strong>Telefone:</strong> ' . htmlspecialchars($pedido['cliente_telefone']) . '</p>
                    <p><strong>Data:</strong> ' . date('d/m/Y H:i', strtotime($pedido['created_at'])) . '</p>
                    <p><strong>Status:</strong> ' . ucfirst($pedido['status']) . '</p>
                </div>

                <h3>Endereço de Entrega</h3>
                <div class="pedido-info">
                    <p>' . htmlspecialchars($pedido['endereco']) . ', ' . htmlspecialchars($pedido['numero']) . '</p>
                    ' . ($pedido['complemento'] ? '<p>' . htmlspecialchars($pedido['complemento']) . '</p>' : '') . '
                    <p>' . htmlspecialchars($pedido['bairro']) . ' - ' . htmlspecialchars($pedido['cidade']) . '/' . htmlspecialchars($pedido['estado']) . '</p>
                    <p>CEP: ' . htmlspecialchars($pedido['cep']) . '</p>
                </div>

                <h3>Itens do Pedido</h3>';

        foreach ($itens as $item) {
            $html .= '
                <div class="item">
                    <strong>' . htmlspecialchars($item['produto_nome']) . '</strong><br>
                    <small>' . htmlspecialchars($item['variacao_nome']) . '</small><br>
                    Quantidade: ' . $item['quantidade'] . ' | 
                    Preço Unitário: R$ ' . number_format($item['preco_unitario'], 2, ',', '.') . ' | 
                    Subtotal: R$ ' . number_format($item['subtotal'], 2, ',', '.') . '
                </div>';
        }

        $html .= '
                <div class="totais">
                    <p><strong>Subtotal:</strong> R$ ' . number_format($pedido['subtotal'], 2, ',', '.') . '</p>
                    <p><strong>Frete:</strong> R$ ' . number_format($pedido['valor_frete'], 2, ',', '.') . '</p>';
        
        if ($pedido['desconto_cupom'] > 0) {
            $html .= '<p><strong>Desconto (' . htmlspecialchars($pedido['cupom_codigo']) . '):</strong> -R$ ' . number_format($pedido['desconto_cupom'], 2, ',', '.') . '</p>';
        }
        
        $html .= '
                    <p style="font-size: 18px; font-weight: bold; color: #28a745;">
                        <strong>Total: R$ ' . number_format($pedido['total'], 2, ',', '.') . '</strong>
                    </p>
                </div>

                <div class="footer">
                    <p>Obrigado por comprar conosco!</p>
                    <p>Em caso de dúvidas, entre em contato através do email: ' . FROM_EMAIL . '</p>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }

    /**
     * Formatar CEP
     */
    public static function formatCEP($cep) {
        $cep = preg_replace('/[^0-9]/', '', $cep);
        if (strlen($cep) === 8) {
            return substr($cep, 0, 5) . '-' . substr($cep, 5);
        }
        return $cep;
    }

    /**
     * Validar email
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validar telefone brasileiro
     */
    public static function validatePhone($phone) {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        return strlen($phone) >= 10 && strlen($phone) <= 11;
    }

    /**
     * Formatar telefone
     */
    public static function formatPhone($phone) {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (strlen($phone) === 11) {
            return '(' . substr($phone, 0, 2) . ') ' . substr($phone, 2, 5) . '-' . substr($phone, 7);
        } elseif (strlen($phone) === 10) {
            return '(' . substr($phone, 0, 2) . ') ' . substr($phone, 2, 4) . '-' . substr($phone, 6);
        }
        
        return $phone;
    }
}
