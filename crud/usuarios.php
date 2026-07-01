<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$stmt = $pdo->query("
    SELECT u.id, u.nome, u.email, u.data_cadastro, COUNT(n.id) AS total_noticias
    FROM usuarios u
    LEFT JOIN noticias n ON n.autor = u.id
    GROUP BY u.id
    ORDER BY u.nome
");
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - Portal Musical</title>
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
        <h1>Usuários Cadastrados</h1>
        <p class="subtitulo">Todos os autores que já publicaram no Portal Musical.</p>

        <div class="tabela-container">
            <table class="tabela-noticias">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Cadastrado em</th>
                        <th>Notícias publicadas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['nome']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><?= formatarData($u['data_cadastro']) ?></td>
                            <td><?= (int)$u['total_noticias'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="rodape">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Portal Musical — Notícias de Música, Shows e Festivais</p>
        </div>
    </footer>
</body>
</html>
