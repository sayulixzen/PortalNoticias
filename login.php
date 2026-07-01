<?php
require_once 'funcoes.php';
require_once 'conexao.php';

if (estaLogado()) {
    header('Location: dashboard.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = limparDados($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha e-mail e senha.';
    } else {
        $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];

            header('Location: dashboard.php');
            exit;
        } else {
            $erro = 'E-mail ou senha incorretos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Musical</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="cabecalho">
        <div class="container">
            <a href="index.php" class="logo">🎵 Portal Musical</a>
            <nav>
                <a href="index.php">Início</a>
                <a href="cadastro.php">Criar conta</a>
            </nav>
        </div>
    </header>

    <main class="container pagina-formulario">
        <div class="cartao-formulario">
            <h1>Entrar</h1>
            <p class="subtitulo">Acesse sua conta para publicar e gerenciar suas notícias.</p>

            <?php exibirMensagem(); ?>
            <?php if ($erro): ?>
                <div class="alerta alerta-erro"><?= $erro ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="campo">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="campo">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required>
                </div>
                <button type="submit" class="botao botao-primario">Entrar</button>
            </form>

            <p class="rodape-formulario">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
        </div>
    </main>
</body>
</html>
