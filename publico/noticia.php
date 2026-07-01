<?php
session_start();
require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT n.*, u.nome as autor_nome FROM noticias n JOIN usuarios u ON n.autor = u.id WHERE n.id = ?");
$stmt->execute([$id]);
$artigo = $stmt->fetch();

if (!$artigo) {
    die("Notícia não encontrada.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($artigo['titulo']) ?> - Echoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0f0f14; color: #e1e1e6; }
        .content-box { background-color: #1a1a24; border: 1px solid #2d2d3f; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container mt-5 mb-5">
    <a href="index.php" class="btn btn-outline-secondary btn-sm mb-4">← Voltar para a Home</a>
    
    <div class="content-box p-4 p-md-5 shadow-lg">
        <h1 class="text-info mb-3"><?= htmlspecialchars($artigo['titulo']) ?></h1>
        <p class="text-muted mb-4 border-bottom pb-2 border-secondary">
            Publicado em <?= date('d/m/Y H:i', strtotime($artigo['data'])) ?> por <strong><?= htmlspecialchars($artigo['autor_nome']) ?></strong>
        </p>

        <?php if(!empty($artigo['imagem'])): ?>
            <div class="text-center mb-4">
                <img src="<?= htmlspecialchars($artigo['imagem']) ?>" class="img-fluid rounded shadow" style="max-height: 500px; width: 100%; object-fit: cover;" alt="Imagem de Capa">
            </div>
        <?php endif; ?>

        <div class="fs-5 lh-base style-text text-white-50" style="white-space: pre-line;">
            <?= htmlspecialchars($artigo['noticia']) ?>
        </div>
    </div>
</div>
</body>
</html>