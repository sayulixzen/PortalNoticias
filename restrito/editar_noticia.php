<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM noticias WHERE id = ?");
$stmt->execute([$id]);
$noticia = $stmt->fetch();

// Só o autor pode editar
if (!$noticia || $noticia['autor'] != usuarioLogadoId()) {
    definirMensagem('erro', 'Você não tem permissão para editar esta notícia.');
    header('Location: dashboard.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = limparDados($_POST['titulo'] ?? '');
    $texto = trim($_POST['noticia'] ?? '');

    if (empty($titulo) || empty($texto)) {
        $erro = 'Preencha o título e o texto da notícia.';
    } else {
        $caminhoImagem = $noticia['imagem'];
        if (!empty($_FILES['imagem']['name'])) {
            $novaImagem = uploadImagem($_FILES['imagem']);
            if ($novaImagem) {
                $caminhoImagem = $novaImagem;
            }
        }

        $stmt = $pdo->prepare("
            UPDATE noticias
            SET titulo = ?, noticia = ?, imagem = ?
            WHERE id = ? AND autor = ?
        ");
        $stmt->execute([$titulo, $texto, $caminhoImagem, $id, usuarioLogadoId()]);

        definirMensagem('sucesso', 'Notícia atualizada com sucesso!');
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
    <title>Editar Notícia - Portal Musical</title>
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
            <h1>Editar Notícia</h1>

            <?php if ($erro): ?>
                <div class="alerta alerta-erro"><?= $erro ?></div>
            <?php endif; ?>

            <?php if (!empty($noticia['imagem'])): ?>
                <img src="<?= htmlspecialchars($noticia['imagem']) ?>" alt="Imagem atual" class="imagem-preview-atual">
            <?php endif; ?>

            <form method="POST" action="editar_noticia.php?id=<?= $id ?>" enctype="multipart/form-data">
                <div class="campo">
                    <label for="titulo">Título</label>
                    <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($_POST['titulo'] ?? $noticia['titulo']) ?>" required>
                </div>
                <div class="campo">
                    <label for="noticia">Texto da notícia</label>
                    <textarea id="noticia" name="noticia" rows="10" required><?= htmlspecialchars($_POST['noticia'] ?? $noticia['noticia']) ?></textarea>
                </div>
                <div class="campo">
                    <label for="imagem">Alterar imagem de capa (opcional)</label>
                    <input type="file" id="imagem" name="imagem" accept="image/*">
                </div>
                <button type="submit" class="botao botao-primario">Salvar Alterações</button>
                <a href="dashboard.php" class="botao botao-secundario">Cancelar</a>
            </form>
        </div>
    </main>
</body>
</html>
