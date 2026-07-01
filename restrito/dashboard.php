<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$stmt = $pdo->prepare("
    SELECT id, titulo, data, imagem
    FROM noticias
    WHERE autor = ?
    ORDER BY data DESC
");
$stmt->execute([usuarioLogadoId()]);
$minhasNoticias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Painel - Portal Musical</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="cabecalho">
        <div class="container">
            <a href="index.php" class="logo">🎵 Portal Musical</a>
            <nav>
                <a href="nova_noticia.php">+ Nova Notícia</a>
                <a href="dashboard.php">Meu Painel</a>
                <a href="logout.php">Sair</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="cabecalho-painel">
            <div>
                <h1>Olá, <?= htmlspecialchars(usuarioLogadoNome()) ?> 👋</h1>
                <p class="subtitulo">Gerencie suas notícias e sua conta por aqui.</p>
            </div>
            <div class="acoes-painel">
                <a href="nova_noticia.php" class="botao botao-primario">+ Nova Notícia</a>
                <a href="editar_usuario.php" class="botao botao-secundario">Editar Conta</a>
            </div>
        </div>

        <?php exibirMensagem(); ?>

        <h2 class="titulo-secao">Minhas Notícias</h2>

        <?php if (empty($minhasNoticias)): ?>
            <p class="mensagem-vazia">Você ainda não publicou nenhuma notícia. <a href="nova_noticia.php">Publique a primeira!</a></p>
        <?php else: ?>
            <div class="tabela-container">
                <table class="tabela-noticias">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Data</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($minhasNoticias as $n): ?>
                            <tr>
                                <td><a href="noticia.php?id=<?= $n['id'] ?>"><?= htmlspecialchars($n['titulo']) ?></a></td>
                                <td><?= formatarData($n['data']) ?></td>
                                <td class="acoes-tabela">
                                    <a href="editar_noticia.php?id=<?= $n['id'] ?>" class="link-acao">Editar</a>
                                    <a href="excluir_noticia.php?id=<?= $n['id'] ?>" class="link-acao link-perigo" onclick="return confirm('Tem certeza que deseja excluir esta notícia?');">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <footer class="rodape">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Portal Musical — Notícias de Música, Shows e Festivais</p>
        </div>
    </footer>
</body>
</html>
