<?php
require_once __DIR__ . '/conexao.php';

function listarProjetos(int $usuario_id): array {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT
            p.*,
            COUNT(t.id)                                                         AS total_tarefas,
            SUM(t.status = 'concluido')                                         AS total_concluidas,
            SUM(t.status != 'concluido' AND t.prazo IS NOT NULL
                AND t.prazo < CURDATE())                                        AS total_atrasadas
        FROM projetos p
        LEFT JOIN tarefas t ON t.projeto_id = p.id
        WHERE p.usuario_id = ?
        GROUP BY p.id
        ORDER BY p.criado_em DESC
    ");
    $stmt->execute([$usuario_id]);
    return $stmt->fetchAll();
}

function buscarProjeto(int $id, int $usuario_id): array|false {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM projetos WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $usuario_id]);
    return $stmt->fetch();
}

function criarProjeto(int $usuario_id, string $titulo, string $descricao): bool {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO projetos (usuario_id, titulo, descricao) VALUES (?, ?, ?)");
    return $stmt->execute([$usuario_id, $titulo, $descricao]);
}

function editarProjeto(int $id, int $usuario_id, string $titulo, string $descricao): bool {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE projetos SET titulo = ?, descricao = ? WHERE id = ? AND usuario_id = ?");
    return $stmt->execute([$titulo, $descricao, $id, $usuario_id]);
}

function excluirProjeto(int $id, int $usuario_id): bool {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM projetos WHERE id = ? AND usuario_id = ?");
    return $stmt->execute([$id, $usuario_id]);
}
