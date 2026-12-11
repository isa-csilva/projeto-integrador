<?php
$errors = isset($errors) && is_array($errors) ? $errors : array();
$old = isset($old) && is_array($old) ? $old : array();
$formError = isset($formError) ? $formError : null;
$formAction = isset($formAction) ? $formAction : url('/alunos');
$formHeading = isset($formHeading) ? $formHeading : 'Formulário de aluno';
$submitLabel = isset($submitLabel) ? $submitLabel : 'Salvar';
$cancelUrl = isset($cancelUrl) ? $cancelUrl : url('/alunos');
?>

<section class="panel" aria-labelledby="form-heading">
    <h2 id="form-heading" class="sr-only"><?= e($formHeading) ?></h2>

    <?php if (!empty($formError)): ?>
        <div class="alert alert-error" role="alert" tabindex="-1" data-focus-feedback>
            <?= e($formError) ?>
        </div>
    <?php endif; ?>

    <form class="form grid" action="<?= e($formAction) ?>" method="post" data-validate>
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
                aria-describedby="nome-error"
                <?php if (isset($errors['nome'])): ?>aria-invalid="true"<?php endif; ?>
            >
            <small id="nome-error" class="form-error" data-field-error<?= isset($errors['nome']) ? '' : ' hidden' ?>><?= e($errors['nome'] ?? '') ?></small>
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
                aria-describedby="email-error"
                <?php if (isset($errors['email'])): ?>aria-invalid="true"<?php endif; ?>
            >
            <small id="email-error" class="form-error" data-field-error<?= isset($errors['email']) ? '' : ' hidden' ?>><?= e($errors['email'] ?? '') ?></small>
        </div>

        <div class="form-field">
            <label for="matricula">Matrícula</label>
            <input
                id="matricula"
                name="matricula"
                type="text"
                value="<?= e($old['matricula'] ?? '') ?>"
                autocomplete="off"
                maxlength="30"
                required
                aria-describedby="matricula-error"
                <?php if (isset($errors['matricula'])): ?>aria-invalid="true"<?php endif; ?>
            >
            <small id="matricula-error" class="form-error" data-field-error<?= isset($errors['matricula']) ? '' : ' hidden' ?>><?= e($errors['matricula'] ?? '') ?></small>
        </div>

        <div class="form-field">
            <label for="turma">Turma</label>
            <input
                id="turma"
                name="turma"
                type="text"
                value="<?= e($old['turma'] ?? '') ?>"
                autocomplete="off"
                maxlength="50"
                required
                aria-describedby="turma-error"
                <?php if (isset($errors['turma'])): ?>aria-invalid="true"<?php endif; ?>
            >
            <small id="turma-error" class="form-error" data-field-error<?= isset($errors['turma']) ? '' : ' hidden' ?>><?= e($errors['turma'] ?? '') ?></small>
        </div>

        <div class="form-actions full-row">
            <a class="button secondary" href="<?= e($cancelUrl) ?>">Cancelar</a>
            <button class="button" type="submit"><?= e($submitLabel) ?></button>
        </div>
    </form>
</section>
