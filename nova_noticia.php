<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = limparDados($_POST['titulo'] ?? '');
    $texto = trim($_POST['noticia'] ?? '');

    if (empty($titulo) || empty($texto)) {
        $erro = 'Preencha o título e o texto da notícia.';
    } else {
        $caminhoImagem = null;
        if (!empty($_FILES['imagem']['name'])) {
            $caminhoImagem = uploadImagem($_FILES['imagem']);
        }

        $stmt = $pdo->prepare("
            INSERT INTO noticias (titulo, noticia, autor, imagem)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$titulo, $texto, usuarioLogadoId(), $caminhoImagem]);

        definirMensagem('sucesso', 'Notícia publicada com sucesso!');
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Notícia - Portal Musical</title>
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

    <main class="container pagina-formulario">
        <div class="cartao-formulario cartao-formulario-largo">
            <h1>Publicar Nova Notícia</h1>
            <p class="subtitulo">Compartilhe as últimas novidades sobre música, shows e festivais.</p>

            <?php if ($erro): ?>
                <div class="alerta alerta-erro"><?= $erro ?></div>
            <?php endif; ?>

            <form method="POST" action="nova_noticia.php" enctype="multipart/form-data">
                <div class="campo">
                    <label for="titulo">Título</label>
                    <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>" required>
                </div>
                <div class="campo">
                    <label for="noticia">Texto da notícia</label>
                    <textarea id="noticia" name="noticia" rows="10" required><?= htmlspecialchars($_POST['noticia'] ?? '') ?></textarea>
                </div>
                <div class="campo">
                    <label for="imagem">Imagem de capa (opcional)</label>
                    <input type="file" id="imagem" name="imagem" accept="image/*">
                </div>
                <button type="submit" class="botao botao-primario">Publicar Notícia</button>
            </form>
        </div>
    </main>
</body>
</html>
