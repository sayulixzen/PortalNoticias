<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: dashboard.php");
    exit;
}

// Verifica se a notícia existe E se o criador é quem está logado atualmente
$stmt = $pdo->prepare("SELECT * FROM noticias WHERE id = ? AND autor = ?");
$stmt->execute([$id, $_SESSION['usuario_id']]);
$noticia = $stmt->fetch();

if (!$noticia) {
    die("Ação não autorizada ou registro inexistente.");
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $conteudo = trim($_POST['noticia']);
    $imagem = trim($_POST['imagem']);

    if (!empty($titulo) && !empty($conteudo)) {
        $stmtUpdate = $pdo->prepare("UPDATE noticias SET titulo = ?, noticia = ?, imagem = ? WHERE id = ? AND autor = ?");
        if ($stmtUpdate->execute([$titulo, $conteudo, !empty($imagem) ? $imagem : null, $id, $_SESSION['usuario_id']])) {
            header("Location: dashboard.php?msg=sucesso");
            exit;
        } else {
            $erro = "Não foi possível atualizar a matéria.";
        }
    } else {
        $erro = "Título e Conteúdo precisam estar preenchidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Matéria - Echoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background-color: #0f0f14; color: #e1e1e6; }</style>
</head>
<body>
<div class="container mt-5 mb-5">
    <div class="card bg-dark text-white p-4 border-secondary shadow">
        <h2 class="text-warning mb-4">Modificar Matéria</h2>

        <?php if($erro): ?> <div class="alert alert-danger"><?= $erro ?></div> <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label text-white-50">Título da Notícia</label>
                <input type="text" name="titulo" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($noticia['titulo']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label text-white-50">Corpo do Artigo</label>
                <textarea name="noticia" class="form-control bg-black text-white border-secondary" rows="8" required><?= htmlspecialchars($noticia['noticia']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label text-white-50">URL da Imagem de Capa</label>
                <input type="url" name="imagem" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($noticia['imagem'] ?? '') ?>">
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-warning px-4 text-dark fw-bold">Salvar Alterações</button>
                <a href="dashboard.php" class="btn btn-outline-secondary ms-2">Voltar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>