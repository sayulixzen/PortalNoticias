<?php
require_once 'funcoes.php';
require_once 'conexao.php';

$stmt = $pdo->query("
    SELECT n.id, n.titulo, n.noticia, n.data, n.imagem, u.nome AS autor_nome
    FROM noticias n
    INNER JOIN usuarios u ON n.autor = u.id
    ORDER BY n.data DESC
");
$noticias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Musical - Notícias de Música, Shows e Festivais</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="cabecalho">
        <div class="container">
            <a href="index.php" class="logo">🎵 Portal Musical</a>
            <nav>
                <?php if (estaLogado()): ?>
                    <a href="nova_noticia.php">+ Nova Notícia</a>
                    <a href="dashboard.php">Meu Painel</a>
                    <a href="logout.php">Sair</a>
                <?php else: ?>
                    <a href="login.php">Entrar</a>
                    <a href="cadastro.php">Cadastrar</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>As últimas notícias de música, shows e festivais</h1>
            <p>Fique por dentro de lançamentos, turnês, line-ups e tudo que rola no mundo da música.</p>
        </div>
    </section>

    <main class="container">
        <?php exibirMensagem(); ?>

        <?php if (empty($noticias)): ?>
            <p class="mensagem-vazia">Nenhuma notícia publicada ainda. Seja o primeiro a publicar!</p>
        <?php else: ?>
            <div class="grade-noticias">
                <?php foreach ($noticias as $n): ?>
                    <article class="cartao-noticia">
                        <?php if (!empty($n['imagem'])): ?>
                            <img src="<?= htmlspecialchars($n['imagem']) ?>" alt="<?= htmlspecialchars($n['titulo']) ?>" class="imagem-noticia">
                        <?php else: ?>
                            <div class="imagem-placeholder">🎶</div>
                        <?php endif; ?>

                        <div class="conteudo-cartao">
                            <h2><a href="noticia.php?id=<?= $n['id'] ?>"><?= htmlspecialchars($n['titulo']) ?></a></h2>
                            <p class="resumo"><?= htmlspecialchars(resumirTexto($n['noticia'])) ?></p>
                            <div class="meta-noticia">
                                <span>✍️ <?= htmlspecialchars($n['autor_nome']) ?></span>
                                <span>🗓️ <?= formatarData($n['data']) ?></span>
                            </div>
                            <a href="noticia.php?id=<?= $n['id'] ?>" class="link-leia-mais">Leia mais →</a>
                        </div>
                    </article>
                <?php endforeach; ?>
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
