-- =========================================================
-- Portal de Notícias de Música, Shows e Festivais
-- Estrutura do banco de dados
-- =========================================================

CREATE DATABASE IF NOT EXISTS portal_musical
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE portal_musical;

-- ---------------------------------------------------------
-- Tabela de usuários
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
-- Tabela de notícias
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS noticias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(200) NOT NULL,
    noticia TEXT NOT NULL,
    data DATETIME DEFAULT CURRENT_TIMESTAMP,
    autor INT NOT NULL,
    imagem VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (autor) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------
-- Dados de exemplo
-- Senha de todos os usuários abaixo: "123456"
-- (hash gerado com password_hash / PASSWORD_DEFAULT)
-- ---------------------------------------------------------
INSERT INTO usuarios (nome, email, senha) VALUES
('Marina Souza', 'marina@portalmusical.com', '$2y$10$92IXUNpkjO0rOQ5byMi.YeIiFqBSanIH0lIVpAA0IaKrGjCLcJmZi'),
('Rafael Lima', 'rafael@portalmusical.com', '$2y$10$92IXUNpkjO0rOQ5byMi.YeIiFqBSanIH0lIVpAA0IaKrGjCLcJmZi');

INSERT INTO noticias (titulo, noticia, autor, imagem) VALUES
(
    'Rock in Rio anuncia line-up completo para a próxima edição',
    'O maior festival de música do Brasil revelou nesta semana a grade completa de shows para a sua próxima edição. Entre as atrações confirmadas estão nomes nacionais e internacionais de peso, distribuídos em cinco dias de evento na Cidade do Rock. A expectativa dos organizadores é bater recorde de público, com ingressos já esgotados para os principais dias.',
    1,
    NULL
),
(
    'Nova turnê nacional promete emocionar fãs de MPB',
    'Um dos maiores nomes da música popular brasileira anunciou uma turnê que passará por mais de vinte cidades do país. O show reunirá clássicos da carreira do artista com arranjos inéditos, além de participações especiais que ainda não foram divulgadas oficialmente pela produção.',
    2,
    NULL
),
(
    'Festival de música eletrônica bate recorde de ingressos vendidos',
    'A edição deste ano do maior festival de música eletrônica da região Sul esgotou os ingressos em tempo recorde. Com line-up recheado de DJs internacionais, o evento promete três dias de festa non-stop, com estrutura ampliada e novos palcos temáticos.',
    1,
    NULL
);
