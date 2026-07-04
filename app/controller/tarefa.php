<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: auth.php');
    exit;
}

require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../model/tarefa.php';
require_once __DIR__ . '/../model/projeto.php';

$acao       = $_GET['acao'] ?? 'ver';
$usuario_id = (int)$_SESSION['usuario_id'];
$projeto_id = (int)($_GET['projeto_id'] ?? 0);

// Garante que o projeto pertence ao usuário logado
$projeto = buscarProjeto($projeto_id, $usuario_id);
if (!$projeto) {
    header('Location: projeto.php');
    exit;
}

$statusValidos     = ['a_fazer', 'em_andamento', 'concluido'];
$prioridadeValidos = ['baixa', 'media', 'alta'];
$eAjax             = !empty($_SERVER['HTTP_X_REQUESTED_WITH']);

// ── VER ──────────────────────────────────────────────────────────────────────
if ($acao === 'ver') {
    $tarefas      = listarTarefas($projeto_id);
    $a_fazer      = array_filter($tarefas, fn($t) => $t['status'] === 'a_fazer');
    $em_andamento = array_filter($tarefas, fn($t) => $t['status'] === 'em_andamento');
    $concluido    = array_filter($tarefas, fn($t) => $t['status'] === 'concluido');
    require_once __DIR__ . '/../view/kanban.php';

// ── NOVA ─────────────────────────────────────────────────────────────────────
} elseif ($acao === 'nova') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();
        $titulo     = trim($_POST['titulo']     ?? '');
        $descricao  = trim($_POST['descricao']  ?? '');
        $status     = in_array($_POST['status']     ?? '', $statusValidos)     ? $_POST['status']     : 'a_fazer';
        $prioridade = in_array($_POST['prioridade'] ?? '', $prioridadeValidos) ? $_POST['prioridade'] : 'media';
        $prazo      = $_POST['prazo'] ?? '';

        if ($titulo) {
            criarTarefa($projeto_id, $titulo, $descricao, $status, $prioridade, $prazo ?: null);
            header("Location: tarefa.php?acao=ver&projeto_id=$projeto_id");
            exit;
        }
        $erro = 'O título é obrigatório.';
    }
    require_once __DIR__ . '/../view/form_tarefa.php';

// ── EDITAR ────────────────────────────────────────────────────────────────────
} elseif ($acao === 'editar') {
    $id     = (int)($_GET['id'] ?? 0);
    $tarefa = buscarTarefa($id, $projeto_id); // valida ownership
    if (!$tarefa) {
        header("Location: tarefa.php?acao=ver&projeto_id=$projeto_id");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();
        $titulo     = trim($_POST['titulo']     ?? '');
        $descricao  = trim($_POST['descricao']  ?? '');
        $status     = in_array($_POST['status']     ?? '', $statusValidos)     ? $_POST['status']     : $tarefa['status'];
        $prioridade = in_array($_POST['prioridade'] ?? '', $prioridadeValidos) ? $_POST['prioridade'] : $tarefa['prioridade'];
        $prazo      = $_POST['prazo'] ?? '';

        if ($titulo) {
            editarTarefa($id, $titulo, $descricao, $status, $prioridade, $prazo ?: null);
            header("Location: tarefa.php?acao=ver&projeto_id=$projeto_id");
            exit;
        }
        $erro = 'O título é obrigatório.';
    }
    require_once __DIR__ . '/../view/form_tarefa.php';

// ── MOVER ─────────────────────────────────────────────────────────────────────
} elseif ($acao === 'mover') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();
        $id     = (int)($_POST['id']     ?? 0);
        $status = $_POST['status'] ?? '';

        $tarefa = buscarTarefa($id, $projeto_id); // valida ownership
        if ($tarefa && in_array($status, $statusValidos)) {
            moverTarefa($id, $status);
        }
    }

    if ($eAjax) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => true]);
        exit;
    }
    header("Location: tarefa.php?acao=ver&projeto_id=$projeto_id");
    exit;

// ── REORDENAR (AJAX only) ─────────────────────────────────────────────────────
} elseif ($acao === 'reordenar') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();
        $ids = $_POST['ordem'] ?? [];
        if (is_array($ids) && count($ids) > 0) {
            reordenarTarefas($ids);
        }
    }
    header('Content-Type: application/json');
    echo json_encode(['ok' => true]);
    exit;

// ── EXCLUIR ───────────────────────────────────────────────────────────────────
} elseif ($acao === 'excluir') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrfVerify();
        $id     = (int)($_POST['id'] ?? 0);
        $tarefa = buscarTarefa($id, $projeto_id); // valida ownership
        if ($tarefa) {
            excluirTarefa($id);
        }
    }
    header("Location: tarefa.php?acao=ver&projeto_id=$projeto_id");
    exit;
}
