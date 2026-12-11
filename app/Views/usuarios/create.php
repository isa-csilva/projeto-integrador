<?php
$errors = isset($errors) && is_array($errors) ? $errors : array();
$old = isset($old) && is_array($old) ? $old : array();
$formError = isset($formError) ? $formError : null;
$perfis = isset($perfis) && is_array($perfis) ? $perfis : array();
?>

<section class="page-header">
    <a class="back-link" href="<?= e(url('/usuarios')) ?>">← Voltar para usuários</a>
    <h1>Novo usuário</h1>
    <p>Todos os campos são obrigatórios. Escolha o perfil de acordo com a função da pessoa.</p>
</section>

<section class="panel" aria-labelledby="usuario-form-heading">
    <h2 id="usuario-form-heading" class="sr-only">Formulário de cadastro de usuário</h2>

    <?php if (!empty($formError)): ?>
        <div class="alert alert-error" role="alert" tabindex="-1" data-focus-feedback><?= e($formError) ?></div>
    <?php endif; ?>

    <form class="form grid" action="<?= e(url('/usuarios/salvar')) ?>" method="post" data-validate>
        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">

        <div class="form-field">
            <label for="nome">Nome completo</label>
            <input
                id="nome"
                name="nome"
                type="text"
                value="<?= e($old['nome'] ?? '') ?>"
                autocomplete="name"
                maxlength="120"
                required
                aria-describedby="usuario-nome-error"
                <?php if (isset($errors['nome'])): ?>aria-invalid="true"<?php endif; ?>
            >
            <small id="usuario-nome-error" class="form-error" data-field-error<?= isset($errors['nome']) ? '' : ' hidden' ?>><?= e($errors['nome'] ?? '') ?></small>
        </div>

        <div class="form-field">
            <label for="email">E-mail</label>
            <input
                id="email"
                name="email"
                type="email"
                value="<?= e($old['email'] ?? '') ?>"
                autocomplete="email"
                inputmode="email"
                maxlength="150"
                required
                aria-describedby="usuario-email-error"
                <?php if (isset($errors['email'])): ?>aria-invalid="true"<?php endif; ?>
            >
            <small id="usuario-email-error" class="form-error" data-field-error<?= isset($errors['email']) ? '' : ' hidden' ?>><?= e($errors['email'] ?? '') ?></small>
        </div>

        <div class="form-field">
            <label for="senha">Senha inicial</label>
            <input
                id="senha"
                name="senha"
                type="password"
                autocomplete="new-password"
                minlength="8"
                maxlength="72"
                required
                aria-describedby="usuario-senha-help usuario-senha-error"
                <?php if (isset($errors['senha'])): ?>aria-invalid="true"<?php endif; ?>
            >
            <small id="usuario-senha-help">Use pelo menos 8 caracteres.</small>
            <small id="usuario-senha-error" class="form-error" data-field-error<?= isset($errors['senha']) ? '' : ' hidden' ?>><?= e($errors['senha'] ?? '') ?></small>
        </div>

        <div class="form-field">
            <label for="perfil">Perfil de acesso</label>
            <select
                id="perfil"
                name="perfil"
                required
                aria-describedby="usuario-perfil-help usuario-perfil-error"
                <?php if (isset($errors['perfil'])): ?>aria-invalid="true"<?php endif; ?>
            >
                <?php foreach ($perfis as $value => $label): ?>
                    <option
                        value="<?= e($value) ?>"
                        <?php if (($old['perfil'] ?? '') === $value): ?>selected<?php endif; ?>
                    ><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <small id="usuario-perfil-help">Administrador gerencia alunos e contas. Secretaria gerencia alunos. Consulta tem acesso de leitura.</small>
            <small id="usuario-perfil-error" class="form-error" data-field-error<?= isset($errors['perfil']) ? '' : ' hidden' ?>><?= e($errors['perfil'] ?? '') ?></small>
        </div>

        <div class="form-actions full-row">
            <a class="button secondary" href="<?= e(url('/usuarios')) ?>">Cancelar</a>
            <button class="button" type="submit">Cadastrar usuário</button>
        </div>
    </form>
</section>
