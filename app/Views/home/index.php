<section class="welcome-panel" aria-labelledby="welcome-title">
    <h1 id="welcome-title">Sistema de Gestão Escolar</h1>
    <p>Consulte e atualize os registros de alunos em um só lugar.</p>
    <a class="button" href="<?= e(url($authenticated ? '/dashboard' : '/login')) ?>">
        <?= $authenticated ? 'Abrir painel' : 'Entrar no sistema' ?>
    </a>
</section>
