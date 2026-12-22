<h1 align="center">Gestão de salas em instituições de ensino</h1>

<p align="center">
  <strong>UNIVASF · Projeto e Implementação de Sistemas para Web 3</strong><br>
  Análise e Desenvolvimento de Sistemas Web · Juazeiro, BA
</p>

<p align="center">
  <a href="https://github.com/users/ferreiramateusalencar/projects/12"><strong>Project #12</strong></a> ·
  <a href="https://github.com/users/ferreiramateusalencar/projects/12/views/1">Backlog</a> ·
  <a href="https://github.com/users/ferreiramateusalencar/projects/12/views/2">Kanban</a> ·
  <a href="https://www.figma.com/proto/GCHUdZntOKqZLqD1Gyp8GT/Gest%C3%A3o-Escolar---Projeto-e-Implementa%C3%A7%C3%A3o-de-Sistemas-para-Web-III?node-id=2-3&amp;t=58MoRuvVINum1EK0-1&amp;scaling=min-zoom&amp;content-scaling=fixed&amp;page-id=2%3A2&amp;starting-point-node-id=2%3A3&amp;show-proto-sidebar=1">Protótipo no Figma</a> ·
  <a href="#executar-localmente">Executar localmente</a>
</p>

<p align="center">
  <img alt="HTML5" src="https://img.shields.io/badge/HTML5-E34F26?logo=html5&amp;logoColor=white">
  <img alt="CSS" src="https://img.shields.io/badge/CSS-1572B6?logo=css&amp;logoColor=white">
  <img alt="JavaScript" src="https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&amp;logoColor=black">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-777BB4?logo=php&amp;logoColor=white">
  <img alt="MySQL com PDO" src="https://img.shields.io/badge/MySQL-PDO-0F766E?logo=mysql&amp;logoColor=white">
  <a href="LICENSE"><img alt="Licença MIT" src="https://img.shields.io/badge/Licen%C3%A7a-MIT-334155"></a>
</p>

**A Sala 12 está livre às 10h?** Para responder, a secretaria precisa saber quando termina a aula atual e se outra turma já reservou o horário seguinte. O projeto propõe reunir a grade letiva e as reservas avulsas no mesmo painel para evitar conflitos.

