<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: auth.php');
    exit;
}

require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../model/projeto.php';

$acao       = $_GET['acao'] ?? 'listar';
$usuario_id = (int)$_SESSION['usuario_id'];

if ($acao === 'listar') {
    $projetos = listarProjetos($usuario_id);
    require_once __DIR__ . '/../view/projetos.php';

} elseif ($acao === 'novo') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();
        $titulo    = trim($_POST['titulo']    ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        if ($titulo) {
            criarProjeto($usuario_id, $titulo, $descricao);
            header('Location: projeto.php');
            exit;
        }
        $erro = 'O título é obrigatório.';
    }
    require_once __DIR__ . '/../view/form_projeto.php';

} elseif ($acao === 'editar') {
    $id      = (int)($_GET['id'] ?? 0);
    $projeto = buscarProjeto($id, $usuario_id);
    if (!$projeto) { header('Location: projeto.php'); exit; }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();
        $titulo    = trim($_POST['titulo']    ?? '');
        $descricao = trim($_POST['descricao'] ?? '');
        if ($titulo) {
            editarProjeto($id, $usuario_id, $titulo, $descricao);
            header('Location: projeto.php');
            exit;
        }
        $erro = 'O título é obrigatório.';
    }
    require_once __DIR__ . '/../view/form_projeto.php';

} elseif ($acao === 'excluir') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();
        $id = (int)($_POST['id'] ?? 0);
        excluirProjeto($id, $usuario_id);
    }
    header('Location: projeto.php');
    exit;
}
