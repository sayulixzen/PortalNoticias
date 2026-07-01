<?php
/**
 * Funções auxiliares do Portal de Notícias de Música, Shows e Festivais
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Remove tags e espaços extras de um dado de entrada
function limparDados($dado) {
    return htmlspecialchars(trim($dado ?? ''), ENT_QUOTES, 'UTF-8');
}

// Verifica se existe um usuário logado
function estaLogado() {
    return isset($_SESSION['usuario_id']);
}

// Obriga que o usuário esteja logado, senão redireciona
function exigirLogin() {
    if (!estaLogado()) {
        header('Location: login.php');
        exit;
    }
}

function usuarioLogadoId() {
    return $_SESSION['usuario_id'] ?? null;
}

function usuarioLogadoNome() {
    return $_SESSION['usuario_nome'] ?? null;
}

// Gera um resumo curto do texto da notícia
function resumirTexto($texto, $limite = 160) {
    $texto = strip_tags($texto);
    if (mb_strlen($texto) > $limite) {
        return mb_substr($texto, 0, $limite) . '...';
    }
    return $texto;
}

// Formata data para exibição em pt-BR
function formatarData($data) {
    $timestamp = strtotime($data);
    $dias = ['Domingo','Segunda-feira','Terça-feira','Quarta-feira','Quinta-feira','Sexta-feira','Sábado'];
    return date('d/m/Y \à\s H:i', $timestamp);
}

// Exibe mensagens de erro/sucesso vindas da sessão (flash messages)
function exibirMensagem() {
    if (isset($_SESSION['mensagem'])) {
        $tipo = $_SESSION['mensagem']['tipo'] ?? 'info';
        $texto = $_SESSION['mensagem']['texto'] ?? '';
        echo "<div class='alerta alerta-{$tipo}'>{$texto}</div>";
        unset($_SESSION['mensagem']);
    }
}

function definirMensagem($tipo, $texto) {
    $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
}

// Faz upload simples de imagem de capa da notícia (opcional)
function uploadImagem($arquivo) {
    if (!isset($arquivo) || $arquivo['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        return null;
    }

    $nomeArquivo = 'noticia_' . uniqid() . '.' . $extensao;
    $caminhoDestino = __DIR__ . '/imagens/' . $nomeArquivo;

    if (move_uploaded_file($arquivo['tmp_name'], $caminhoDestino)) {
        return 'imagens/' . $nomeArquivo;
    }

    return null;
}
