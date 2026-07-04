<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro – Kanban.php</title>
    <link rel="stylesheet" href="../view/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <h1>Criar conta</h1>
        <p class="subtitle">Preencha os dados para se cadastrar</p>

        <?php if (!empty($erro)): ?>
            <div class="msg-erro"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <?= csrfField() ?>
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" required autofocus
                       value="<?= e($_POST['nome'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required
                       value="<?= e($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="senha">
                    Senha <span class="label-hint">(mín. 6 caracteres)</span>
                </label>
                <input type="password" id="senha" name="senha" required minlength="6">
            </div>
            <div class="form-group">
                <label for="senha_confirmar">Confirmar senha</label>
                <input type="password" id="senha_confirmar" name="senha_confirmar" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary btn-full">Cadastrar</button>
        </form>

        <div class="link-alt">
            Já tem conta? <a href="auth.php">Entrar</a>
        </div>
    </div>
</body>
</html>
