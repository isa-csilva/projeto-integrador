# Backlog e quadro de tarefas

## Objetivo do módulo

Permitir que a secretaria consulte e atualize registros de alunos pelo celular e pelo computador com navegação direta e retorno claro em cada operação. O backlog foi priorizado pelas barreiras identificadas na [avaliação heurística da versão de Web 2](avaliacao-heuristica.md). Os resultados das sessões com usuários poderão mudar a prioridade.

| ID | Semana | Prioridade | História ou tarefa | Critério de aceite |
| --- | --- | --- | --- | --- |
| M1-01 | 1 | Alta | Mapear perfis, tarefas e pontos de atrito da versão de Web 2 | Relatório com as dez heurísticas, evidência e gravidade dos problemas. |
| M1-02 | 2 | Alta | Como pessoa da secretaria, quero acessar os alunos diretamente do painel | Painel com ações de consulta e cadastro para Secretaria e Administração. Consulta tem acesso à listagem. Módulos em desenvolvimento ficam identificados. |
| M1-03 | 2–3 | Alta | Prototipar login, painel e fluxo de alunos em computador e celular | Frames editáveis com ligações de navegação e estados de busca, erro, recuperação e sucesso. |
| M1-04 | 3–4 | Alta | Como pessoa da secretaria ou de consulta, quero encontrar um registro pelo nome, matrícula ou turma | O filtro encontra termos sem distinção de maiúsculas ou acentos, indica a quantidade de resultados e pode ser limpo. |
| M1-05 | 4 | Alta | Como pessoa da secretaria, quero corrigir dados antes de salvar | Erros aparecem em português ao lado dos campos e o foco vai para o primeiro campo inválido. O PHP retorna duplicidades e preserva os demais dados. |
| M1-06 | 4 | Alta | Como pessoa da secretaria, quero identificar o registro antes de excluir | A confirmação mostra nome, e-mail, matrícula e turma, oferece cancelamento e informa o resultado após confirmar. |
| M1-07 | 3–5 | Alta | Como pessoa que usa teclado ou tela pequena, quero concluir as mesmas tarefas | A interface se adapta a 320 px sem rolagem horizontal e oferece foco visível, link de salto, rótulos e mensagens associados aos controles. |
| M1-08 | 5 | Média | Verificar o fluxo no ambiente local | Executar login, consulta, cadastro, duplicidade, edição, cancelamento, exclusão e acesso por perfil. Registrar as evidências. |
| M1-09 | 5 | Alta | Compartilhar o protótipo com a turma | Abrir o arquivo gerado no Figma, percorrer os cenários e inserir o link com acesso de visualização na entrega. |
| M1-10 | 1–5 | Alta | Validar as prioridades com usuários | Registrar pelo menos duas sessões com tarefas, dificuldades observadas e decisões sobre o backlog. |
| M1-11 | 5 | Alta | Disponibilizar a entrega no repositório da disciplina | A versão do Marco 1 e a documentação estão acessíveis no GitHub indicado. |

## Quadro de tarefas

| A fazer | Em andamento | Concluído localmente |
| --- | --- | --- |
| M1-10 · Sessões com usuários | M1-03 · Gerador preparado, importação e apresentação pendentes | M1-01 · Avaliação da versão de Web 2 |
| M1-11 · Publicação no GitHub | M1-09 · Instruções preparadas, link do Figma pendente | M1-02 · Painel e navegação por perfil |
| | | M1-04 · Busca de alunos |
| | | M1-05 · Validação e retorno dos formulários |
| | | M1-06 · Confirmação de exclusão |
| | | M1-07 · Adaptação a telas pequenas e navegação por teclado |
| | | M1-08 · Verificação local e evidências |

## Validação com usuários

Convide duas pessoas com rotinas próximas às da secretaria ou que consultem cadastros. Use contas de teste e registros fictícios. Peça que cada pessoa encontre um aluno, cadastre outro e depois localize a opção para corrigir a turma. Inclua um envio com erro e uma exclusão que possa ser cancelada. Observe quais caminhos ela escolhe, onde pede ajuda e se consegue explicar o que aconteceu depois de enviar o formulário.

| Sessão | Perfil e dispositivo | Tarefa | Resultado | Dificuldade observada | Decisão no backlog |
| --- | --- | --- | --- | --- | --- |
| U1 | A preencher | | | | |
| U2 | A preencher | | | | |

Para cada tarefa, registre se foi concluída sem ajuda, com ajuda ou interrompida. Cruze os resultados com os IDs do backlog e atualize o quadro quando a dupla tomar uma decisão.
