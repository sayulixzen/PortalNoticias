<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    // Garante que o registro só será apagado se pertencer estritamente ao autor logado
    $stmt = $pdo->prepare("DELETE FROM noticias WHERE id = ? AND autor = ?");
    $stmt->execute([$id, $_SESSION['usuario_id']]);
}

header("Location: dashboard.php?msg=sucesso");
exit;
?>