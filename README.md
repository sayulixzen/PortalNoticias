# 🎵 Portal de Notícias de Música, Shows e Festivais

## 🎯 Sobre o Projeto
Sistema completo de portal de notícias desenvolvido em PHP, com foco em conteúdos sobre **música, shows e festivais**. O projeto conta com CRUD de usuários e notícias, autenticação, banco de dados relacional e interface responsiva.

## ⚙️ Funcionalidades

### Usuário
- Cadastro, login e logout
- Edição e exclusão de conta
- Apenas usuários logados podem publicar notícias

### Notícia
- Cadastro, edição e exclusão (somente pelo autor)
- Listagem pública na página inicial, ordenada por data (mais recentes primeiro)
- Página individual para leitura completa

## 🗄️ Banco de Dados

### Tabela `noticias`
| Campo    | Tipo     | Regras                                      |
|----------|----------|----------------------------------------------|
| id       | INT      | Chave primária, auto-incremento              |
| titulo   | VARCHAR  | Obrigatório                                   |
| noticia  | TEXT     | Obrigatório                                   |
| data     | DATETIME | Data/hora da publicação                       |
| autor    | INT      | Chave estrangeira → `usuarios.id`             |
| imagem   | VARCHAR  | Opcional – caminho ou URL da imagem           |

O campo `autor` associa cada notícia ao usuário logado que a cadastrou.

## 📁 Estrutura de Arquivos

### Páginas Públicas
| Arquivo       | Descrição                                  |
|---------------|----------------------------------------------|
| index.php     | Listagem de notícias sobre música e festivais |
| noticia.php   | Leitura individual da notícia                 |
| login.php     | Formulário de login                           |
| cadastro.php  | Criação de conta                              |
| logout.php    | Encerramento de sessão                        |

### Área Restrita (após login)
| Arquivo               | Descrição                             |
|------------------------|----------------------------------------|
| dashboard.php          | Painel do usuário logado               |
| nova_noticia.php       | Cadastro de nova notícia               |
| editar_noticia.php     | Edição de notícia própria              |
| excluir_noticia.php    | Exclusão de notícia própria            |

### CRUD de Usuários (opcional/admin)
| Arquivo               | Descrição                    |
|-------------------------|-------------------------------|
| usuarios.php            | Lista de usuários             |
| editar_usuario.php      | Edição de conta               |
| excluir_usuario.php     | Exclusão de conta             |

### Conexão e Funções
| Arquivo               | Descrição                                   |
|-------------------------|-----------------------------------------------|
| conexao.php             | Conexão com o banco de dados                  |
| funcoes.php             | Funções auxiliares (validação, login, etc.)   |
| verifica_login.php      | Protege páginas que exigem autenticação       |

### Extras
| Arquivo      | Descrição                          |
|--------------|--------------------------------------|
| style.css    | Estilização personalizada           |
| dump.sql     | Estrutura e dados do banco           |
| imagens/     | Pasta de imagens das notícias        |

## 🎨 Estilização
Interface construída em HTML e CSS, responsiva e intuitiva, com organização visual clara entre as páginas públicas e a área restrita.

## 🎼 Tema
Este portal é dedicado a notícias sobre **música, shows e festivais**: lançamentos de álbuns, turnês, line-ups de festivais, entrevistas com artistas e cobertura de eventos musicais.
