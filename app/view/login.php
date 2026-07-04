<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login – Kanban.php</title>
    <link rel="stylesheet" href="../view/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <h1>Kanban.php</h1>
        <p class="subtitle">Entre na sua conta para continuar</p>

        <?php if (!empty($erro)): ?>
            <div class="msg-erro"><?= e($erro) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['cadastrado'])): ?>
            <div class="msg-ok">Conta criada com sucesso! Faça o login.</div>
        <?php endif; ?>

        <?php if (isset($_GET['conta_excluida'])): ?>
            <div class="msg-ok">Sua conta foi excluída com sucesso.</div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <?= csrfField() ?>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email"
                       value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Entrar</button>
        </form>

        <div class="link-alt">
            Não tem conta? <a href="auth.php?acao=cadastro">Cadastre-se</a>
        </div>
    </div>
</body>
</html>
