# Mini ERP# Mini ERP



Sistema ERP simplificado desenvolvido em PHP puro seguindo arquitetura MVC.Sistema ERP simplificado desenvolvido em PHP puro seguindo arquitetura MVC.



## Funcionalidades## Funcionalidades



- Gestão de Produtos: CRUD completo com variações e imagens- Gestão de Produtos: CRUD completo com variações e imagens

- Controle de Estoque: Monitoramento de quantidades- Controle de Estoque: Monitoramento de quantidades

- Sistema de Carrinho: Carrinho com aplicação de cupons de desconto- Sistema de Carrinho: Carrinho com aplicação de cupons de desconto

- Painel Administrativo: Interface responsiva com Bootstrap- Painel Administrativo: Interface responsiva com Bootstrap



## Tecnologias## Tecnologias



- PHP 7.4+ com arquitetura MVC- PHP 7.4+ com arquitetura MVC

- MySQL- MySQL

- Bootstrap 5.3.0- Bootstrap 5.3.0

- jQuery 3.7.0- jQuery 3.7.0

- Apache com URL rewriting- Apache com URL rewriting



## Arquitetura## Arquitetura



``````

app/app/

├── controllers/     # Lógica de negócio├── controllers/     # Lógica de negócio

├── models/         # Acesso a dados├── models/         # Acesso a dados

├── views/          # Templates PHP├── views/          # Templates PHP

└── config/         # Configurações e roteamento└── config/         # Configurações e roteamento

``````



## Como Executar## Como Executar



### Requisitos### Requisitos

- XAMPP (PHP 7.4+ e MySQL)- XAMPP (PHP 7.4+ e MySQL)



### Setup### Setup

1. Clone o projeto no `htdocs` do XAMPP1. Clone o projeto no `htdocs` do XAMPP

2. Importe o arquivo `sql/database.sql` no phpMyAdmin2. Importe o arquivo `sql/database.sql` no phpMyAdmin

3. Acesse: `http://localhost/mini_ERP/`3. Acesse: `http://localhost/mini_ERP/`



### Configuração### Configuração

Edite `app/config/config.php` se necessário:Edite `app/config/config.php` se necessário:

```php```php

define('DB_HOST', 'localhost');define('DB_HOST', 'localhost');

define('DB_NAME', 'mini_erp');define('DB_NAME', 'mini_erp');

define('DB_USER', 'root');define('DB_USER', 'root');

define('DB_PASS', '');define('DB_PASS', '');

``````



## Recursos Técnicos## 🎯 Aspectos Técnicos Demonstrados



- Arquitetura MVC com separação de responsabilidades- **Arquitetura MVC**: Separação clara de responsabilidades

- POO com herança e encapsulamento- **POO**: Classes com herança e encapsulamento

- Relacionamentos de banco de dados com foreign keys- **Banco de Dados**: Relacionamentos, foreign keys, transactions

- Prepared statements para segurança- **Segurança**: Prepared statements, validação de dados

- Interface responsiva com AJAX- **Frontend**: Interface responsiva, AJAX, validação client-side

- Sistema de roteamento com URLs amigáveis- **Roteamento**: Sistema de URLs amigáveis

- **Padrões**: PSR-like autoloading, organização de código

## Áreas do Sistema

## � Funcionalidades

**Pública:**

- Catálogo de produtos**Área Pública:**

- Carrinho de compras- Catálogo de produtos com paginação

- Sistema de cupons- Carrinho de compras com sessões

- Checkout- Sistema de cupons de desconto

- Checkout com validação

**Administrativa:**

- Dashboard com métricas**Painel Admin:**

- CRUD de produtos- Dashboard com métricas

- Gestão de estoque- CRUD de produtos e variações

- Listagem de pedidos- Gestão de estoque

- Listagem de pedidos

---

*Desenvolvido por Cleber Costa Gonçalves*
