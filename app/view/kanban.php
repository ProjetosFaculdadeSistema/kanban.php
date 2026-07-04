<?php
// ── Helpers de renderização ───────────────────────────────────────────────────
// (Definidos antes do HTML para evitar erros de "function not found")

function badgePrioridade(string $prioridade): string {
    $mapa = ['alta' => '🔴 Alta', 'media' => '🟡 Média', 'baixa' => '🟢 Baixa'];
    return '<span class="badge-prioridade prioridade-' . $prioridade . '">'
         . ($mapa[$prioridade] ?? $mapa['media'])
         . '</span>';
}

function badgePrazo(?string $prazo, string $status): string {
    if (!$prazo) return '';
    $atrasada = $prazo < date('Y-m-d') && $status !== 'concluido';
    $fmt      = date('d/m/Y', strtotime($prazo));
    $classe   = $atrasada ? 'badge-prazo atrasada' : 'badge-prazo';
    $icone    = $atrasada ? '⚠️' : '📅';
    return '<span class="' . $classe . '">' . $icone . ' ' . $fmt . '</span>';
}

function moverForm(int $id, int $projeto_id, string $status, string $label, string $classe): string {
    return '<form method="POST" action="tarefa.php?acao=mover&projeto_id=' . $projeto_id . '" style="display:inline">
        ' . csrfField() . '
        <input type="hidden" name="id"     value="' . $id     . '">
        <input type="hidden" name="status" value="' . $status . '">
        <button type="submit" class="' . $classe . '">' . $label . '</button>
    </form>';
}

