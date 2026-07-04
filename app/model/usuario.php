<?php
require_once __DIR__ . '/conexao.php';

function buscarUsuarioPorEmail(string $email): array|false {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function buscarUsuarioPorId(int $id): array|false {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function cadastrarUsuario(string $nome, string $email, string $senha): bool {
    global $pdo;
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    return $stmt->execute([$nome, $email, $hash]);
}

function editarNome(int $id, string $nome): bool {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE usuarios SET nome = ? WHERE id = ?");
    return $stmt->execute([$nome, $id]);
}

function editarSenha(int $id, string $novaSenha): bool {
    global $pdo;
    $hash = password_hash($novaSenha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
    return $stmt->execute([$hash, $id]);
}

/**
 * Exclui o usuário. Projetos e tarefas são removidos em cascata
 * pelo banco (ON DELETE CASCADE).
 */
function excluirUsuario(int $id): bool {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    return $stmt->execute([$id]);
}
