<?php
$usuarios = isset($usuarios) && is_array($usuarios) ? $usuarios : array();
$flash = isset($flash) && is_array($flash) ? $flash : null;
$flashType = $flash && isset($flash['type']) && $flash['type'] === 'error' ? 'error' : 'success';
$loadError = isset($loadError) ? $loadError : null;
?>

<section class="page-header page-header-actions">
    <div>
        <h1>Usuários</h1>
        <p>Consulte as contas e seus perfis de acesso.</p>
    </div>
    <a class="button" href="<?= e(url('/usuarios/criar')) ?>">Novo usuário</a>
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

<section class="panel" aria-labelledby="usuarios-heading">
    <h2 id="usuarios-heading">Contas cadastradas</h2>

    <?php if (!empty($loadError)): ?>
        <p class="alert alert-error" role="alert">
            Não foi possível carregar os usuários. <a href="<?= e(url('/usuarios')) ?>">Tentar novamente</a>
        </p>
    <?php elseif (empty($usuarios)): ?>
        <p class="empty-state">Nenhum usuário cadastrado.</p>
    <?php else: ?>
        <table role="table" aria-labelledby="usuarios-heading">
            <thead role="rowgroup">
                <tr role="row">
                    <th role="columnheader" scope="col">Nome</th>
                    <th role="columnheader" scope="col">E-mail</th>
                    <th role="columnheader" scope="col">Perfil</th>
                    <th role="columnheader" scope="col">Status</th>
                </tr>
            </thead>
            <tbody role="rowgroup">
                <?php foreach ($usuarios as $usuario): ?>
                    <tr role="row">
                        <td role="cell" class="record-name"><span class="cell-label" aria-hidden="true">Nome</span><strong><?= e($usuario['nome'] ?? '') ?></strong></td>
                        <td role="cell"><span class="cell-label" aria-hidden="true">E-mail</span><span><?= e($usuario['email'] ?? '') ?></span></td>
                        <td role="cell"><span class="cell-label" aria-hidden="true">Perfil</span><span><?= e($usuario['perfil_label'] ?? '') ?></span></td>
                        <td role="cell"><span class="cell-label" aria-hidden="true">Status</span><span><?= e($usuario['status_label'] ?? '') ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
