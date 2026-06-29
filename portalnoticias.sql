CREATE DATABASE IF NOT EXISTS portal_musica;
USE portal_musica;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    noticia TEXT NOT NULL,
    data DATETIME NOT NULL,
    autor INT NOT NULL,
    imagem VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (autor) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO usuarios (nome, email, senha) VALUES 
('Mariana Costa', 'mariana@echoesportal.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO noticias (titulo, noticia, data, autor, imagem) VALUES 
('O Retorno dos Festivais de Shoegaze e Dream Pop', 'Uma nova onda de festivais independentes focados em sonoridades atmosféricas e guitarras repletas de reverberação está ganhando força no circuito alternativo deste ano. Bandas clássicas e novos nomes do cenário dividem palcos imersivos por todo o país.', NOW(), 1, '3161-7a46d19cd819?w=800');