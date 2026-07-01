<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

// Busca apenas as notícias que pertencem ao usuário logado
$stmt = $pdo->prepare("SELECT * FROM noticias WHERE autor = ? ORDER BY data DESC");
$stmt->execute([$_SESSION['usuario_id']]);
$minhasNoticias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel do Editor - Echoes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #0f0f14; color: #e1e1e6; }
        .table-custom { background-color: #1a1a24; color: white; border: 1px solid #2d2d3f; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4 border-secondary">
        <div>
            <h2>Painel do Jornalista</h2>
            <p class="text-muted mb-0">Gerencie suas coberturas de matérias e festivais.</p>
        </div>
        <div>
            <a href="index.php" class="btn btn-outline-light btn-sm me-2">Ver Site</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Sair</a>
        </div>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'sucesso'): ?>
        <div class="alert alert-success">Operação concluída com sucesso!</div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-info">Suas Matérias Publicadas</h4>
        <a href="nova_noticia.php" class="btn btn-success fw-bold">+ Nova Notícia</a>
    </div>

    <div class="card table-custom p-3 shadow">
        <?php if(count($minhasNoticias) == 0): ?>
            <p class="text-muted text-center my-4">Você ainda não redigiu nenhuma notícia.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Data</th>
                            <th class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($minhasNoticias as $news): ?>
                            <tr>
                                <td class="align-middle"><?= htmlspecialchars($news['titulo']) ?></td>
                                <td class="align-middle"><?= date('d/m/Y H:i', strtotime($news['data'])) ?></td>
                                <td class="text-end">
                                    <a href="editar_noticia.php?id=<?= $news['id'] ?>" class="btn btn-warning btn-sm me-1">Editar</a>
                                    <a href="excluir_noticia.php?id=<?= $news['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja apagar permanentemente essa notícia?')">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>