<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($tarefa) ? 'Editar' : 'Nova' ?> Tarefa – Kanban.php</title>
    <link rel="stylesheet" href="../view/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/_nav.php'; ?>

    <div class="container">
        <div class="breadcrumb">
            <a href="projeto.php">Projetos</a>
            <span>/</span>
            <a href="tarefa.php?acao=ver&projeto_id=<?= $projeto['id'] ?>"><?= e($projeto['titulo']) ?></a>
            <span>/</span>
            <span><?= isset($tarefa) ? 'Editar Tarefa' : 'Nova Tarefa' ?></span>
        </div>

        <h1><?= isset($tarefa) ? 'Editar Tarefa' : 'Nova Tarefa' ?></h1>

        <?php if (!empty($erro)): ?>
            <div class="msg-erro"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="POST" class="form-box">
            <?= csrfField() ?>
            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" required autofocus
                       value="<?= e($tarefa['titulo'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="descricao">Descrição <span class="label-hint">(opcional)</span></label>
                <textarea id="descricao" name="descricao" rows="3"><?= e($tarefa['descricao'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="prioridade">Prioridade</label>
                    <select id="prioridade" name="prioridade">
                        <option value="baixa" <?= (($tarefa['prioridade'] ?? 'media') === 'baixa') ? 'selected' : '' ?>>🟢 Baixa</option>
                        <option value="media" <?= (($tarefa['prioridade'] ?? 'media') === 'media') ? 'selected' : '' ?>>🟡 Média</option>
                        <option value="alta"  <?= (($tarefa['prioridade'] ?? 'media') === 'alta')  ? 'selected' : '' ?>>🔴 Alta</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="a_fazer"      <?= (($tarefa['status'] ?? 'a_fazer') === 'a_fazer')      ? 'selected' : '' ?>>A Fazer</option>
                        <option value="em_andamento" <?= (($tarefa['status'] ?? '') === 'em_andamento') ? 'selected' : '' ?>>Em Andamento</option>
                        <option value="concluido"    <?= (($tarefa['status'] ?? '') === 'concluido')    ? 'selected' : '' ?>>Concluído</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="prazo">Prazo <span class="label-hint">(opcional)</span></label>
                <input type="date" id="prazo" name="prazo"
                       value="<?= e($tarefa['prazo'] ?? '') ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="tarefa.php?acao=ver&projeto_id=<?= $projeto['id'] ?>" class="btn btn-ghost">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
