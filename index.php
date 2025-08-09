<?php
/**
 * Arquivo principal da aplicação - index.php
 */

// Iniciar sessão
session_start();

// Incluir configurações
require_once __DIR__ . '/app/config/config.php';

// Incluir classes principais
require_once __DIR__ . '/app/config/Database.php';
require_once __DIR__ . '/app/config/Router.php';

// Incluir modelos
require_once __DIR__ . '/app/models/BaseModel.php';
require_once __DIR__ . '/app/models/ProdutoModel.php';
require_once __DIR__ . '/app/models/ProdutoVariacaoModel.php';
require_once __DIR__ . '/app/models/EstoqueModel.php';
require_once __DIR__ . '/app/models/CupomModel.php';
require_once __DIR__ . '/app/models/PedidoModel.php';
require_once __DIR__ . '/app/models/PedidoItemModel.php';
require_once __DIR__ . '/app/models/CartManager.php';
require_once __DIR__ . '/app/models/ExternalServices.php';

// Incluir controladores
require_once __DIR__ . '/app/controllers/BaseController.php';
require_once __DIR__ . '/app/controllers/HomeController.php';
require_once __DIR__ . '/app/controllers/ProdutoController.php';
require_once __DIR__ . '/app/controllers/PedidoController.php';
require_once __DIR__ . '/app/controllers/CupomController.php';
require_once __DIR__ . '/app/controllers/AdminController.php';

// Criar instância do roteador
$router = new Router(BASE_URL);

// Definir rotas públicas
$router->get('', 'HomeController', 'index');
$router->get('produtos', 'HomeController', 'index');
$router->get('cart', 'HomeController', 'cart');
$router->get('carrinho', 'HomeController', 'cart');

// Rotas AJAX do carrinho
$router->post('cart/add', 'HomeController', 'addToCart');
$router->post('cart/remove', 'HomeController', 'removeFromCart');
$router->post('cart/update', 'HomeController', 'updateCartQuantity');
$router->post('cart/summary', 'HomeController', 'getCartSummary');
$router->post('cart/cupom/apply', 'HomeController', 'applyCupom');
$router->post('cart/cupom/remove', 'HomeController', 'removeCupom');

// Rotas de CEP
$router->post('cep/consultar', 'HomeController', 'consultarCep');

// Rotas de checkout e pedidos
$router->get('checkout', 'PedidoController', 'checkout');
$router->post('checkout/process', 'PedidoController', 'process');
$router->get('pedido/success', 'PedidoController', 'success');

// Webhook para atualização de status de pedidos
$router->post('webhook/pedido', 'PedidoController', 'webhook');

// Rotas administrativas
$router->get('admin', 'AdminController', 'index');
$router->get('admin/dashboard', 'AdminController', 'index');
$router->get('admin/reports', 'AdminController', 'reports');
$router->get('admin/settings', 'AdminController', 'settings');
$router->get('admin/export', 'AdminController', 'exportCSV');

// Rotas de produtos (admin)
$router->get('admin/produtos', 'ProdutoController', 'index');
$router->get('admin/produtos/create', 'ProdutoController', 'create');
$router->post('admin/produtos/store', 'ProdutoController', 'store');
$router->get('admin/produtos/edit', 'ProdutoController', 'edit');
$router->post('admin/produtos/update', 'ProdutoController', 'update');
$router->post('admin/produtos/delete', 'ProdutoController', 'delete');
$router->post('admin/produtos/variacao/add', 'ProdutoController', 'addVariacao');
$router->post('admin/produtos/estoque/update', 'ProdutoController', 'updateEstoque');
$router->get('admin/produtos/low-stock', 'ProdutoController', 'lowStock');

// Rotas de pedidos (admin)
$router->get('admin/pedidos', 'PedidoController', 'index');
$router->get('admin/pedidos/view', 'PedidoController', 'view');
$router->post('admin/pedidos/status', 'PedidoController', 'updateStatus');

// Rotas de cupons (admin)
$router->get('admin/cupons', 'CupomController', 'index');
$router->get('admin/cupons/create', 'CupomController', 'create');
$router->post('admin/cupons/store', 'CupomController', 'store');
$router->get('admin/cupons/edit', 'CupomController', 'edit');
$router->post('admin/cupons/update', 'CupomController', 'update');
$router->post('admin/cupons/toggle', 'CupomController', 'toggleStatus');
$router->post('admin/cupons/delete', 'CupomController', 'delete');
$router->post('admin/cupons/validate', 'CupomController', 'validate');

// Executar roteamento
try {
    $router->run();
} catch (Exception $e) {
    error_log('Erro no roteamento: ' . $e->getMessage());
    http_response_code(500);
    echo "<h1>Erro interno do servidor</h1>";
    echo "<p>Ocorreu um erro inesperado. Tente novamente mais tarde.</p>";
    if (defined('DEBUG') && DEBUG) {
        echo "<pre>" . $e->getMessage() . "</pre>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
}
