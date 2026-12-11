<?php
$authFlash = isset($authFlash) && is_array($authFlash) ? $authFlash : null;
$authFlashType = $authFlash && ($authFlash['type'] ?? '') === 'success' ? 'success' : 'error';
$otherModules = array(
    '/professores' => 'Professores',
    '/turmas' => 'Turmas',
    '/disciplinas' => 'Disciplinas',
    '/matriculas' => 'Matrículas'
);
?>

<section class="page-header">
    <h1>Painel</h1>
    <p>Olá, <?= e($usuario['nome'] ?? '') ?>. O que você precisa fazer hoje?</p>
</section>

<?php if ($authFlash && !empty($authFlash['message'])): ?>
    <div class="alert alert-<?= e($authFlashType) ?>" role="<?= $authFlashType === 'error' ? 'alert' : 'status' ?>" tabindex="-1" data-focus-feedback>
        <?= e($authFlash['message']) ?>
    </div>
<?php endif; ?>

<div class="module-grid">
    <section class="panel module-primary" aria-labelledby="alunos-heading">
        <h2 id="alunos-heading">Alunos</h2>
        <p><?= $canManageStudents ? 'Encontre registros, cadastre alunos e atualize seus dados.' : 'Consulte os registros de alunos cadastrados.' ?></p>
        <div class="form-actions align-start">
            <a class="button" href="<?= e(url('/alunos')) ?>">Consultar alunos</a>
            <?php if ($canManageStudents): ?>
                <a class="button secondary" href="<?= e(url('/alunos/criar')) ?>">Novo aluno</a>
            <?php endif; ?>
        </div>
    </section>

    <?php if ($canManageUsers): ?>
        <section class="panel" aria-labelledby="usuarios-heading">
            <h2 id="usuarios-heading">Usuários</h2>
            <p>Gerencie contas e perfis de acesso.</p>
            <a class="button secondary" href="<?= e(url('/usuarios')) ?>">Ver usuários</a>
        </section>
    <?php endif; ?>
</div>

<details class="panel other-modules">
    <summary>Módulos em desenvolvimento</summary>
    <ul>
        <?php foreach ($otherModules as $path => $label): ?>
            <li><a href="<?= e(url($path)) ?>"><?= e($label) ?></a></li>
        <?php endforeach; ?>
    </ul>
</details>