function renderTarefa(array $t, int $projeto_id): string {
    $concluida  = $t['status'] === 'concluido';
    $prioridade = $t['prioridade'] ?? 'media';

    $html  = '<div class="tarefa-card" draggable="true"';
    $html .= ' data-id="'         . $t['id']       . '"';
    $html .= ' data-status="'     . $t['status']   . '"';
    $html .= ' data-prioridade="' . $prioridade     . '"';
    $html .= '>';

    // Badges
    $html .= '<div class="tarefa-badges">';
    $html .= badgePrioridade($prioridade);
    $html .= badgePrazo($t['prazo'] ?? null, $t['status']);
    $html .= '</div>';

    // Título
    $strikeStyle = $concluida ? ' style="text-decoration:line-through;opacity:.55"' : '';
    $html .= '<h4' . $strikeStyle . '>' . e($t['titulo']) . '</h4>';

    // Descrição
    if (!empty($t['descricao'])) {
        $html .= '<p>' . e($t['descricao']) . '</p>';
    }

    // Ações de movimentação
    $html .= '<div class="tarefa-actions">';
    if ($t['status'] === 'a_fazer') {
        $html .= moverForm($t['id'], $projeto_id, 'em_andamento', '→ Andamento', 'mover-andamento');
    } elseif ($t['status'] === 'em_andamento') {
        $html .= moverForm($t['id'], $projeto_id, 'a_fazer',   '← A Fazer',   'mover-a-fazer');
        $html .= moverForm($t['id'], $projeto_id, 'concluido', '→ Concluído', 'mover-concluido');
    } elseif ($t['status'] === 'concluido') {
        $html .= moverForm($t['id'], $projeto_id, 'em_andamento', '← Andamento', 'mover-andamento');
    }

    $html .= '<a href="tarefa.php?acao=editar&id=' . $t['id'] . '&projeto_id=' . $projeto_id . '">Editar</a>';

    // Excluir via POST
    $html .= '<form method="POST" action="tarefa.php?acao=excluir&projeto_id=' . $projeto_id . '" style="display:inline"
                   onsubmit="return confirm(\'Excluir esta tarefa?\')">';
    $html .= csrfField();
    $html .= '<input type="hidden" name="id" value="' . $t['id'] . '">';
    $html .= '<button type="submit" class="excluir">Excluir</button>';
    $html .= '</form>';

    $html .= '</div>'; // .tarefa-actions
    $html .= '</div>'; // .tarefa-card

    return $html;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($projeto['titulo']) ?> – Kanban.php</title>
    <link rel="stylesheet" href="../view/css/style.css">
</head>
<body>
    <?php require_once __DIR__ . '/_nav.php'; ?>

    <div class="container">
        <div class="breadcrumb">
            <a href="projeto.php">Projetos</a>
            <span>/</span>
            <span><?= e($projeto['titulo']) ?></span>
        </div>

        <div class="page-top">
            <div>
                <h1><?= e($projeto['titulo']) ?></h1>
                <?php if ($projeto['descricao']): ?>
                    <p class="page-subtitle"><?= e($projeto['descricao']) ?></p>
                <?php endif; ?>
            </div>
            <a href="tarefa.php?acao=nova&projeto_id=<?= $projeto['id'] ?>" class="btn btn-primary">+ Nova Tarefa</a>
        </div>

        <!-- ── Barra de filtros ───────────────────────────────────── -->
        <div class="kanban-filtros">
            <input type="search" id="busca-tarefa" class="filtro-input"
                   placeholder="🔍 Buscar tarefa..." autocomplete="off">
            <div class="filtro-prioridade">
                <button type="button" class="filtro-btn active" data-prioridade="">Todas</button>
                <button type="button" class="filtro-btn" data-prioridade="alta">🔴 Alta</button>
                <button type="button" class="filtro-btn" data-prioridade="media">🟡 Média</button>
                <button type="button" class="filtro-btn" data-prioridade="baixa">🟢 Baixa</button>
            </div>
        </div>

        <!-- ── Board ─────────────────────────────────────────────── -->
        <div class="kanban-board" id="kanban-board">

            <div class="kanban-col">
                <div class="col-header">
                    <span class="col-dot dot-a-fazer"></span>
                    A Fazer
                    <span class="col-count"><?= count($a_fazer) ?></span>
                </div>
                <div class="col-body" data-status="a_fazer">
                    <?php foreach ($a_fazer as $t): echo renderTarefa($t, $projeto['id']); endforeach; ?>
                    <?php if (empty($a_fazer)): ?>
                        <p class="col-empty">Nenhuma tarefa</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="kanban-col">
                <div class="col-header">
                    <span class="col-dot dot-andamento"></span>
                    Em Andamento
                    <span class="col-count"><?= count($em_andamento) ?></span>
                </div>
                <div class="col-body" data-status="em_andamento">
                    <?php foreach ($em_andamento as $t): echo renderTarefa($t, $projeto['id']); endforeach; ?>
                    <?php if (empty($em_andamento)): ?>
                        <p class="col-empty">Nenhuma tarefa</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="kanban-col">
                <div class="col-header">
                    <span class="col-dot dot-concluido"></span>
                    Concluído
                    <span class="col-count"><?= count($concluido) ?></span>
                </div>
                <div class="col-body" data-status="concluido">
                    <?php foreach ($concluido as $t): echo renderTarefa($t, $projeto['id']); endforeach; ?>
                    <?php if (empty($concluido)): ?>
                        <p class="col-empty">Nenhuma tarefa</p>
                    <?php endif; ?>
                </div>
            </div>

        </div><!-- .kanban-board -->
    </div><!-- .container -->

    <script>
    // ── Constantes ────────────────────────────────────────────────────────────
    const CSRF       = <?= json_encode(csrfToken()) ?>;
    const PROJETO_ID = <?= (int)$projeto['id'] ?>;

    // ── Filtros ───────────────────────────────────────────────────────────────
    const buscaInput  = document.getElementById('busca-tarefa');
    const filtrosBtns = document.querySelectorAll('.filtro-btn');
    let   filtroAtivo = '';

    if (buscaInput) {
        buscaInput.addEventListener('input', aplicarFiltro);
    }

    filtrosBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filtrosBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filtroAtivo = btn.dataset.prioridade;
            aplicarFiltro();
        });
    });

    function aplicarFiltro() {
        const busca = buscaInput ? buscaInput.value.toLowerCase().trim() : '';

        document.querySelectorAll('.tarefa-card').forEach(card => {
            const titulo    = card.querySelector('h4').textContent.toLowerCase();
            const desc      = card.querySelector('p')?.textContent.toLowerCase() ?? '';
            const prioridade = card.dataset.prioridade;

            const matchBusca     = !busca || titulo.includes(busca) || desc.includes(busca);
            const matchPrioridade = !filtroAtivo || prioridade === filtroAtivo;

            card.classList.toggle('card-oculto', !(matchBusca && matchPrioridade));
        });

        // Placeholder "sem resultados" por coluna
        document.querySelectorAll('.col-body').forEach(col => {
            const temVisivel = [...col.querySelectorAll('.tarefa-card')]
                .some(c => !c.classList.contains('card-oculto'));
            const hasFiltro = busca || filtroAtivo;

            let semResultado = col.querySelector('.filtro-empty');
            if (!temVisivel && hasFiltro) {
                if (!semResultado) {
                    semResultado = document.createElement('p');
                    semResultado.className = 'col-empty filtro-empty';
                    semResultado.textContent = 'Nenhuma tarefa encontrada';
                    col.prepend(semResultado);
                }
            } else if (semResultado) {
                semResultado.remove();
            }
        });
    }

    // ── Drag-and-Drop ─────────────────────────────────────────────────────────
    const board = document.getElementById('kanban-board');
    let dragCard = null;

    board.addEventListener('dragstart', e => {
        const card = e.target.closest('.tarefa-card');
        if (!card) return;
        dragCard = card;
        e.dataTransfer.effectAllowed = 'move';
        setTimeout(() => card.classList.add('dragging'), 0);
    });

    board.addEventListener('dragend', () => {
        dragCard?.classList.remove('dragging');
        board.querySelectorAll('.col-body').forEach(c => c.classList.remove('drag-over'));
        dragCard = null;
    });

    board.addEventListener('dragover', e => {
        e.preventDefault();
        const col = e.target.closest('.col-body');
        if (!col) return;
        board.querySelectorAll('.col-body').forEach(c => c.classList.remove('drag-over'));
        col.classList.add('drag-over');
    });

    board.addEventListener('dragleave', e => {
        const col = e.target.closest('.col-body');
        if (col && !col.contains(e.relatedTarget)) col.classList.remove('drag-over');
    });

    board.addEventListener('drop', e => {
        e.preventDefault();
        const col = e.target.closest('.col-body');
        if (!col || !dragCard) return;

        const novoStatus  = col.dataset.status;
        const tarefaId    = dragCard.dataset.id;
        const statusAtual = dragCard.dataset.status;

        col.classList.remove('drag-over');

        // Descobre o card abaixo do cursor para inserção correta
        const abaixo = getCardAbaixo(col, e.clientY);
        if (abaixo) col.insertBefore(dragCard, abaixo);
        else {
            const placeholder = col.querySelector('.col-empty:not(.filtro-empty)');
            placeholder ? col.insertBefore(dragCard, placeholder) : col.appendChild(dragCard);
        }

        // Remove placeholder "Nenhuma tarefa" se a coluna recebeu um card
        col.querySelectorAll('.col-empty:not(.filtro-empty)').forEach(el => el.remove());

        dragCard.dataset.status = novoStatus;
        atualizarContadores();

        // Estilo de riscado para concluídas
        const titulo = dragCard.querySelector('h4');
        titulo.style.textDecoration = novoStatus === 'concluido' ? 'line-through' : '';
        titulo.style.opacity        = novoStatus === 'concluido' ? '0.55' : '';

        if (novoStatus === statusAtual) {
            // Reordenar dentro da mesma coluna
            const ids = [...col.querySelectorAll('.tarefa-card')].map(c => c.dataset.id);
            ajaxPost(`tarefa.php?acao=reordenar&projeto_id=${PROJETO_ID}`,
                ids.map((id, i) => `ordem[${i}]=${id}`).join('&'));
        } else {
            // Mover para outra coluna
            ajaxPost(`tarefa.php?acao=mover&projeto_id=${PROJETO_ID}`,
                `id=${tarefaId}&status=${novoStatus}`);
        }
    });

    function getCardAbaixo(col, y) {
        return [...col.querySelectorAll('.tarefa-card:not(.dragging)')]
            .find(card => {
                const { top, height } = card.getBoundingClientRect();
                return y < top + height / 2;
            }) ?? null;
    }

    function atualizarContadores() {
        document.querySelectorAll('.kanban-col').forEach(col => {
            const count = col.querySelectorAll('.tarefa-card').length;
            col.querySelector('.col-count').textContent = count;

            const body = col.querySelector('.col-body');
            if (count === 0 && !body.querySelector('.col-empty')) {
                const p = document.createElement('p');
                p.className   = 'col-empty';
                p.textContent = 'Nenhuma tarefa';
                body.appendChild(p);
            }
        });
    }

    function ajaxPost(url, body) {
        fetch(url, {
            method:  'POST',
            headers: {
                'Content-Type':     'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: `csrf_token=${CSRF}&${body}`,
        });
    }
    </script>
</body>
</html>
