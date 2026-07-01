<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $noticia = trim($_POST['noticia']);
    $imagem = trim($_POST['imagem']);
    $autor = $_SESSION['usuario_id'];
    $dataAtual = date('Y-m-d H:i:s');

    if (!empty($titulo) && !empty($noticia)) {
        $stmt = $pdo->prepare("INSERT INTO noticias (titulo, noticia, data, autor, imagem) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$titulo, $noticia, $dataAtual, $autor, !empty($imagem) ? $imagem : null])) {
            header("Location: dashboard.php?msg=sucesso");
            exit;
        } else {
            $erro = "Falha estrutural ao inserir o artigo.";
        }
    } else {
        $erro = "Por favor, complete os campos obrigatórios (Título e Conteúdo).";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Redigir Notícia - Echoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #0f0f14; color: #e1e1e6; }</style>
</head>
<body>
<div class="container mt-5 mb-5">
    <div class="card bg-dark text-white p-4 border-secondary shadow shadow-lg">
        <h2 class="text-info mb-4">Nova Matéria de Música</h2>
        
        <?php if($erro): ?> <div class="alert alert-danger"><?= $erro ?></div> <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label text-white-50">Título da Notícia / ChamadaPrincipal</label>
                <input type="text" name="titulo" class="form-control bg-black text-white border-secondary" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-white-50">Corpo do Artigo</label>
                <textarea name="noticia" class="form-control bg-black text-white border-secondary" rows="8" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label text-white-50">URL da Imagem de Capa (Opcional)</label>
                <input type="url" name="imagem" class="form-control bg-black text-white border-secondary" placeholder="https://exemplo.com/foto.jpg">
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-success px-4 fw-bold">Publicar Artigo</button>
                <a href="dashboard.php" class="btn btn-outline-secondary ms-2">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>