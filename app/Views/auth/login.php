<?php
$errors = isset($errors) && is_array($errors) ? $errors : array();
$old = isset($old) && is_array($old) ? $old : array();
$formError = isset($formError) ? $formError : null;
$flash = isset($flash) && is_array($flash) ? $flash : null;
$flashType = $flash && isset($flash['type']) && $flash['type'] === 'success'
    ? 'success'
    : 'error';
?>

<section class="panel auth-panel" aria-labelledby="login-heading">
    <div class="page-header">
        <h1 id="login-heading">Entrar</h1>
        <p>Acesse o sistema com seu e-mail e sua senha.</p>
    </div>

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

    <?php if (!empty($formError)): ?>
        <div class="alert alert-error" role="alert" tabindex="-1" data-focus-feedback>
            <?= e($formError) ?>
        </div>
    <?php endif; ?>

    <form class="form" action="<?= e(url('/login')) ?>" method="post" data-validate>
        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">

        <div class="form-field">
            <label for="email">E-mail</label>
            <input
                id="email"
                name="email"
                type="email"
                value="<?= e($old['email'] ?? '') ?>"
                autocomplete="username"
                inputmode="email"
                maxlength="150"
                required
                aria-describedby="login-email-error"
                <?php if (isset($errors['email'])): ?>aria-invalid="true"<?php endif; ?>
            >
            <small id="login-email-error" class="form-error" data-field-error<?= isset($errors['email']) ? '' : ' hidden' ?>><?= e($errors['email'] ?? '') ?></small>
        </div>

        <div class="form-field">
            <label for="senha">Senha</label>
            <div class="password-field">
                <input
                    id="senha"
                    name="senha"
                    type="password"
                    autocomplete="current-password"
                    maxlength="255"
                    required
                    aria-describedby="senha-error"
                    <?php if (isset($errors['senha'])): ?>aria-invalid="true"<?php endif; ?>
                >
                <button type="button" class="button secondary" aria-controls="senha" data-password-toggle hidden>Mostrar senha</button>
            </div>
            <small id="senha-error" class="form-error" data-field-error<?= isset($errors['senha']) ? '' : ' hidden' ?>><?= e($errors['senha'] ?? '') ?></small>
        </div>

        <button class="button" type="submit">Entrar</button>
    </form>
</section>
