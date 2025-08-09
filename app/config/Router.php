<?php
/**
 * Sistema de roteamento da aplicação
 */

class Router {
    private $routes = [];
    private $baseUrl;

    public function __construct($baseUrl = '') {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    /**
     * Adiciona uma rota GET
     */
    public function get($pattern, $controller, $action) {
        $this->addRoute('GET', $pattern, $controller, $action);
    }

    /**
     * Adiciona uma rota POST
     */
    public function post($pattern, $controller, $action) {
        $this->addRoute('POST', $pattern, $controller, $action);
    }

    /**
     * Adiciona uma rota para qualquer método
     */
    public function any($pattern, $controller, $action) {
        $this->addRoute('ANY', $pattern, $controller, $action);
    }

    /**
     * Adiciona uma rota ao sistema
     */
    private function addRoute($method, $pattern, $controller, $action) {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action
        ];
    }

    /**
     * Executa o roteamento
     */
    public function run() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];
        
        // Remove query string
        $requestUri = strtok($requestUri, '?');
        
        // Remove base URL do caminho
        $basePath = parse_url($this->baseUrl, PHP_URL_PATH);
        if ($basePath && strpos($requestUri, $basePath) === 0) {
            $requestUri = substr($requestUri, strlen($basePath));
        }
        
        // Normalizar URI
        $requestUri = trim($requestUri, '/');

        // Procurar rota correspondente
        foreach ($this->routes as $route) {
            if ($this->matchRoute($route, $requestMethod, $requestUri)) {
                $this->executeRoute($route);
                return;
            }
        }

        // Rota não encontrada
        $this->handleNotFound();
    }

    /**
     * Verifica se a rota corresponde à requisição
     */
    private function matchRoute($route, $method, $uri) {
        // Verificar método
        if ($route['method'] !== 'ANY' && $route['method'] !== $method) {
            return false;
        }

        // Converter padrão em regex
        $pattern = $route['pattern'];
        
        // Se o padrão está vazio, corresponde à rota raiz
        if ($pattern === '' && $uri === '') {
            return true;
        }
        
        // Escapar barras e converter placeholders
        $pattern = str_replace('/', '\/', $pattern);
        $pattern = preg_replace('/\{([^}]+)\}/', '([^\/]+)', $pattern);
        $pattern = '/^' . $pattern . '$/';

        return preg_match($pattern, $uri);
    }

    /**
     * Executa a rota
     */
    private function executeRoute($route) {
        $controllerName = $route['controller'];
        $actionName = $route['action'];

        // Verificar se o controlador existe
        if (!class_exists($controllerName)) {
            $this->handleError("Controller {$controllerName} não encontrado");
            return;
        }

        // Instanciar controlador
        $controller = new $controllerName();

        // Verificar se o método existe
        if (!method_exists($controller, $actionName)) {
            $this->handleError("Action {$actionName} não encontrada no controller {$controllerName}");
            return;
        }

        // Executar action
        try {
            $controller->$actionName();
        } catch (Exception $e) {
            $this->handleError("Erro ao executar action: " . $e->getMessage());
        }
    }

    /**
     * Manipula erro 404
     */
    private function handleNotFound() {
        http_response_code(404);
        echo "<h1>404 - Página não encontrada</h1>";
        echo "<p>A página solicitada não foi encontrada.</p>";
        echo "<p><a href='" . BASE_URL . "'>Voltar ao início</a></p>";
    }

    /**
     * Manipula erros gerais
     */
    private function handleError($message) {
        http_response_code(500);
        echo "<h1>500 - Erro interno do servidor</h1>";
        echo "<p>{$message}</p>";
        echo "<p><a href='" . BASE_URL . "'>Voltar ao início</a></p>";
    }
}
