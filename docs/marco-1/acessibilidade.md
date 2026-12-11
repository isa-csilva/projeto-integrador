# Acessibilidade e verificação da interface

A verificação usou páginas renderizadas pelo PHP 8.2 no Chrome com um banco MariaDB temporário e dados fictícios. O escopo abrange os critérios abaixo e o fluxo principal de alunos. A validação em leitores de tela e dispositivos físicos segue pendente. [Referência WCAG 2.2 do W3C](https://www.w3.org/WAI/WCAG22/quickref/)

| Critério | Implementação | Evidência |
| --- | --- | --- |
| 1.3.1 Informações e relações | Rótulos vinculados aos campos, cabeçalhos para as colunas das listagens e estrutura de tabela preservada no celular. | A árvore de acessibilidade do Chrome manteve tabela, linhas, cabeçalhos, células, campo de busca e região de status a 390 px. |
| 1.4.3 Contraste mínimo e 1.4.11 Contraste não textual | Texto com cores de contraste calculado, campos com borda visível e foco com contorno próprio. | As combinações verificadas constam abaixo. |
| 1.4.10 Refluxo | As listagens em tabela se reorganizam em cartões. Menu, ações e campos quebram linha conforme o espaço disponível. | Foram feitas 50 verificações de largura, abrangendo dez rotas e cinco larguras de viewport. Nenhuma apresentou rolagem horizontal. |
| 2.1.1 Teclado, 2.4.1 Ignorar blocos e 2.4.7 Foco visível | Link de salto, controles nativos e contorno visível em links, botões, campos, seletores e elementos interativos. | Tab levou ao link de salto na tela de login. Enter transferiu o foco para o conteúdo principal. |
| 2.5.8 Tamanho do alvo | Botões e abas de navegação têm pelo menos 44 px de altura. | Medidas definidas em [style.css](../../public/css/style.css). |
| 3.3.1 Identificação de erros e 3.3.2 Rótulos ou instruções | Mensagens em texto junto aos campos, associação por `aria-describedby`, estado inválido por `aria-invalid` e instruções no contexto. | O formulário destacou os campos inválidos e focou o primeiro erro. A correção removeu o erro visual. Respostas do PHP identificaram campos faltantes e duplicados. |
| 4.1.3 Mensagens de status | A contagem de resultados usa `role="status"`. O retorno do cadastro, edição e exclusão recebe foco após o redirecionamento. | A busca atualizou a contagem e apresentou o estado sem resultados. Os três retornos foram verificados no Chrome. |

## Contraste calculado

| Combinação | Razão |
| --- | ---: |
| Texto principal sobre branco | 14,63:1 |
| Texto branco sobre botão principal | 7,39:1 |
| Texto secundário sobre o fundo da página | 5,80:1 |
| Borda de campo sobre branco | 3,33:1 |
| Foco azul sobre branco | 6,71:1 |
| Foco azul sobre o fundo da página | 6,23:1 |
| Mensagem de erro sobre fundo vermelho-claro | 6,66:1 |
| Mensagem de sucesso sobre fundo verde-claro | 6,95:1 |

Os valores usam a fórmula de luminância relativa da WCAG. O mínimo para texto comum é 4,5:1. Para componentes de interface e estados visuais abrangidos pelo critério de contraste não textual, o mínimo é 3:1 em relação às cores adjacentes. [WCAG 2.2](https://www.w3.org/TR/WCAG22/)

## Cenários verificados

- **Login e sessão.** Acesso com conta ativa, alternância da visibilidade da senha e encerramento da sessão.
- **Cadastro de alunos.** Estado vazio, erros antes do envio, erro obrigatório no PHP quando o envio contorna a validação do navegador, duplicidade com preservação dos dados e mensagem de sucesso.
- **Consulta.** Busca com múltiplos termos e sem acento, estado sem resultados, limpeza com retorno de foco ao campo e visualização com JavaScript desativado.
- **Edição e exclusão.** Alteração da turma, cancelamento da exclusão e remoção confirmada.
- **Perfis.** Criação de conta de Consulta pelo administrador. A nova conta visualizou a listagem e recebeu acesso negado nas rotas de cadastro de alunos e gerenciamento de contas.
- **Larguras.** 320, 390, 768, 1.024 e 1.440 px nas rotas de início, painel, lista, novo aluno, edição, exclusão, usuários, novo usuário, professores e página 404.

## Capturas

| Desktop | Celular |
| --- | --- |
| [Listagem a 1.440 px](evidencias/alunos-desktop.png) | [Listagem a 390 px](evidencias/alunos-mobile.png) |
| | [Cadastro com erros a 390 px](evidencias/cadastro-mobile-erros.png) |
