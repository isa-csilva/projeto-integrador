# Marco 1 — Planejamento e Interface Responsiva

- **Disciplina** Projeto e Implementação de Sistemas para Web 3
- **Projeto** Sistema de Gestão Escolar
- **Base da avaliação** [Versão entregue em Web 2](https://github.com/isa-csilva/projeto-integrador/tree/ac4e898)

O fluxo prioritário é encontrar e atualizar registros de alunos. A secretaria cadastra e mantém os dados. O perfil Consulta localiza registros em modo de leitura. A Administração também gerencia contas. O painel apresenta as ações disponíveis para cada perfil.

| Entregável | Material |
| --- | --- |
| Backlog e quadro de tarefas | [Histórias, critérios de aceite e quadro](backlog-e-quadro.md) |
| Avaliação heurística | [Relatório das dez heurísticas de Nielsen](avaliacao-heuristica.md) |
| Protótipo | Link compartilhável do Figma pendente. O gerador de frames está disponível no ambiente local da dupla. |
| Interface responsiva | [Views PHP/HTML](../../app/Views), [CSS](../../public/css/style.css) e [JavaScript](../../public/js/app.js) |
| Acessibilidade | [Critérios, resultados e capturas](acessibilidade.md) |
| Repositório | [isa-csilva/projeto-integrador](https://github.com/isa-csilva/projeto-integrador) |

## Demonstração

Configure PHP e MySQL seguindo as [instruções de execução do projeto](../../README.md). Entre com uma conta de Administração ou Secretaria e execute este roteiro com dados fictícios.

1. No Painel, abra **Consultar alunos**. Se houver registros, busque por parte do nome, pela matrícula ou pela turma. Limpe a busca e tente um termo sem correspondências.
2. Abra **Novo aluno** e tente enviar o formulário incompleto. Corrija os campos e confirme a mensagem de sucesso na lista.
3. Abra **Editar**, altere a turma e salve. Em **Excluir**, confira o nome, a matrícula, o e-mail e a turma antes de cancelar ou confirmar.
4. Repita a consulta em uma janela de 390 px usando o teclado. Com o perfil Consulta, confira o acesso de leitura.

## Pendências para a entrega

- Gerar os frames em um arquivo no Figma Desktop e registrar o link compartilhável nesta página. O gerador foi preparado localmente.
- Registrar a devolutiva de usuários reais assim que a dupla realizar as sessões planejadas no [backlog](backlog-e-quadro.md#validação-com-usuários).
- Publicar as alterações do Marco 1 no mesmo repositório para que o professor as veja junto às entregas de Web 2.
