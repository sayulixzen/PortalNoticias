<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$id = usuarioLogadoId();

// A exclusão do usuário remove também suas notícias (ON DELETE CASCADE)
$stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->execute([$id]);

session_unset();
session_destroy();

session_start();
definirMensagem('sucesso', 'Sua conta foi excluída com sucesso. Sentiremos sua falta!');

header('Location: index.php');
exit;