> [!NOTE]
> **O que já funciona na branch `master`**
>
> A versão disponível permite entrar no sistema, gerenciar alunos e administrar contas. A equipe está adaptando essa base para a gestão de salas. O painel de ocupação, as reservas e a programação recorrente estão no [planejamento](https://github.com/users/ferreiramateusalencar/projects/12/views/2).

## Entrega Parcial 1 — Planejamento e Interface Responsiva

| Material | Onde consultar | Escopo |
| --- | --- | --- |
| Planejamento | [GitHub Project #12](https://github.com/users/ferreiramateusalencar/projects/12) · [Backlog](https://github.com/users/ferreiramateusalencar/projects/12/views/1) · [Kanban](https://github.com/users/ferreiramateusalencar/projects/12/views/2) | 19 histórias de usuário, com 57 critérios de aceite, prioridades e dependências. |
| Protótipo | [Abrir apresentação no Figma](https://www.figma.com/proto/GCHUdZntOKqZLqD1Gyp8GT/Gest%C3%A3o-Escolar---Projeto-e-Implementa%C3%A7%C3%A3o-de-Sistemas-para-Web-III?node-id=2-3&t=58MoRuvVINum1EK0-1&scaling=min-zoom&content-scaling=fixed&page-id=2%3A2&starting-point-node-id=2%3A3&show-proto-sidebar=1) · [Arquivo de design](https://www.figma.com/design/GCHUdZntOKqZLqD1Gyp8GT/Untitled?node-id=2-3) | Protótipo compartilhado pela equipe. A revisão do fluxo de reserva corresponde ao cartão GS-03. |
| Avaliação heurística | [Inspeção da versão de Web II](docs/marco-1/avaliacao-heuristica.md) | As dez heurísticas de Nielsen aplicadas ao sistema escolar que serviu de base para o projeto. |
| Interface implementada | [Telas em PHP e HTML](app/Views) · [CSS](public/css/style.css) · [JavaScript](public/js/app.js) | Login, painel por perfil, busca de alunos e formulários responsivos. |
| Acessibilidade | [Critérios, medições e capturas](docs/marco-1/acessibilidade.md) | Evidências de contraste, navegação por teclado, foco, mensagens e adaptação das telas existentes. |

O [Marco 1 original](docs/marco-1/README.md) registra o trabalho com o módulo de alunos. Para acompanhar a gestão de salas, consulte os cartões **GS-01 a GS-19** no [Project #12](https://github.com/users/ferreiramateusalencar/projects/12).

## Da gestão escolar à gestão de salas

Em Web II, a equipe desenvolveu o cadastro de alunos. Em Web 3, o trio decidiu concentrar o projeto na ocupação dos espaços de escolas de ensino médio, cursos técnicos e instituições de ensino superior. A nova agenda deverá reunir salas de aula, salas de estudo, salas de reunião e auditórios. Cada instituição terá seus próprios usuários, categorias de espaço e horários.

| Perfil previsto | Ações na agenda |
| --- | --- |
| Secretaria | Consultar a ocupação por data, turno, categoria e sala. Registrar reservas avulsas e orientar a troca de turma. |
| Coordenação de curso | Programar aulas recorrentes do semestre, com turma, docente, sala, dias e horários. Conferir conflitos antes de confirmar a série. |
| Diretoria | Definir o calendário anual, administrar permissões e acompanhar a utilização dos espaços. |
| Estudante autorizado | Reservar em nome próprio os espaços liberados pela instituição enquanto a autorização estiver ativa. |

### Como a agenda deverá tratar conflitos

O painel mostrará a atividade em curso e a próxima, com turma, docente, início e término. O exemplo abaixo considera a Sala 12 ocupada das 8h às 10h, sem outro compromisso no período.

| Solicitação | Resultado esperado |
| --- | --- |
| Das 9h às 11h | Informar o conflito de 9h a 10h e preservar os dados para correção. |
| Das 10h às 11h | Permitir a reserva se o perfil estiver autorizado. Uma atividade pode começar quando a anterior termina. |
| Duas solicitações simultâneas das 10h às 11h | Confirmar apenas uma no servidor e oferecer uma nova consulta à outra pessoa. |

A consulta deve distinguir uma sala livre de uma falha ao carregar a agenda. Em uma programação semestral ou anual, o sistema deverá indicar quais datas precisam de correção antes de confirmar o conjunto de aulas.

### Etapas do backlog

| Etapa | Cartões | Objetivo |
| --- | --- | --- |
| 1 · Planejamento e interface | GS-01 a GS-07 | Registrar a mudança de escopo, avaliar a base, revisar o Figma, simular uma reserva e testar a interface responsiva. |
| 2 · Integração com PHP e MySQL | GS-08 a GS-16 | Implementar instituições, permissões, espaços, calendário, validação de conflitos, reservas e painel de ocupação. |
| 3 · Validação e publicação | GS-17 a GS-19 | Observar as jornadas com usuários, avaliar indicadores de ocupação e executar testes de regressão antes de publicar. |

**P0** identifica o essencial para a etapa. **P1** indica alta prioridade. **P2** sinaliza uma melhoria condicionada ao tempo disponível. A situação de cada história fica no [Kanban](https://github.com/users/ferreiramateusalencar/projects/12/views/2).

## Interface disponível hoje

O administrador e a secretaria podem cadastrar, pesquisar, editar e excluir alunos. O perfil Consulta pode pesquisar e visualizar os registros. A administração também pode criar e listar contas. Os módulos de professores, turmas, disciplinas e matrículas têm apenas a estrutura inicial.

A busca combina nome, matrícula ou turma, ignora acentos e atualiza a contagem de resultados. O formulário preserva os valores preenchidos, indica erros junto aos campos e direciona o foco ao primeiro campo inválido.

<details>
<summary>Ver a listagem de alunos e as mensagens de validação</summary>

![Listagem de alunos com busca e ações de edição e exclusão em uma tela de computador](docs/marco-1/evidencias/alunos-desktop.png)

<p align="center">
  <img width="31%" src="docs/marco-1/evidencias/alunos-mobile.png" alt="Consulta de alunos em cartões em uma tela de 390 pixels">
  <img width="31%" src="docs/marco-1/evidencias/cadastro-mobile-erros.png" alt="Cadastro de aluno com erros explicados ao lado dos campos em uma tela de 390 pixels">
</p>

</details>

O [registro de acessibilidade](docs/marco-1/acessibilidade.md) documenta dez rotas em cinco larguras, de 320 a 1.440 px. A verificação com leitores de tela e dispositivos físicos está pendente. A futura agenda terá uma rodada própria de testes no cartão GS-06.

<a id="executar-localmente"></a>

<a id="7️⃣-como-executar-com-xampp"></a>

## Como executar com XAMPP

Use Apache com `mod_rewrite`, `AllowOverride` habilitado para [public/.htaccess](public/.htaccess), PHP 7.4 ou superior com `PDO` e `pdo_mysql`, MySQL e um navegador atualizado. Os comandos abaixo consideram o XAMPP em `C:\xampp` e o PowerShell no Windows.

### 1. Obter o código do fork

~~~powershell
Set-Location C:\xampp\htdocs
git clone https://github.com/ferreiramateusalencar/projeto-integrador.git
Set-Location projeto-integrador
~~~

Se você já tem uma cópia, abra a pasta que contém `README.md`, `public` e `database`.

### 2. Preparar o banco

1. Inicie **Apache** e **MySQL** no painel do XAMPP.
2. Em [phpMyAdmin](http://localhost/phpmyadmin/), importe [database/schema.sql](database/schema.sql). O script cria o banco `sistema_escolar` e as tabelas `alunos` e `usuarios`.
3. Confira os padrões de [config/database.php](config/database.php). Para usar credenciais locais diferentes, copie [config/database.example.php](config/database.example.php) para `config/database.local.php` e edite a cópia. Mantenha-a fora do Git.

<details>
<summary>Variáveis de ambiente e configurações locais</summary>

| Variável | Padrão local | Finalidade |
| --- | --- | --- |
| <code>DB_HOST</code> | <code>127.0.0.1</code> | Servidor MySQL |
| <code>DB_PORT</code> | <code>3306</code> | Porta |
| <code>DB_NAME</code> | <code>sistema_escolar</code> | Banco da aplicação |
| <code>DB_USER</code> | <code>root</code> | Usuário local |
| <code>DB_PASS</code> | vazio | Senha local |
| <code>DB_SSL_CA</code> | vazio | Autoridade certificadora opcional para conexões com TLS |
| <code>SESSION_SECURE_COOKIE</code> | automático pelo HTTPS do Apache | Use `1` para forçar cookies Secure em ambientes HTTPS |
| <code>AUTH_IDLE_TIMEOUT</code> | <code>1800</code> | Expiração por inatividade em segundos (mínimo 60) |

Os valores definidos em `config/database.local.php` têm precedência sobre as variáveis de conexão. A aplicação não carrega arquivos `.env` automaticamente.

</details>

### 3. Criar o primeiro administrador

O comando abaixo cria a conta ou redefine o nome, a senha e o perfil da conta com o e-mail indicado. Execute-o somente no primeiro acesso ou para recuperar essa conta. A aplicação não possui senha padrão.

~~~powershell
$env:APP_ADMIN_NAME = "Administrador"
$env:APP_ADMIN_EMAIL = "admin@escola.test"
$adminSecret = Read-Host "Senha inicial (mínimo de 8 caracteres)" -AsSecureString
$env:APP_ADMIN_PASSWORD = [System.Net.NetworkCredential]::new("", $adminSecret).Password
try {
    & "C:\xampp\php\php.exe" database/create_admin.php
} finally {
    Remove-Item Env:APP_ADMIN_PASSWORD
    Remove-Variable adminSecret
}
~~~

### 4. Conferir a aplicação

Abra [a aplicação local](http://localhost/projeto-integrador/public/) e entre com o e-mail e a senha definidos acima. Se o Apache devolver erro 404 em uma rota interna, confira `mod_rewrite` e `AllowOverride` e reinicie o serviço.

1. No painel, abra **Alunos** e cadastre um registro fictício em **Novo aluno**.
2. Pesquise pelo nome ou pela matrícula. Limpe a busca e tente um termo sem resultado.
3. Edite a turma e recarregue a página para conferir a alteração.
4. Tente repetir o e-mail ou a matrícula em um novo cadastro. Confira a mensagem e os dados preservados.
5. Abra **Excluir**, cancele e verifique se o registro permanece. Depois confirme a exclusão do registro de teste.

## Arquitetura da aplicação

O [ponto de entrada](public/index.php) carrega as [rotas](routes/web.php). O [roteador](core/Router.php) seleciona o controlador pelo caminho e pelo método HTTP. A aplicação segue o padrão MVC em PHP sem framework.

| Componente | Responsabilidade |
| --- | --- |
| [Controladores](app/Controllers) | Receber a requisição, coordenar permissões e validação, responder ou redirecionar. |
| [Modelos](app/Models) | Normalizar e validar dados, verificar duplicidades e acessar o MySQL por meio do [PDO](core/Database.php). |
| [Telas](app/Views) | Gerar o HTML a partir dos dados do controlador e reutilizar o [layout](app/Views/layouts/main.php). |
| [Autenticação](core/Auth.php) | Controlar sessão e permissões. A expiração padrão por inatividade é de 30 minutos. |

<details>
<summary>Consultar as 19 rotas existentes</summary>

| Método | Caminho | Finalidade |
| --- | --- | --- |
| <code>GET</code> | <code>/</code> | Página inicial |
| <code>GET</code> | <code>/dashboard</code> | Painel principal |
| <code>GET</code> | <code>/login</code> | Formulário de login |
| <code>POST</code> | <code>/login</code> | Autenticação com e-mail e senha do banco |
| <code>POST</code> | <code>/logout</code> | Encerramento da sessão |
| <code>GET</code> | <code>/alunos</code> | Listagem consultada no MySQL |
| <code>GET</code> | <code>/alunos/criar</code> | Formulário de novo aluno |
| <code>POST</code> | <code>/alunos/salvar</code> | Validação e persistência |
| <code>GET</code> | <code>/alunos/{id}/editar</code> | Formulário preenchido para edição |
| <code>POST</code> | <code>/alunos/{id}/atualizar</code> | Validação e atualização |
| <code>GET</code> | <code>/alunos/{id}/excluir</code> | Confirmação da exclusão |
| <code>POST</code> | <code>/alunos/{id}/excluir</code> | Exclusão confirmada do registro |
| <code>GET</code> | <code>/professores</code> | Estrutura inicial do módulo |
| <code>GET</code> | <code>/turmas</code> | Estrutura inicial do módulo |
| <code>GET</code> | <code>/disciplinas</code> | Estrutura inicial do módulo |
| <code>GET</code> | <code>/matriculas</code> | Estrutura inicial do módulo |
| <code>GET</code> | <code>/usuarios</code> | Listagem de usuários (administrador) |
| <code>GET</code> | <code>/usuarios/criar</code> | Cadastro de usuário (administrador) |
| <code>POST</code> | <code>/usuarios/salvar</code> | Persistência de usuário com hash e CSRF |

</details>

O banco exige matrícula e e-mail únicos para cada aluno. As operações de escrita usam tokens CSRF. Após o envio bem-sucedido, o redirecionamento permite atualizar a listagem sem repetir o formulário. A confirmação de exclusão exibe o registro antes de removê-lo.

## Testes e publicação

Na raiz do projeto, com PHP, Git e Node.js no `PATH`, execute as verificações locais no PowerShell.

~~~powershell
git ls-files -- "*.php" | ForEach-Object { php -l $_ }
node --check public/js/app.js
php tests/smoke.php
php tests/configuration.php
php tests/export_admin.php
git diff --check
~~~

Os testes automatizados cobrem rotas, permissões, configuração e geração do SQL do administrador. Para validar a persistência, repita o roteiro de cadastro com MySQL ativo. A geração do pacote tem um [teste próprio](tests/package-infinityfree.ps1).

Para hospedar a versão atual, consulte o [guia do InfinityFree](docs/INFINITYFREE.md) e o [script de empacotamento](deploy/package-infinityfree.ps1). Mantenha credenciais, arquivos de configuração privados, dados pessoais e pacotes gerados fora do repositório.

## Equipe

<table align="center">
  <tr>
    <td align="center" width="33%">
      <a href="https://github.com/ferreiramateusalencar">
        <img src="https://avatars.githubusercontent.com/u/86336670?v=4" width="110px" alt="Perfil de Mateus Alencar Ferreira no GitHub"/>
      </a>
      <br/>
      <strong>Mateus Alencar Ferreira</strong>
      <br/>
      <a href="https://github.com/ferreiramateusalencar">@ferreiramateusalencar</a>
    </td>
    <td align="center" width="33%">
      <a href="https://github.com/isa-csilva">
        <img src="https://github.com/isa-csilva.png?size=160" width="110px" alt="Perfil de Isabelly Costa no GitHub"/>
      </a>
      <br/>
      <strong>Isabelly Costa</strong>
      <br/>
      <a href="https://github.com/isa-csilva">@isa-csilva</a>
    </td>
    <td align="center" width="33%">
      <a href="https://github.com/barbaracristinavieiradasilva-cpu">
        <img src="https://github.com/barbaracristinavieiradasilva-cpu.png?size=160" width="110px" alt="Perfil de Bárbara Silva no GitHub"/>
      </a>
      <br/>
      <strong>Bárbara Silva</strong>
      <br/>
      <a href="https://github.com/barbaracristinavieiradasilva-cpu">@barbaracristinavieiradasilva-cpu</a>
    </td>
  </tr>
</table>

**Universidade Federal do Vale do São Francisco (UNIVASF)**<br>
Curso de Análise e Desenvolvimento de Sistemas Web · Projeto e Implementação de Sistemas para Web 3 · Juazeiro, BA

## Repositórios e histórico

- [Fork de trabalho de Mateus](https://github.com/ferreiramateusalencar/projeto-integrador) · branch `master`.
- [Repositório original da equipe](https://github.com/isa-csilva/projeto-integrador).
- [Documentação técnica anterior](https://github.com/ferreiramateusalencar/projeto-integrador/blob/fe9c4b7a9fa785d51de88cba8b8fe5320229b634/README.md) · entregas de Web II, modelo de dados, decisões técnicas e limitações da versão escolar.
- [Demonstração em vídeo da versão escolar](https://youtu.be/GY3UYjGNB1c) · [vídeo anexado ao GitHub](https://github.com/user-attachments/assets/529c8bc1-76a2-49f2-a2d7-05eb6823e6c0).
- [Guia de contribuição](CONTRIBUTING.md) · [Código de Conduta](CODE_OF_CONDUCT.md) · [Licença MIT](LICENSE).
