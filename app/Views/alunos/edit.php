<?php
$alunoId = isset($aluno['id']) ? (int) $aluno['id'] : 0;
$formAction = url('/alunos/' . $alunoId . '/atualizar');
$formHeading = 'Formulário de edição de aluno';
$submitLabel = 'Salvar alterações';
$cancelUrl = url('/alunos');
?>

<section class="page-header">
    <a class="back-link" href="<?= e($cancelUrl) ?>">← Voltar para alunos</a>
    <h1>Editar aluno</h1>
    <p>Atualize o cadastro de <?= e($aluno['nome'] ?? 'aluno') ?>. Todos os campos são obrigatórios.</p>
</section>

<?php require VIEW_PATH . '/alunos/_form.php'; ?>
