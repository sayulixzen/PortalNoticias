<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $stmt = $pdo->prepare("SELECT autor, imagem FROM noticias WHERE id = ?");
    $stmt->execute([$id]);
    $noticia = $stmt->fetch();

    // Só o autor pode excluir
    if ($noticia && $noticia['autor'] == usuarioLogadoId()) {
        $stmt = $pdo->prepare("DELETE FROM noticias WHERE id = ? AND autor = ?");
        $stmt->execute([$id, usuarioLogadoId()]);

        // Remove a imagem associada, se existir
        if (!empty($noticia['imagem']) && file_exists(__DIR__ . '/' . $noticia['imagem'])) {
            unlink(__DIR__ . '/' . $noticia['imagem']);
        }

        definirMensagem('sucesso', 'Notícia excluída com sucesso.');
    } else {
        definirMensagem('erro', 'Você não tem permissão para excluir esta notícia.');
    }
}

header('Location: dashboard.php');
exit;
