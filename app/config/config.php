<?php
/**
 * Configurações do banco de dados
 */

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'mini_erp');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// URL base da aplicação
define('BASE_URL', 'http://localhost/mini_ERP/');

// Configurações de email (para envio de pedidos)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'seu_email@gmail.com');
define('SMTP_PASSWORD', 'sua_senha_app');
define('FROM_EMAIL', 'noreply@minierp.com');
define('FROM_NAME', 'Mini ERP');

// Configurações de frete
define('FRETE_GRATUITO_VALOR', 200.00);
define('FRETE_PROMOCIONAL_MIN', 52.00);
define('FRETE_PROMOCIONAL_MAX', 166.59);
define('FRETE_PROMOCIONAL_VALOR', 15.00);
define('FRETE_NORMAL_VALOR', 20.00);

// Timezone
date_default_timezone_set('America/Sao_Paulo');
