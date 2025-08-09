-- Criação do banco de dados Mini ERP
CREATE DATABASE IF NOT EXISTS mini_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_erp;

-- Tabela de produtos
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    descricao TEXT,
    imagem VARCHAR(255) NULL,
    categoria VARCHAR(100) NULL,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de variações dos produtos
CREATE TABLE produto_variacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    nome VARCHAR(255) NOT NULL,
    codigo VARCHAR(100),
    preco_adicional DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE
);

-- Tabela de estoque
CREATE TABLE estoque (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto_id INT NOT NULL,
    variacao_id INT NULL,
    quantidade INT NOT NULL DEFAULT 0,
    estoque_minimo INT DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    FOREIGN KEY (variacao_id) REFERENCES produto_variacoes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_estoque (produto_id, variacao_id)
);

-- Tabela de cupons
CREATE TABLE cupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    tipo ENUM('percentual', 'valor_fixo') NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    valor_minimo DECIMAL(10,2) DEFAULT 0.00,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    quantidade_max INT DEFAULT NULL,
    quantidade_usada INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de pedidos
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_nome VARCHAR(255) NOT NULL,
    cliente_email VARCHAR(255) NOT NULL,
    cliente_telefone VARCHAR(20),
    cep VARCHAR(10) NOT NULL,
    endereco VARCHAR(255) NOT NULL,
    numero VARCHAR(10) NOT NULL,
    complemento VARCHAR(100),
    bairro VARCHAR(100) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    estado VARCHAR(2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    valor_frete DECIMAL(10,2) NOT NULL,
    desconto_cupom DECIMAL(10,2) DEFAULT 0.00,
    total DECIMAL(10,2) NOT NULL,
    cupom_codigo VARCHAR(50) NULL,
    status ENUM('pendente', 'confirmado', 'enviado', 'entregue', 'cancelado') DEFAULT 'pendente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cupom_codigo) REFERENCES cupons(codigo)
);

-- Tabela de itens do pedido
CREATE TABLE pedido_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    produto_id INT NOT NULL,
    variacao_id INT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id),
    FOREIGN KEY (variacao_id) REFERENCES produto_variacoes(id)
);

-- Inserir alguns cupons de exemplo
INSERT INTO cupons (codigo, tipo, valor, valor_minimo, data_inicio, data_fim, ativo, quantidade_max) VALUES
('DESCONTO10', 'percentual', 10.00, 50.00, '2025-01-01', '2025-12-31', TRUE, 100),
('FRETE20', 'valor_fixo', 20.00, 100.00, '2025-01-01', '2025-12-31', TRUE, 50),
('BEMVINDO', 'percentual', 15.00, 80.00, '2025-01-01', '2025-12-31', TRUE, NULL);

-- Inserir alguns produtos de exemplo
INSERT INTO produtos (nome, preco, descricao) VALUES
('Camiseta Básica', 35.90, 'Camiseta 100% algodão, disponível em várias cores'),
('Calça Jeans', 89.90, 'Calça jeans masculina, corte tradicional'),
('Tênis Esportivo', 159.90, 'Tênis para corrida e caminhada');

-- Inserir variações para os produtos
INSERT INTO produto_variacoes (produto_id, nome, codigo, preco_adicional) VALUES
(1, 'Camiseta Básica - Azul P', 'CAM-AZUL-P', 0.00),
(1, 'Camiseta Básica - Azul M', 'CAM-AZUL-M', 0.00),
(1, 'Camiseta Básica - Azul G', 'CAM-AZUL-G', 0.00),
(1, 'Camiseta Básica - Vermelha P', 'CAM-VERM-P', 0.00),
(1, 'Camiseta Básica - Vermelha M', 'CAM-VERM-M', 0.00),
(2, 'Calça Jeans - 38', 'CALCA-38', 0.00),
(2, 'Calça Jeans - 40', 'CALCA-40', 0.00),
(2, 'Calça Jeans - 42', 'CALCA-42', 0.00),
(3, 'Tênis Esportivo - 39', 'TENIS-39', 0.00),
(3, 'Tênis Esportivo - 40', 'TENIS-40', 0.00),
(3, 'Tênis Esportivo - 41', 'TENIS-41', 0.00);

-- Inserir estoque para as variações
INSERT INTO estoque (produto_id, variacao_id, quantidade, estoque_minimo) VALUES
(1, 1, 25, 5),
(1, 2, 30, 5),
(1, 3, 20, 5),
(1, 4, 15, 5),
(1, 5, 25, 5),
(2, 6, 10, 3),
(2, 7, 15, 3),
(2, 8, 8, 3),
(3, 9, 12, 2),
(3, 10, 18, 2),
(3, 11, 10, 2);
