<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($projeto) ? 'Editar' : 'Novo' ?> Projeto – Kanban.php</title>
    <link rel="stylesheet" href="../view/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/_nav.php'; ?>

    <div class="container">
        <div class="breadcrumb">
            <a href="projeto.php">Projetos</a>
            <span>/</span>
            <span><?= isset($projeto) ? 'Editar Projeto' : 'Novo Projeto' ?></span>
        </div>

        <h1><?= isset($projeto) ? 'Editar Projeto' : 'Novo Projeto' ?></h1>

        <?php if (!empty($erro)): ?>
            <div class="msg-erro"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="POST" class="form-box">
            <?= csrfField() ?>
            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" required autofocus
                       value="<?= e($projeto['titulo'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="descricao">Descrição <span class="label-hint">(opcional)</span></label>
                <textarea id="descricao" name="descricao" rows="3"><?= e($projeto['descricao'] ?? '') ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="projeto.php" class="btn btn-ghost">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
