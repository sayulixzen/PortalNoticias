<?php
session_start();
require_once 'conexao.php';

$stmt = $pdo->query("SELECT n.*, u.nome as autor_nome 
                     FROM noticias n 
                     JOIN usuarios u ON n.autor = u.id 
                     ORDER BY n.data DESC");
$noticias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Echoes | Novidades de Música, Shows e Festivais</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0f0f14; color: #e1e1e6; }
        .navbar-brand { font-weight: 800; letter-spacing: 1px; }
        .card { background-color: #1a1a24; border: 1px solid #2d2d3f; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .text-info-custom { color: #0dcaf0; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-black py-3 border-b border-secondary">
    <div class="container">
        <a class="navbar-brand text-info" href="index.php">🔊 ECHOES PORTAL</a>
        <div>
            <?php if(isset($_SESSION['usuario_id'])): ?>
                <span class="text-muted me-3">Olá, <strong><?= htmlspecialchars($_SESSION['usuario_nome']) ?></strong></span>
                <a href="dashboard.php" class="btn btn-info btn-sm text-dark fw-bold me-2">Painel de Controle</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Sair</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-info btn-sm me-2">Login</a>
                <a href="cadastro.php" class="btn btn-info btn-sm text-dark fw-bold">Cadastrar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<header class="bg-dark py-5 mb-5 text-center shadow-sm" style="background: linear-gradient(180deg, #161622 0%, #0f0f14 100%);">
    <div class="container">
        <h1 class="display-4 fw-bold text-white">Vivencie a Música ao Máximo</h1>
        <p class="lead text-secondary">Coberturas de shows, resenhas de álbuns e os bastidores dos maiores festivais.</p>
    </div>
</header>

<div class="container mb-5">
    <h2 class="h4 mb-4 text-info border-bottom pb-2 border-secondary">Últimas Publicações</h2>
    <div class="row">
        <?php if(count($noticias) == 0): ?>
            <div class="col-10 text-center text-muted py-5">Nenhum artigo publicado no momento.</div>
        <?php endif; ?>
        
        <?php foreach ($noticias as $item): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm text-white">
                    <?php if(!empty($item['imagem'])): ?>
                        <img src="<?= htmlspecialchars($item['imagem']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Capa da notícia">
                    <?php else: ?>
                        <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-dark">Sem imagem</span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-info"><?= htmlspecialchars($item['titulo']) ?></h5>
                        <p class="card-text text-secondary text-sm flex-grow-1">
                            <?= mb_strimwidth(htmlspecialchars($item['noticia']), 0, 130, "...") ?>
                        </p>
                        <a href="noticia.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-outline-info w-100 mt-3">Ler Matéria Completa</a>
                    </div>
                    <div class="card-footer text-muted border-secondary bg-transparent d-flex justify-content-between style-sm">
                        <span>Por: <?= htmlspecialchars($item['autor_nome']) ?></span>
                        <span><?= date('d/m/Y', strtotime($item['data'])) ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>