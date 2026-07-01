<?php
session_start();
require_once 'conexao.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (!empty($email) && !empty($senha)) {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            header("Location: dashboard.php");
            exit;
        } else {
            $erro = "Credenciais incorretas.";
        }
    } else {
        $erro = "Por favor, informe e-mail e senha.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login - Echoes Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: radial-gradient(circle, #1e1e2f 0%, #0f0f14 100%); min-height: 100vh; color: #fff; }
        .card { background-color: #1a1a24; border: 1px solid #2d2d3f; }
    </style>
</head>
<body class="d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card p-4 shadow">
                <h3 class="text-center text-info mb-4">Acesso ao Painel</h3>
                
                <?php if($erro): ?> <div class="alert alert-danger"><?= $erro ?></div> <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label text-secondary">E-mail</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Senha</label>
                        <input type="password" name="senha" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <button type="submit" class="btn btn-info w-100 text-dark fw-bold">Entrar</button>
                    <p class="text-center mt-3 mb-0">Novo por aqui? <a href="cadastro.php" class="text-info">Crie sua conta</a></p>
                    <a href="index.php" class="d-block text-center mt-2 text-muted text-decoration-none">← Voltar ao Início</a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>