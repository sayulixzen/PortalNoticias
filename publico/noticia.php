<?php
require_once 'funcoes.php';
require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT n.id, n.titulo, n.noticia, n.data, n.imagem, n.autor, u.nome AS autor_nome
    FROM noticias n
    INNER JOIN usuarios u ON n.autor = u.id
    WHERE n.id = ?
");
$stmt->execute([$id]);
$noticia = $stmt->fetch();

if (!$noticia) {
    header('Location: index.php');
    exit;
}

$ehAutor = estaLogado() && usuarioLogadoId() == $noticia['autor'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($noticia['titulo']) ?> - Portal Musical</title>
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

    <main class="container pagina-noticia">
        <a href="index.php" class="link-voltar">← Voltar para todas as notícias</a>

        <article class="noticia-completa">
            <?php if (!empty($noticia['imagem'])): ?>
                <img src="<?= htmlspecialchars($noticia['imagem']) ?>" alt="<?= htmlspecialchars($noticia['titulo']) ?>" class="imagem-capa">
            <?php endif; ?>

            <h1><?= htmlspecialchars($noticia['titulo']) ?></h1>

            <div class="meta-noticia">
                <span>✍️ <?= htmlspecialchars($noticia['autor_nome']) ?></span>
                <span>🗓️ <?= formatarData($noticia['data']) ?></span>
            </div>

            <?php if ($ehAutor): ?>
                <div class="acoes-autor">
                    <a href="editar_noticia.php?id=<?= $noticia['id'] ?>" class="botao botao-secundario">Editar</a>
                    <a href="excluir_noticia.php?id=<?= $noticia['id'] ?>" class="botao botao-perigo" onclick="return confirm('Tem certeza que deseja excluir esta notícia?');">Excluir</a>
                </div>
            <?php endif; ?>

            <div class="texto-noticia">
                <?= nl2br(htmlspecialchars($noticia['noticia'])) ?>
            </div>
        </article>
    </main>

    <footer class="rodape">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Portal Musical — Notícias de Música, Shows e Festivais</p>
        </div>
    </footer>
</body>
</html>
