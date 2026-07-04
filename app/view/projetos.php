<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Projetos – Kanban.php</title>
    <link rel="stylesheet" href="../view/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/_nav.php'; ?>

    <div class="container">
        <div class="page-top">
            <h1>Meus Projetos</h1>
            <a href="projeto.php?acao=novo" class="btn btn-primary">+ Novo Projeto</a>
        </div>

        <?php if (empty($projetos)): ?>
            <div class="empty">
                Nenhum projeto ainda.<br>
                <a href="projeto.php?acao=novo" class="btn btn-primary" style="margin-top:1rem">
                    Criar primeiro projeto
                </a>
            </div>
        <?php else: ?>
            <div class="projetos-grid">
                <?php foreach ($projetos as $p):
                    $total      = (int)$p['total_tarefas'];
                    $concluidas = (int)$p['total_concluidas'];
                    $atrasadas  = (int)$p['total_atrasadas'];
                    $pct        = $total > 0 ? round($concluidas / $total * 100) : 0;
                ?>
                    <div class="projeto-card">
                        <div class="projeto-card-top">
                            <h3><?= e($p['titulo']) ?></h3>
                            <?php if ($atrasadas > 0): ?>
                                <span class="badge-atrasadas" title="<?= $atrasadas ?> tarefa(s) com prazo vencido">
                                    ⚠️ <?= $atrasadas ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if ($p['descricao']): ?>
                            <p class="projeto-desc"><?= e($p['descricao']) ?></p>
                        <?php endif; ?>

                        <?php if ($total > 0): ?>
                            <div class="projeto-progresso">
                                <div class="progresso-bar">
                                    <div class="progresso-fill" style="width:<?= $pct ?>%"></div>
                                </div>
                                <span class="progresso-label">
                                    <?= $concluidas ?>/<?= $total ?>
                                    <?php if ($pct === 100): ?>✓<?php endif; ?>
                                </span>
                            </div>
                        <?php else: ?>
                            <p class="projeto-sem-tarefas">Sem tarefas ainda</p>
                        <?php endif; ?>

                        <div class="projeto-actions">
                            <a href="tarefa.php?acao=ver&projeto_id=<?= $p['id'] ?>" class="btn btn-primary">Abrir</a>
                            <a href="projeto.php?acao=editar&id=<?= $p['id'] ?>" class="btn btn-ghost">Editar</a>
                            <form method="POST" action="projeto.php?acao=excluir" style="display:inline"
                                  onsubmit="return confirm('Excluir «<?= e(addslashes($p['titulo'])) ?>» e todas as tarefas?')">
                                <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-danger">Excluir</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
