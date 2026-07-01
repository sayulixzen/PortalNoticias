<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([usuarioLogadoId()]);
$usuario = $stmt->fetch();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = limparDados($_POST['nome'] ?? '');
    $email = limparDados($_POST['email'] ?? '');
    $novaSenha = $_POST['senha'] ?? '';

    if (empty($nome) || empty($email)) {
        $erro = 'Preencha nome e e-mail.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } else {
        // Verifica se o e-mail já pertence a outro usuário
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $stmt->execute([$email, usuarioLogadoId()]);

        if ($stmt->fetch()) {
            $erro = 'Este e-mail já está sendo usado por outra conta.';
        } else {
            if (!empty($novaSenha)) {
                if (strlen($novaSenha) < 6) {
                    $erro = 'A nova senha deve ter no mínimo 6 caracteres.';
                } else {
                    $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?");
                    $stmt->execute([$nome, $email, $senhaHash, usuarioLogadoId()]);
                }
            } else {
                $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
                $stmt->execute([$nome, $email, usuarioLogadoId()]);
            }

            if (empty($erro)) {
                $_SESSION['usuario_nome'] = $nome;
                definirMensagem('sucesso', 'Conta atualizada com sucesso!');
                header('Location: dashboard.php');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Conta - Portal Musical</title>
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
        <div class="cartao-formulario">
            <h1>Editar Minha Conta</h1>

            <?php if ($erro): ?>
                <div class="alerta alerta-erro"><?= $erro ?></div>
            <?php endif; ?>

            <form method="POST" action="editar_usuario.php">
                <div class="campo">
                    <label for="nome">Nome completo</label>
                    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? $usuario['nome']) ?>" required>
                </div>
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? $usuario['email']) ?>" required>
                </div>
                <div class="campo">
                    <label for="senha">Nova senha (deixe em branco para manter a atual)</label>
                    <input type="password" id="senha" name="senha" minlength="6">
                </div>
                <button type="submit" class="botao botao-primario">Salvar Alterações</button>
                <a href="dashboard.php" class="botao botao-secundario">Cancelar</a>
            </form>

            <hr class="separador">

            <p class="texto-perigo">Não quer mais fazer parte do Portal Musical?</p>
            <a href="excluir_usuario.php" class="botao botao-perigo" onclick="return confirm('Tem certeza que deseja excluir sua conta? Essa ação também excluirá todas as suas notícias e não pode ser desfeita.');">Excluir minha conta</a>
        </div>
    </main>
</body>
</html>
