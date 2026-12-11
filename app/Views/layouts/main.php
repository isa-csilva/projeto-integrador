<?php
$navigation = array();

if ($layoutAuthUser !== null) {
    $navigation[] = array('path' => '/dashboard', 'label' => 'Painel');
    $navigation[] = array('path' => '/alunos', 'label' => 'Alunos');

    if ($layoutCanManageUsers) {
        $navigation[] = array('path' => '/usuarios', 'label' => 'Usuários');
    }
} else {
    $navigation[] = array('path' => '/login', 'label' => 'Entrar');
}

$currentPath = rtrim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if (!empty($title)): ?><?= e($title) ?> | <?php endif; ?>Gestão Escolar</title>
    <link rel="stylesheet" href="<?= e(url('/css/style.css')) ?>">
</head>
<body>
    <a class="skip-link" href="#conteudo-principal">Ir para o conteúdo principal</a>

    <header class="topbar">
        <div class="topbar-inner<?= $layoutAuthUser !== null ? ' signed-in' : '' ?>">
            <a class="brand" href="<?= e(url('/')) ?>">
                <span class="brand-mark" aria-hidden="true"></span>
                Gestão Escolar
            </a>
            <nav class="nav" aria-label="Menu principal">
                <?php foreach ($navigation as $item): ?>
                    <?php
                    $active = isActive($item['path']) === 'active';
                    $href = url($item['path']);
                    $exact = $currentPath === rtrim($href, '/');
                    ?>
                    <a
                        class="<?= $active ? 'active' : '' ?>"
                        href="<?= e($href) ?>"
                        <?php if ($active): ?>aria-current="<?= $exact ? 'page' : 'location' ?>"<?php endif; ?>
                    ><?= e($item['label']) ?></a>
                <?php endforeach; ?>
            </nav>

            <?php if ($layoutAuthUser !== null): ?>
                <div class="session-controls">
                    <span class="session-profile"><?= e($layoutAuthProfileLabel) ?></span>
                    <form class="logout-form" action="<?= e(url('/logout')) ?>" method="post">
                        <input type="hidden" name="_token" value="<?= e(csrfToken()) ?>">
                        <button class="nav-button" type="submit">Sair</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <main id="conteudo-principal" class="page" tabindex="-1">
        <?php require $viewFile; ?>
    </main>

    <script src="<?= e(url('/js/app.js')) ?>" defer></script>
</body>
</html>
