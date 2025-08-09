<?php
/**
 * Controlador base
 */

abstract class BaseController {
    
    /**
     * Renderiza uma view
     */
    protected function render($view, $data = []) {
        // Extrair variáveis para a view
        extract($data);
        
        // Incluir cabeçalho
        include __DIR__ . '/../views/includes/header.php';
        
        // Incluir view específica
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            echo "<div class='alert alert-danger'>View não encontrada: {$view}</div>";
        }
        
        // Incluir rodapé
        include __DIR__ . '/../views/includes/footer.php';
    }

    /**
     * Renderiza apenas o conteúdo da view (sem header/footer)
     */
    protected function renderPartial($view, $data = []) {
        extract($data);
        
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            echo "<div class='alert alert-danger'>View não encontrada: {$view}</div>";
        }
    }

    /**
     * Redireciona para uma URL
     */
    protected function redirect($url) {
        if (!headers_sent()) {
            header("Location: {$url}");
            exit;
        } else {
            echo "<script>window.location.href='{$url}';</script>";
            exit;
        }
    }

    /**
     * Retorna resposta JSON
     */
    protected function json($data, $httpCode = 200) {
        if (!headers_sent()) {
            http_response_code($httpCode);
            header('Content-Type: application/json');
        }
        echo json_encode($data);
        exit;
    }

    /**
     * Sanitiza entrada de dados
     */
    protected function sanitize($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Valida se é uma requisição POST
     */
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Valida se é uma requisição AJAX
     */
    protected function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Obtém dados POST sanitizados
     */
    protected function getPost($key = null, $default = null) {
        if ($key === null) {
            return $this->sanitize($_POST);
        }
        
        return isset($_POST[$key]) ? $this->sanitize($_POST[$key]) : $default;
    }

    /**
     * Obtém dados GET sanitizados
     */
    protected function getGet($key = null, $default = null) {
        if ($key === null) {
            return $this->sanitize($_GET);
        }
        
        return isset($_GET[$key]) ? $this->sanitize($_GET[$key]) : $default;
    }

    /**
     * Define mensagem de sucesso na sessão
     */
    protected function setSuccessMessage($message) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['success_message'] = $message;
    }

    /**
     * Define mensagem de erro na sessão
     */
    protected function setErrorMessage($message) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['error_message'] = $message;
    }

    /**
     * Obtém e limpa mensagem de sucesso
     */
    protected function getSuccessMessage() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $message = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : null;
        unset($_SESSION['success_message']);
        return $message;
    }

    /**
     * Obtém e limpa mensagem de erro
     */
    protected function getErrorMessage() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : null;
        unset($_SESSION['error_message']);
        return $message;
    }

    /**
     * Valida dados obrigatórios
     */
    protected function validateRequired($data, $requiredFields) {
        $errors = [];
        
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                $errors[] = "O campo {$field} é obrigatório";
            }
        }
        
        return $errors;
    }

    /**
     * Formata valor monetário
     */
    protected function formatMoney($value) {
        return 'R$ ' . number_format($value, 2, ',', '.');
    }

    /**
     * Formata data brasileira
     */
    protected function formatDate($date, $format = 'd/m/Y H:i') {
        if (empty($date)) return '';
        
        $dateTime = new DateTime($date);
        return $dateTime->format($format);
    }
}
