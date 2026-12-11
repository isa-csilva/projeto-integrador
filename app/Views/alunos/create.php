<?php
$formAction = url('/alunos/salvar');
$formHeading = 'Formulário de cadastro de aluno';
$submitLabel = 'Cadastrar aluno';
$cancelUrl = url('/alunos');
?>

<section class="page-header">
    <a class="back-link" href="<?= e($cancelUrl) ?>">← Voltar para alunos</a>
    <h1>Novo aluno</h1>
    <p>Todos os campos são obrigatórios. Use um e-mail e uma matrícula únicos.</p>
</section>

<?php require VIEW_PATH . '/alunos/_form.php'; ?>
