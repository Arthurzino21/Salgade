CREATE DATABASE IF NOT EXISTS salgade;
USE salgade;

CREATE DATABASE IF NOT EXISTS salgade;
USE salgade;

CREATE TABLE IF NOT EXISTS usuarios (
    cpf VARCHAR(20) PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    endereco VARCHAR(150),
    bairro VARCHAR(80),
    cidade VARCHAR(80),
    estado VARCHAR(2),
    cep VARCHAR(10)
);


CREATE TABLE IF NOT EXISTS logins (
    login VARCHAR(50) PRIMARY KEY,
    senha VARCHAR(32) NOT NULL,
    cpf VARCHAR(20) NOT NULL,
    FOREIGN KEY (cpf) REFERENCES usuarios(cpf)
);


CREATE TABLE IF NOT EXISTS vendas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    num INT NOT NULL,
    cliente VARCHAR(100),
    pagamento VARCHAR(30),
    data_venda DATETIME,
    nome_cartao VARCHAR(100),
    total DECIMAL(10,2)
);

CREATE TABLE IF NOT EXISTS vendas_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venda_id INT NOT NULL,
    produto VARCHAR(100),
    quantidade INT,
    valor DECIMAL(10,2),
    subtotal DECIMAL(10,2),
    FOREIGN KEY (venda_id) REFERENCES vendas(id)
);


-- Se o banco JA existia antes da opcao B (PHPMailer), execute apenas esta linha:
-- ALTER TABLE usuarios ADD COLUMN email VARCHAR(100) AFTER nome;


-- Produtos da loja
CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    descricao VARCHAR(255),
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255) NOT NULL,
    categoria VARCHAR(50) NOT NULL
);

-- Administradores da loja
CREATE TABLE IF NOT EXISTS administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO administradores (login, senha)
VALUES ('admin', '$2y$12$rL/Zpu7EMZGA3sFdP8XUe.c6/PZqVDwRaGndy.ra6J4jFANNApZCK');

-- Produtos atuais da loja
INSERT IGNORE INTO produtos (nome, descricao, preco, imagem, categoria) VALUES
('Coxinha', 'Crocante e recheada de frango.', 8.00, 'coxinha.jpg', 'Salgados'),
('Pastel', 'Recheado e quentinho.', 10.00, 'pastel.jpg', 'Salgados'),
('Kibe', 'Kibe crocante e saboroso.', 7.00, 'kibe.jpg', 'Salgados'),
('Esfirra', 'Assada e muito recheada.', 9.00, 'esfirra.jpg', 'Salgados'),
('Bolinho de queijo', 'Crocante por fora e com queijo derretido por dentro.', 9.90, 'Bolinho de Queijo.jpg', 'Salgados'),
('Empada', 'Massa crocante com recheio cremoso e delicioso.', 10.00, 'Empada.jpg', 'Salgados'),
('Mini pizza', 'Massa leve com molho, queijo e cobertura especial.', 12.00, 'Mini Pizza.jpg', 'Salgados'),
('Mini hambúrguer', 'Pão macio com hambúrguer e queijo, saboroso e prático.', 11.50, 'mini hamburguer.jpg', 'Salgados'),
('Coca-Cola', 'Refrigerante gelado com o sabor clássico que todos conhecem.', 7.50, 'Coca-Cola.jpg', 'Bebidas'),
('Energético', 'Bebida energética para dar mais disposição e energia.', 12.00, 'energetico.png', 'Bebidas'),
('Suco da fruta', 'Suco natural, refrescante e cheio de sabor.', 10.00, 'Suco da Fruta.jpg', 'Bebidas'),
('Água', 'Água mineral gelada para refrescar seu dia.', 5.00, 'agua.jpg', 'Bebidas');
