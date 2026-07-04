<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: auth.php');
    exit;
}

require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../model/usuario.php';

$usuario_id = (int)$_SESSION['usuario_id'];
$usuario    = buscarUsuarioPorId($usuario_id);
$sucesso    = '';
$erro       = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfVerify();

    $acao = $_POST['acao'] ?? '';

    // ── Editar nome ────────────────────────────────────────────────
    if ($acao === 'nome') {
        $nome = trim($_POST['nome'] ?? '');
        if (!$nome) {
            $erro = 'O nome não pode ficar em branco.';
        } else {
            editarNome($usuario_id, $nome);
            $_SESSION['usuario_nome'] = $nome;
            $usuario['nome'] = $nome;
            $sucesso = 'Nome atualizado com sucesso!';
        }
    }

    // ── Alterar senha ──────────────────────────────────────────────
    if ($acao === 'senha') {
        $senhaAtual  = $_POST['senha_atual']     ?? '';
        $novaSenha   = $_POST['nova_senha']      ?? '';
        $confirmacao = $_POST['senha_confirmar'] ?? '';

        if (!password_verify($senhaAtual, $usuario['senha'])) {
            $erro = 'Senha atual incorreta.';
        } elseif (strlen($novaSenha) < 6) {
            $erro = 'A nova senha deve ter pelo menos 6 caracteres.';
        } elseif ($novaSenha !== $confirmacao) {
            $erro = 'As senhas não coincidem.';
        } else {
            editarSenha($usuario_id, $novaSenha);
            $usuario = buscarUsuarioPorId($usuario_id); // recarrega com nova hash
            $sucesso = 'Senha alterada com sucesso!';
        }
    }

    // ── Excluir conta ──────────────────────────────────────────────
    if ($acao === 'excluir') {
        $senhaConfirmar = $_POST['senha_excluir'] ?? '';

        if (!password_verify($senhaConfirmar, $usuario['senha'])) {
            $erro = 'Senha incorreta. A conta não foi excluída.';
        } else {
            excluirUsuario($usuario_id);
            session_destroy();
            header('Location: auth.php?acao=login&conta_excluida=1');
            exit;
        }
    }
}

require_once __DIR__ . '/../view/perfil.php';
