<nav>
    <a href="projeto.php" class="logo">Kanban.php</a>
    <div class="nav-right">
        <a href="perfil.php" class="nav-user" title="Meu perfil">
            <span class="nav-avatar"><?= strtoupper(mb_substr($_SESSION['usuario_nome'], 0, 1)) ?></span>
            <?= e($_SESSION['usuario_nome']) ?>
        </a>
        <a href="auth.php?acao=logout" class="nav-sair">Sair</a>
    </div>
</nav>
