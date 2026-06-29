<?php
session_start();
require_once 'conexao.php';

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (!empty($nome) && !empty($email) && !empty($senha)) {
        // Verifica se o email já existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            // Hash seguro para a senha antes de salvar
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            if ($stmt->execute([$nome, $email, $senhaHash])) {
                $sucesso = "Conta criada com sucesso! Faça seu login.";
            } else {
                $erro = "Erro ao cadastrar usuário.";
            }
        }
    } else {
        $erro = "Preencha todos os campos obrigatórios.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Echoes Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { bg-color: #121212; color: #fff; background: radial-gradient(circle, #1e1e2f 0%, #0f0f14 100%); min-height: 100vh; }
        .card { background-color: #1a1a24; border: 1px solid #2d2d3f; }
    </style>
</head>
<body class="d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4 shadow">
                <h3 class="text-center text-info mb-4">Criar Conta no Echoes</h3>
                
                <?php if($erro): ?> <div class="alert alert-danger"><?= $erro ?></div> <?php endif; ?>
                <?php if($sucesso): ?> <div class="alert alert-success"><?= $sucesso ?></div> <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label text-secondary">Nome Completo</label>
                        <input type="text" name="nome" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">E-mail</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary">Senha</label>
                        <input type="password" name="senha" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <button type="submit" class="btn btn-info w-100 text-dark fw-bold">Cadastrar</button>
                    <p class="text-center mt-3 mb-0">Já tem conta? <a href="login.php" class="text-info">Faça Login</a></p>
                    <a href="index.php" class="d-block text-center mt-2 text-muted text-decoration-none">← Voltar ao Início</a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>