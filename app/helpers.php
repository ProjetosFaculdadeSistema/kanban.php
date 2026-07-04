<?php
/**
 * Funções auxiliares globais — Kanban.php
 * Requer que session_start() já tenha sido chamado.
 */

// ── CSRF ──────────────────────────────────────────────────────────────────────

/**
 * Retorna (e cria, se necessário) o token CSRF armazenado na sessão.
 */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Retorna o campo <input type="hidden"> pronto para inserir em formulários POST.
 */
function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="'
        . htmlspecialchars(csrfToken(), ENT_QUOTES) . '">';
}

/**
 * Verifica o token CSRF enviado via POST.
 * Termina com HTTP 403 se o token for inválido ou ausente.
 */
function csrfVerify(): void {
    $enviado = $_POST['csrf_token'] ?? '';
    if (!hash_equals(csrfToken(), $enviado)) {
        http_response_code(403);
        exit('Requisição inválida (token CSRF). <a href="javascript:history.back()">Voltar</a>');
    }
}

// ── SANITIZAÇÃO ───────────────────────────────────────────────────────────────

/**
 * Escapa uma string para saída HTML segura.
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
