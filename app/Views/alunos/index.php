<?php
$flash = isset($flash) && is_array($flash) ? $flash : null;
$flashType = $flash && isset($flash['type']) && $flash['type'] === 'error' ? 'error' : 'success';
$loadError = isset($loadError) ? $loadError : null;
$canManage = !empty($canManage);
?>

<section class="page-header page-header-actions">
    <div>
        <h1>Alunos</h1>
        <p><?= $canManage ? 'Consulte e atualize os registros de alunos.' : 'Seu perfil tem acesso de consulta aos registros.' ?></p>
    </div>
    <?php if ($canManage): ?>
        <a class="button" href="<?= e(url('/alunos/criar')) ?>">Novo aluno</a>
    <?php endif; ?>
</section>

<?php if ($flash && !empty($flash['message'])): ?>
    <div
        class="alert alert-<?= e($flashType) ?>"
        role="<?= $flashType === 'error' ? 'alert' : 'status' ?>"
        tabindex="-1"
        data-focus-feedback
    >
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<section class="panel" aria-labelledby="alunos-heading">
    <h2 id="alunos-heading">Alunos cadastrados</h2>

    <?php if (!empty($loadError)): ?>
        <p class="alert alert-error" role="alert">
            Não foi possível carregar os alunos. <a href="<?= e(url('/alunos')) ?>">Tentar novamente</a>
        </p>
    <?php elseif (empty($alunos)): ?>
        <p class="empty-state">Nenhum aluno cadastrado.</p>
    <?php else: ?>
        <div class="filter-bar" role="search" aria-label="Busca de alunos" data-student-filter hidden>
            <div class="form-field">
                <label for="busca-alunos">Buscar alunos</label>
                <input type="search" id="busca-alunos" placeholder="Nome, matrícula ou turma" autocomplete="off" aria-controls="tabela-alunos">
            </div>
            <button class="button secondary" type="button" data-clear-search hidden>Limpar busca</button>
        </div>
        <p class="result-count" role="status" data-student-count>
            <?= count($alunos) === 1 ? '1 aluno cadastrado' : count($alunos) . ' alunos cadastrados' ?>
        </p>
        <p class="empty-state" data-no-students hidden>Nenhum aluno encontrado. Tente outro nome, matrícula ou turma.</p>
        <table id="tabela-alunos" role="table" aria-labelledby="alunos-heading">
            <thead role="rowgroup">
                <tr role="row">
                    <th role="columnheader" scope="col">Nome</th>
                    <th role="columnheader" scope="col">Matrícula</th>
                    <th role="columnheader" scope="col">E-mail</th>
                    <th role="columnheader" scope="col">Turma</th>
                    <?php if ($canManage): ?><th role="columnheader" scope="col">Ações</th><?php endif; ?>
                </tr>
            </thead>
            <tbody role="rowgroup">
                <?php foreach ($alunos as $aluno): ?>
                    <?php $alunoId = (int) $aluno['id']; ?>
                    <tr role="row">
                        <td role="cell" class="record-name"><span class="cell-label" aria-hidden="true">Nome</span><strong data-search-value><?= e($aluno['nome'] ?? '') ?></strong></td>
                        <td role="cell"><span class="cell-label" aria-hidden="true">Matrícula</span><span data-search-value><?= e($aluno['matricula'] ?? '') ?></span></td>
                        <td role="cell"><span class="cell-label" aria-hidden="true">E-mail</span><span><?= e($aluno['email'] ?? '') ?></span></td>
                        <td role="cell"><span class="cell-label" aria-hidden="true">Turma</span><span data-search-value><?= e($aluno['turma'] ?? '') ?></span></td>
                        <?php if ($canManage): ?>
                            <td role="cell" class="record-actions">
                                <div class="table-actions">
                                    <a
                                        class="button secondary"
                                        href="<?= e(url('/alunos/' . $alunoId . '/editar')) ?>"
                                        aria-label="Editar aluno <?= e($aluno['nome'] ?? '') ?>"
                                    >Editar</a>
                                    <a
                                        class="button subtle-danger"
                                        href="<?= e(url('/alunos/' . $alunoId . '/excluir')) ?>"
                                        aria-label="Excluir aluno <?= e($aluno['nome'] ?? '') ?>"
                                    >Excluir</a>
                                </div>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
