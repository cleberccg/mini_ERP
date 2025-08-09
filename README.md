# Mini ERP - Desafio Técnico

Sistema ERP simplificado desenvolvido em PHP puro seguindo arquitetura MVC para demonstração de habilidades técnicas.

## 🔗 Acesso ao Projeto

**Link do Repositório:** https://github.com/cleber7/mini-erp

> ⚠️ **Importante:** Este é um projeto PHP que roda localmente. É necessário clonar o repositório e fazer o setup local para visualizar.

## 📋 Funcionalidades Implementadas

- **Gestão de Produtos**: CRUD completo com variações e imagens
- **Controle de Estoque**: Monitoramento de quantidades
- **Sistema de Carrinho**: Carrinho com aplicação de cupons de desconto
- **Painel Administrativo**: Interface responsiva com Bootstrap

## 🚀 Stack Técnico

- **PHP 7.4+** com arquitetura MVC custom
- **MySQL** para persistência de dados
- **Bootstrap 5.3.0** para interface responsiva
- **jQuery 3.7.0** para interações dinâmicas
- **Apache** com URL rewriting (.htaccess)

## 📁 Arquitetura MVC

```
app/
├── controllers/     # Lógica de negócio
├── models/         # Acesso a dados
├── views/          # Templates PHP
└── config/         # Configurações e roteamento
```

## ⚙️ Como Executar

### Requisitos
- XAMPP (PHP 7.4+ e MySQL)

### Setup Rápido
1. Clone o projeto no `htdocs` do XAMPP
2. Importe o arquivo `sql/database.sql` no phpMyAdmin
3. Acesse: `http://localhost/mini_ERP/`

### Configuração (se necessário)
Edite `app/config/config.php` para ajustar credenciais do banco:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mini_erp');
define('DB_USER', 'root');
define('DB_PASS', '');
```

## 🎯 Aspectos Técnicos Demonstrados

- **Arquitetura MVC**: Separação clara de responsabilidades
- **POO**: Classes com herança e encapsulamento
- **Banco de Dados**: Relacionamentos, foreign keys, transactions
- **Segurança**: Prepared statements, validação de dados
- **Frontend**: Interface responsiva, AJAX, validação client-side
- **Roteamento**: Sistema de URLs amigáveis
- **Padrões**: PSR-like autoloading, organização de código

## � Funcionalidades

**Área Pública:**
- Catálogo de produtos com paginação
- Carrinho de compras com sessões
- Sistema de cupons de desconto
- Checkout com validação

**Painel Admin:**
- Dashboard com métricas
- CRUD de produtos e variações
- Gestão de estoque
- Listagem de pedidos

---

*Desenvolvido por Cleber Costa Gonçalves*
