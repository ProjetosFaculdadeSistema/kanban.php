<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perfil – Kanban.php</title>
    <link rel="stylesheet" href="../view/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/_nav.php'; ?>

    <div class="container">
        <div class="breadcrumb">
            <a href="projeto.php">Projetos</a>
            <span>/</span>
            <span>Meu Perfil</span>
        </div>

        <h1>Meu Perfil</h1>

        <?php if ($sucesso): ?>
            <div class="msg-ok"><?= e($sucesso) ?></div>
        <?php endif; ?>
        <?php if ($erro): ?>
            <div class="msg-erro"><?= e($erro) ?></div>
        <?php endif; ?>

        <!-- ── Editar nome ──────────────────────────────── -->
        <section class="perfil-section">
            <h2>Informações pessoais</h2>
            <form method="POST" class="form-box">
                <?= csrfField() ?>
                <input type="hidden" name="acao" value="nome">

                <div class="form-group">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" required
                           value="<?= e($usuario['nome']) ?>">
                </div>
                <div class="form-group">
                    <label>E-mail</label>
                    <input type="email" value="<?= e($usuario['email']) ?>" disabled
                           title="O e-mail não pode ser alterado">
                </div>
                <div class="form-group">
                    <label>Membro desde</label>
                    <input type="text" value="<?= date('d/m/Y', strtotime($usuario['criado_em'])) ?>" disabled>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Salvar nome</button>
                </div>
            </form>
        </section>

        <!-- ── Alterar senha ───────────────────────────── -->
        <section class="perfil-section">
            <h2>Alterar senha</h2>
            <form method="POST" class="form-box" autocomplete="off">
                <?= csrfField() ?>
                <input type="hidden" name="acao" value="senha">

                <div class="form-group">
                    <label for="senha_atual">Senha atual</label>
                    <input type="password" id="senha_atual" name="senha_atual" required>
                </div>
                <div class="form-group">
                    <label for="nova_senha">
                        Nova senha
                        <span class="label-hint">(mín. 6 caracteres)</span>
                    </label>
                    <input type="password" id="nova_senha" name="nova_senha" required minlength="6">
                </div>
                <div class="form-group">
                    <label for="senha_confirmar">Confirmar nova senha</label>
                    <input type="password" id="senha_confirmar" name="senha_confirmar" required minlength="6">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Alterar senha</button>
                    <a href="projeto.php" class="btn btn-ghost">Voltar</a>
                </div>
            </form>
        </section>

        <!-- ── Excluir conta ───────────────────────────── -->
        <section class="perfil-section perfil-danger">
            <h2>Excluir conta</h2>
            <p class="label-hint">
                Esta ação é permanente: todos os seus projetos e tarefas serão excluídos.
            </p>
            <form method="POST" class="form-box"
                  onsubmit="return confirm('Tem certeza? Esta ação NÃO pode ser desfeita.')">
                <?= csrfField() ?>
                <input type="hidden" name="acao" value="excluir">

                <div class="form-group">
                    <label for="senha_excluir">Digite sua senha para confirmar</label>
                    <input type="password" id="senha_excluir" name="senha_excluir" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-danger">Excluir minha conta</button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>
