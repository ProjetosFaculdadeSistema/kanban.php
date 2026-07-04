<?php
require_once __DIR__ . '/conexao.php';

/**
 * Lista tarefas de um projeto ordenadas pela coluna `ordem` e depois por criação.
 */
function listarTarefas(int $projeto_id): array {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM tarefas
        WHERE projeto_id = ?
        ORDER BY ordem ASC, criado_em ASC
    ");
    $stmt->execute([$projeto_id]);
    return $stmt->fetchAll();
}

/**
 * Busca uma tarefa pelo ID.
 * Se $projeto_id for fornecido, valida que a tarefa pertence ao projeto
 * (impede que um usuário manipule tarefas de outro projeto).
 */
function buscarTarefa(int $id, int $projeto_id = 0): array|false {
    global $pdo;
    if ($projeto_id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ? AND projeto_id = ?");
        $stmt->execute([$id, $projeto_id]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ?");
        $stmt->execute([$id]);
    }
    return $stmt->fetch();
}

/**
 * Calcula a próxima posição (ordem) disponível em um status/projeto.
 */
function proximaOrdem(int $projeto_id, string $status): int {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT COALESCE(MAX(ordem), 0) + 1
        FROM tarefas
        WHERE projeto_id = ? AND status = ?
    ");
    $stmt->execute([$projeto_id, $status]);
    return (int)$stmt->fetchColumn();
}

function criarTarefa(
    int     $projeto_id,
    string  $titulo,
    string  $descricao,
    string  $status     = 'a_fazer',
    string  $prioridade = 'media',
    ?string $prazo      = null
): bool {
    global $pdo;
    $ordem = proximaOrdem($projeto_id, $status);
    $stmt  = $pdo->prepare("
        INSERT INTO tarefas (projeto_id, titulo, descricao, status, prioridade, prazo, ordem)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$projeto_id, $titulo, $descricao, $status, $prioridade, $prazo ?: null, $ordem]);
}

function editarTarefa(
    int     $id,
    string  $titulo,
    string  $descricao,
    string  $status,
    string  $prioridade = 'media',
    ?string $prazo      = null
): bool {
    global $pdo;
    $stmt = $pdo->prepare("
        UPDATE tarefas
        SET titulo = ?, descricao = ?, status = ?, prioridade = ?, prazo = ?
        WHERE id = ?
    ");
    return $stmt->execute([$titulo, $descricao, $status, $prioridade, $prazo ?: null, $id]);
}

function excluirTarefa(int $id): bool {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ?");
    return $stmt->execute([$id]);
}

/**
 * Move tarefa para outro status e coloca no final da coluna destino.
 */
function moverTarefa(int $id, string $status): bool {
    global $pdo;

    // Descobre o projeto para calcular a próxima ordem no destino
    $stmtProj = $pdo->prepare("SELECT projeto_id FROM tarefas WHERE id = ?");
    $stmtProj->execute([$id]);
    $projeto_id = (int)$stmtProj->fetchColumn();

    $ordem = proximaOrdem($projeto_id, $status);

    $stmt = $pdo->prepare("UPDATE tarefas SET status = ?, ordem = ? WHERE id = ?");
    return $stmt->execute([$status, $ordem, $id]);
}

/**
 * Reordena tarefas dentro de uma coluna.
 * Recebe um array de IDs na nova ordem e atualiza o campo `ordem` de cada um.
 */
function reordenarTarefas(array $ids): void {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE tarefas SET ordem = ? WHERE id = ?");
    foreach ($ids as $posicao => $id) {
        $stmt->execute([(int)$posicao, (int)$id]);
    }
}
