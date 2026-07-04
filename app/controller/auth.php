<?php
session_start();
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../model/usuario.php';

$acao = $_GET['acao'] ?? 'login';

if ($acao === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $usuario = buscarUsuarioPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id']   = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            header('Location: ../controller/projeto.php');
            exit;
        }

        $erro = 'E-mail ou senha incorretos.';
    }
    require_once __DIR__ . '/../view/login.php';

} elseif ($acao === 'cadastro') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();

        $nome            = trim($_POST['nome']            ?? '');
        $email           = trim($_POST['email']           ?? '');
        $senha           = $_POST['senha']                ?? '';
        $senha_confirmar = $_POST['senha_confirmar']      ?? '';

        if (!$nome || !$email || !$senha || !$senha_confirmar) {
            $erro = 'Preencha todos os campos.';
        } elseif (strlen($senha) < 6) {
            $erro = 'A senha deve ter pelo menos 6 caracteres.';
        } elseif ($senha !== $senha_confirmar) {
            $erro = 'As senhas não coincidem.';
        } elseif (buscarUsuarioPorEmail($email)) {
            $erro = 'Este e-mail já está cadastrado.';
        } else {
            cadastrarUsuario($nome, $email, $senha);
            header('Location: auth.php?acao=login&cadastrado=1');
            exit;
        }
    }
    require_once __DIR__ . '/../view/cadastro.php';

} elseif ($acao === 'logout') {
    session_destroy();
    header('Location: auth.php');
    exit;
}
