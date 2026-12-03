# Documentação Técnica: UFB, Universidade Federal da Burrice

**Projeto Final: My Crazy University (PHP + MySQL)**  
**Autor:** Lucas Silva  
**Data:** 26/11/2026

---

## 1. Documentação da aplicação

### 1.1 Visão geral

| Item | Descrição |
|---|---|
| **Nome da universidade** | UFB, Universidade Federal da Burrice |
| **Tema** | Sátira de um futuro em que o óbvio virou matéria de faculdade (inspirada no filme *Idiocracia*). Cursos como "Introdução à Lâmpada" e "Contagem Avançada" ensinam o que ninguém lembra mais. |
| **Slogan** | *Ensinando o óbvio, devagar e com letras grandes.* |
| **Problema que o sistema resolve** | Controlar quem estuda na universidade e em quê: cadastro de estudantes e cursos, controle de vagas, nível mínimo de raciocínio por curso, acompanhamento de status (cursando, em recuperação, perdido, formado) e indicadores num dashboard. |
| **Tecnologias** | PHP 8 (puro, procedural), MySQL/MariaDB com PDO, HTML5 e CSS3 |

### 1.2 Principais funcionalidades

**Área pública (visitante ou aluno), somente leitura:**

- Página inicial (`index.php`) com nome, slogan, tema, cursos, diferenciais, placar do campus e links.
- Página institucional (`institucional.php`) com história, missão, visão, valores, unidades, corpo docente, cursos (lidos do banco), curiosidades, cardápio e código de conduta.
- Consulta de cursos (`cursos/index.php`) com pesquisa, filtro, ordenação e paginação.
- Vestibular da Burrice (`vestibular.php`): questionário que calcula o nível e consulta os cursos compatíveis.

**Área da Secretaria (exige login):**

- CRUD completo de **Estudantes** e de **Cursos**.
- Carteirinha imprimível do estudante.
- Dashboard com indicadores (`COUNT`, `SUM`, `AVG`, `GROUP BY`, `JOIN`).

O usuário e a senha da Secretaria são informados pelo autor na apresentação e não ficam escritos na documentação. A senha é guardada como hash (`password_hash`) e conferida com `password_verify()`.

### 1.3 Organização e responsabilidade dos arquivos

```
universidade-burrice/
├── index.php               Página inicial
├── institucional.php       Página institucional
├── vestibular.php          Vestibular da Burrice
├── dashboard.php           Dashboard (restrito)
├── login.php / logout.php  Entrada e saída da Secretaria
├── includes/
│   ├── conexao.php         Conexão PDO
│   ├── funcoes.php         Funções de apoio, validações e regras de negócio
│   ├── header.php          Cabeçalho, menu e letreiro
│   └── footer.php          Rodapé
├── estudantes/             CRUD 1 (restrito)
│   ├── index.php           Consulta: LIKE, filtros, ordenação, paginação
│   ├── cadastrar.php       INSERT
│   ├── editar.php          UPDATE
│   ├── excluir.php         DELETE com confirmação
│   ├── carteirinha.php     SELECT por ID, página imprimível
│   └── _form.php           Formulário reutilizado no cadastro e na edição
├── cursos/                 CRUD 2 (consulta pública; cadastro, edição e exclusão restritos)
│   └── index, cadastrar, editar, excluir, _form
├── assets/css/style.css    Identidade visual
├── assets/img/favicon.svg
├── database/schema.sql     Criação do banco, tabelas e carga de dados
└── docs/                   Esta documentação, diagramas e evidências
```

| Arquivo | Responsabilidade |
|---|---|
| `conexao.php` | Cria o objeto `$pdo`. Usa `ERRMODE_EXCEPTION` (erros viram exceções), `FETCH_ASSOC` e `EMULATE_PREPARES = false` (prepared statements de verdade). Se falhar, mostra mensagem amigável e grava o erro técnico em log. |
| `funcoes.php` | `e()` (htmlspecialchars), mensagens flash, `redirecionar()`, `lerId()`, `urlCom()` (mantém filtros na paginação), `escaparLike()`, `exibirPaginacao()`, `exigirLogin()`, `validarEstudante()` e `validarCurso()`. |
| `header.php` / `footer.php` | Estrutura comum de todas as páginas (evita repetir HTML). O menu muda conforme o perfil (visitante ou Secretaria). |
| `_form.php` | Um único formulário usado no cadastro e na edição, para não duplicar código. |

### 1.4 Funcionamento dos CRUDs

| Operação | Arquivo | Como funciona |
|---|---|---|
| **Create** | `cadastrar.php` | GET mostra o formulário vazio. POST valida e, se não houver erro, faz `INSERT` com `prepare`, `bindValue` e `execute`. Depois redireciona (Post/Redirect/Get). |
| **Read** | `index.php` | `SELECT` com `JOIN`, `WHERE` dinâmico (busca e filtros), `ORDER BY` por lista branca e `LIMIT`/`OFFSET`. |
| **Update** | `editar.php` | Lê o `id` da URL, busca o registro (`SELECT ... WHERE id = :id`), preenche o formulário, valida o POST e executa o `UPDATE`. |
| **Delete** | `excluir.php` | GET mostra a tela "Confirmar exclusão". Somente o POST do botão "Sim, excluir" executa o `DELETE`. Excluir nunca é feito por link simples. |

### 1.5 Como os formulários enviam os dados ao PHP

Os formulários usam `method="post"` e o atributo `novalidate`, que desliga a validação do navegador para que o PHP mostre as mensagens do sistema. No PHP, os campos chegam em `$_POST`, que é entregue à função de validação. A pesquisa e os filtros usam `method="get"`, e os valores chegam em `$_GET`, o que permite guardar a busca no endereço da página e preservá-la na paginação.

### 1.6 Como são realizadas as validações

A validação ocorre **no servidor**, antes de qualquer gravação, em `validarEstudante()` e `validarCurso()`. Cada função devolve a lista de erros; se a lista não está vazia, **nada é gravado** e o formulário volta com as mensagens e os valores digitados.

| Campo | Regras (estudante) |
|---|---|
| nome | obrigatório, 3 a 100 caracteres |
| e-mail | obrigatório, `filter_var(FILTER_VALIDATE_EMAIL)`, até 120 caracteres, único |
| idade | obrigatória, inteiro de 16 a 90 |
| nível de raciocínio | obrigatório, inteiro de 1 a 10 |
| status | precisa estar na lista `STATUS_VALIDOS` |
| data de ingresso | obrigatória, formato `Y-m-d`, não pode estar no futuro |
| curso | precisa existir no banco |

Para cursos: nome de 3 a 80 caracteres e único, descrição de 10 a 255, vagas de 1 a 500 (e nunca abaixo do número de vagas já ocupadas), nível mínimo de 1 a 10. Em seguida, as regras de negócio da seção 3 são aplicadas.

O banco repete as principais restrições (`NOT NULL`, `UNIQUE`, `CHECK`, `FOREIGN KEY`). Assim, mesmo que alguém grave direto no SQL, os dados inválidos são recusados.

### 1.7 Como o PDO se conecta e executa operações no MySQL

```php
$pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8mb4", $usuario, $senha, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);
```

Toda consulta com valor vindo do usuário segue o mesmo padrão. O SQL é escrito com **marcadores** (`:nome`), os valores são ligados depois com tipo definido e só então a consulta é executada:

```php
$st = $pdo->prepare('INSERT INTO estudantes (nome, email, ...) VALUES (:nome, :email, ...)');
$st->bindValue(':nome',  $dados['nome'],        PDO::PARAM_STR);
$st->bindValue(':idade', (int) $dados['idade'], PDO::PARAM_INT);
$st->execute();
```

Nenhum valor do usuário é concatenado no SQL. As leituras usam `fetch()` (um registro) ou `fetchAll()` (vários), e `fetchColumn()` para contagens.

### 1.8 Pesquisa, filtros, ordenação e paginação

Em `estudantes/index.php` (e de forma equivalente em `cursos/index.php`):

1. **Pesquisa com LIKE:** `nome LIKE :busca_nome OR email LIKE :busca_email`, com `%` dos dois lados. O usuário não precisa digitar o nome inteiro: "mar" encontra "Marcos". A função `escaparLike()` neutraliza os curingas `%` e `_` digitados pelo usuário.
2. **Filtros:** por curso e por status (estudantes); por disponibilidade, com vagas ou lotados (cursos). Entram no `WHERE` apenas quando preenchidos, sempre com parâmetros.
3. **Ordenação:** o `ORDER BY` não aceita parâmetro no PDO. Por isso a coluna vem de uma **lista branca**: o usuário escolhe uma chave (`nome_asc`, `nivel_desc`...) e o PHP só aceita chaves conhecidas. Qualquer valor estranho cai na ordenação padrão.
4. **Paginação:** primeiro um `SELECT COUNT(*)` com o mesmo `WHERE` calcula o total de páginas; depois a consulta principal usa `LIMIT :limite OFFSET :offset`. São 8 estudantes e 5 cursos por página.
5. **Preservação:** a função `urlCom()` monta os links das páginas a partir de `$_GET`, mantendo pesquisa, filtros e ordenação. Exemplo real: `?busca=a&status=Cursando&ordem=nivel_desc&pagina=2`.

### 1.9 Recursos de segurança utilizados

| Recurso | Onde |
|---|---|
| Prepared statements (`prepare`, `bindValue`, `execute`) | Todas as consultas com dados do usuário |
| `htmlspecialchars()` via `e()` | Toda saída de dado do usuário no HTML (proteção contra XSS) |
| Validação no servidor | `validarEstudante()`, `validarCurso()` e vestibular |
| Lista branca no `ORDER BY` | `index.php` de estudantes e cursos |
| Escape dos curingas do LIKE | `escaparLike()` |
| Login com `password_hash` / `password_verify` | `login.php` |
| `session_regenerate_id(true)` ao entrar e sair | `login.php`, `logout.php` |
| Controle de acesso no servidor | `exigirLogin()` no topo de cada página restrita |
| Exclusão apenas por POST, com confirmação | `excluir.php` |
| Restrições no banco (PK, FK, UNIQUE, CHECK) | `schema.sql` |
| Erros técnicos só no log, nunca na tela | `conexao.php` e blocos `catch` |

### 1.10 Fluxograma: do formulário ao banco de dados

O fluxograma abaixo mostra o caminho de um **cadastro de estudante**. Os demais CRUDs seguem o mesmo desenho, mudando apenas o comando SQL.

![Fluxograma do caminho dos dados](fluxograma-cadastro.svg)

**Resumo do fluxo geral:** o usuário envia os dados (POST) → o PHP processa a requisição → os dados são validados (e voltam ao formulário se houver erro) → o PDO prepara, liga os valores e executa → o MySQL confere as restrições e grava → o usuário é redirecionado para a lista e vê a mensagem de sucesso.

---

## 2. Modelagem do banco de dados

### 2.1 Modelo lógico

![Modelo lógico](modelo-logico.svg)

### 2.2 Chaves, relacionamentos e cardinalidades

| Tabela | PK | FK | Outras restrições |
|---|---|---|---|
| `cursos` | `id` | nenhuma | `UNIQUE(nome)`, `CHECK(vagas > 0)`, `CHECK(nivel_minimo BETWEEN 1 AND 10)` |
| `estudantes` | `id` | `curso_id` → `cursos.id` | `UNIQUE(email)`, `CHECK(idade BETWEEN 16 AND 90)`, `CHECK(nivel_raciocinio BETWEEN 1 AND 10)` |

**Relacionamento:** `cursos` **1 : N** `estudantes`. Um curso possui zero ou muitos estudantes, e cada estudante pertence a exatamente um curso (`curso_id` é `NOT NULL`). A chave estrangeira usa `ON DELETE RESTRICT` e `ON UPDATE CASCADE`.

### 2.3 Dicionário de dados

**Tabela `cursos`**

| Campo | Tipo | Nulo | Descrição |
|---|---|---|---|
| `id` | INT UNSIGNED, AUTO_INCREMENT | não | Identificador do curso (PK) |
| `nome` | VARCHAR(80) | não | Nome do curso (único) |
| `descricao` | VARCHAR(255) | não | Texto de apresentação do curso |
| `vagas` | SMALLINT UNSIGNED | não | Quantidade de vagas (maior que 0) |
| `nivel_minimo` | TINYINT UNSIGNED, padrão 1 | não | Nível de raciocínio exigido para cursar (1 a 10) |
| `criado_em` | DATETIME, padrão CURRENT_TIMESTAMP | não | Data e hora do cadastro |

**Tabela `estudantes`**

| Campo | Tipo | Nulo | Descrição |
|---|---|---|---|
| `id` | INT UNSIGNED, AUTO_INCREMENT | não | Identificador do estudante (PK) |
| `nome` | VARCHAR(100) | não | Nome completo |
| `email` | VARCHAR(120) | não | E-mail institucional (único) |
| `idade` | TINYINT UNSIGNED | não | Idade em anos (16 a 90) |
| `nivel_raciocinio` | TINYINT UNSIGNED | não | Nível de raciocínio (1 a 10) |
| `status` | ENUM('Cursando','Em Recuperação','Perdido','Formado'), padrão 'Cursando' | não | Situação do estudante |
| `curso_id` | INT UNSIGNED | não | Curso do estudante (FK para `cursos.id`) |
| `data_ingresso` | DATE | não | Data de entrada na universidade |
| `criado_em` | DATETIME, padrão CURRENT_TIMESTAMP | não | Data e hora do cadastro |

### 2.4 Perguntas sobre a modelagem

**Por que as tabelas foram estruturadas dessa maneira?**
Cada tabela representa uma entidade do negócio. Os dados do curso (nome, descrição, vagas, nível mínimo) ficam uma única vez em `cursos`, e o estudante só guarda o `curso_id`. Sem isso, o nome e a descrição do curso se repetiriam em cada estudante, e corrigir um nome exigiria alterar dezenas de linhas. Essa separação (normalização) evita redundância e facilita a manutenção. O índice em `curso_id` e em `nome` acelera os `JOIN`s e as pesquisas.

**Como o banco evita informações inconsistentes?**
Com várias camadas: `PRIMARY KEY` impede linhas duplicadas; `FOREIGN KEY` impede um estudante de apontar para um curso que não existe; `UNIQUE` impede e-mails e nomes de curso repetidos; `NOT NULL` impede campos vazios; `CHECK` limita idade, nível e vagas; `ENUM` limita o status a quatro valores; e o motor `InnoDB` garante o funcionamento das chaves estrangeiras. A validação em PHP evita que erros cheguem ao banco, e o banco é a última barreira.

**O que acontece quando um registro relacionado é excluído?**

- Excluir um **estudante** não afeta o curso: o curso apenas ganha uma vaga livre.
- Excluir um **curso que tem estudantes** é **bloqueado**: o PHP avisa com mensagem amigável, e, se alguém tentar o `DELETE` direto no SQL, o banco recusa com o erro 1451 (`ON DELETE RESTRICT`). Foi escolhido `RESTRICT`, e não `CASCADE`, para que apagar um curso nunca apague estudantes por acidente.
- Alterar o `id` de um curso (`ON UPDATE CASCADE`) atualiza automaticamente o `curso_id` dos estudantes.

**Quais melhorias poderiam ser realizadas na modelagem?**

1. Criar uma tabela `matriculas` (relação N:N entre estudantes e cursos), permitindo vários cursos por estudante, com notas e datas.
2. Criar a tabela `professores` e ligar cada curso a um docente (hoje o corpo docente é texto fixo na página institucional).
3. Transformar o status em uma tabela própria (`status`), em vez de `ENUM`, para incluir novos valores sem alterar a estrutura.
4. Criar uma tabela `usuarios` para a Secretaria, com senha em hash, no lugar do usuário fixo no código.
5. Trocar a exclusão física por exclusão lógica (coluna `excluido_em`) e criar uma tabela de auditoria para saber quem alterou o quê.

---

## 3. Regras de negócio

### Regra 1: Cada curso tem limite de vagas, e estudantes "Perdidos" liberam a vaga

- **Descrição e justificativa:** a universidade só consegue ensinar bem um número limitado de pessoas por vez. Se o curso está lotado, não se aceita mais ninguém. Um estudante "Perdido" (que sumiu procurando a sala) deixa de ocupar vaga.
- **Arquivos e tabelas:** `includes/funcoes.php` (`validarEstudante()`), `cursos/index.php` e `dashboard.php` (cálculo de vagas ocupadas); tabelas `cursos` (`vagas`) e `estudantes` (`curso_id`, `status`).
- **Como é aplicada:** antes de gravar, o PHP conta os estudantes do curso com `status <> 'Perdido'` (ignorando o próprio registro na edição). Se a contagem já alcançou `vagas`, o cadastro é recusado com a mensagem "O curso ... está lotado".
- **Como verificar:** com o banco recém-importado, o curso "Gestão de Crises Criadas pelo Próprio Gestor" está com 3 de 3 vagas. Entre como Secretaria, tente cadastrar um estudante de nível 8 nesse curso e observe a mensagem de curso lotado. Na lista de Cursos, ele aparece com a etiqueta "Lotado" e entra no filtro "Lotados".

### Regra 2: Curso com estudantes não pode ser excluído

- **Descrição e justificativa:** apagar um curso com estudantes deixaria registros órfãos, sem curso. É preciso mover ou remover os estudantes antes.
- **Arquivos e tabelas:** `cursos/excluir.php`; `FOREIGN KEY fk_estudantes_curso ... ON DELETE RESTRICT` em `schema.sql`.
- **Como é aplicada:** dupla proteção. O PHP conta os estudantes do curso e, se houver algum, bloqueia com mensagem amigável e oferece o link "Ver estudantes deste curso". Se a checagem do PHP for contornada, o banco recusa o `DELETE`.
- **Como verificar:** na lista de Cursos, clique em "Excluir" em "Leitura de Placas e Rótulos". O sistema informa que o curso ainda tem estudante(s). No phpMyAdmin, rodar `DELETE FROM cursos WHERE id = 2;` retorna o erro 1451.

### Regra 3: O e-mail de cada estudante é único

- **Descrição e justificativa:** o e-mail identifica a pessoa. Dois estudantes com o mesmo e-mail causariam confusão de cadastro e comunicação.
- **Arquivos e tabelas:** `validarEstudante()` em `funcoes.php`; `UNIQUE KEY uq_estudantes_email` na tabela `estudantes`.
- **Como é aplicada:** o PHP consulta se o e-mail já existe em outro registro (`email = :email AND id <> :id`; o `id <>` impede acusar o próprio estudante na edição). O `UNIQUE` do banco é a segunda barreira.
- **Como verificar:** cadastrar um estudante com o e-mail `camila.duarte@ufb.edu.br` mostra "Este e-mail já está cadastrado para outro estudante." Um `INSERT` direto no SQL retorna o erro 1062.

### Regra 4: Só se forma quem tem nível de raciocínio 7 ou mais

- **Descrição e justificativa:** o diploma da UFB precisa significar alguma coisa. Quem não atingiu o nível 7 ainda não consegue ler a placa até o fim e não pode se formar.
- **Arquivos e tabelas:** `validarEstudante()` e a constante `NIVEL_FORMATURA = 7` em `funcoes.php`; campos `status` e `nivel_raciocinio` de `estudantes`.
- **Como é aplicada:** se o status escolhido é "Formado" e o nível é menor que 7, o cadastro ou a edição é recusado.
- **Como verificar:** cadastrar um estudante de nível 3 com status "Formado" exibe "Para ficar com status "Formado" o nível de raciocínio precisa ser pelo menos 7." Com nível 7 ou mais, o cadastro é aceito.

### Regra 5: O estudante precisa ter o nível mínimo exigido pelo curso

- **Descrição e justificativa:** cursos avançados, como "Segurança Digital para Compartilhadores de Senha", exigem base prévia. Um estudante de nível muito baixo não acompanharia a turma.
- **Arquivos e tabelas:** `validarEstudante()` em `funcoes.php`; campos `cursos.nivel_minimo` e `estudantes.nivel_raciocinio`. O formulário mostra o nível mínimo ao lado do nome de cada curso, e o Vestibular usa a mesma regra para sugerir cursos.
- **Como é aplicada:** o PHP busca o curso escolhido e compara `nivel_raciocinio` com `nivel_minimo`; se for menor, recusa com a mensagem do nível exigido.
- **Como verificar:** cadastrar um estudante de nível 2 em "Segurança Digital para Compartilhadores de Senha" (exige 5) exibe "exige nível de raciocínio mínimo 5". No Vestibular, quem tem nível baixo só vê cursos básicos como "Introdução à Lâmpada".

*Regra complementar:* ao editar um curso, não é permitido reduzir as vagas abaixo do número de vagas já ocupadas.

---

## 4. Testes e auditoria

Todos os testes foram executados contra o sistema real (PHP 8.3 e MariaDB, da mesma família do MySQL do XAMPP), com o banco recém-importado do `schema.sql`. As mensagens são as que o sistema mostrou na tela, e os dados são os que ficaram gravados no banco, consultados por SQL. A saída completa está em `docs/evidencias/saida-dos-testes.txt` e reproduzida no Apêndice.

> **Para reproduzir:** importe o `schema.sql`, entre como Secretaria e repita cada passo. Na apresentação, abra o phpMyAdmin (`universidade_burrice`, tabela `estudantes`, aba Procurar) ao lado do site e atualize com F5 após cada operação.

### Teste 1: Cadastro de estudante (válido)

- **Passos:** Secretaria → Estudantes → Cadastrar. Nome "Zeca Lampadinha", e-mail `zeca.lampadinha@ufb.edu.br`, idade 21, nível 5, status Cursando, curso "Introdução à Lâmpada".
- **Resultado esperado:** mensagem de sucesso e novo registro no banco (de 26 para 27 estudantes).
- **Resultado obtido:** *Estudante "Zeca Lampadinha" cadastrado com sucesso.* A tabela passou de 26 para 27 registros, e o `SELECT` mostrou a linha com `id` 27.
- **Evidência:** Apêndice (T01).

### Teste 2: Cadastro de curso (válido)

- **Passos:** Secretaria → Cursos → Cadastrar. Nome "Informática para Quem Tem Medo do Mouse", descrição válida, 6 vagas, nível mínimo 2.
- **Resultado esperado:** mensagem de sucesso e novo curso no banco.
- **Resultado obtido:** *Curso "Informática para Quem Tem Medo do Mouse" cadastrado com sucesso.* O `SELECT` mostrou o curso com `id` 15, 6 vagas e nível mínimo 2.
- **Evidência:** Apêndice (T02).

### Teste 3: Edição

- **Passos:** abrir "Editar" do estudante Zeca. Alterar idade para 22, nível para 7 e status para Formado. Salvar.
- **Resultado esperado:** formulário já preenchido com os dados atuais; após salvar, o banco reflete as mudanças (o nível 7 permite o status "Formado", Regra 4).
- **Resultado obtido:** o formulário veio preenchido (`value="Zeca Lampadinha"`). Mensagem de sucesso. Antes: idade 21, nível 5, Cursando. Depois: idade 22, nível 7, Formado.
- **Evidência:** Apêndice (T03).

### Teste 4: Exclusão

- **Passos:** Estudantes → Excluir "Marcos Oliveira" → tela de confirmação → "Sim, excluir".
- **Resultado esperado:** o sistema pede confirmação e, após confirmar, o registro some do banco.
- **Resultado obtido:** a tela "Confirmar exclusão" apareceu. Após confirmar, a mensagem de remoção foi exibida, o `SELECT ... LIKE '%Marcos%'` voltou **vazio** e o total caiu de 27 para 26.
- **Evidência:** Apêndice (T04).

### Teste 5: Pesquisa, filtro, ordenação e paginação

- **Passos:** pesquisar "a", filtrar status "Cursando", ordenar por "Maior nível primeiro", ir para a página 2.
- **Resultado esperado:** 17 resultados em 3 páginas de 8 registros; pesquisa, filtro e ordenação preservados no link da página 2.
- **Resultado obtido:** *17 estudante(s) encontrado(s), página 1 de 3*, com 8 linhas por página. O link da página 2 foi `?busca=a&status=Cursando&ordem=nivel_desc&pagina=2`, e a página 2 mostrou os resultados seguintes. O SQL equivalente (`COUNT` = 17) confirmou o total.
- **Evidência:** Apêndice (T05).

### Teste 6: Dados inválidos

- **Passos:** cadastrar com nome vazio, e-mail `abc`, idade 5 e nível 11.
- **Resultado esperado:** mensagens claras e nenhum registro gravado.
- **Resultado obtido:** o sistema listou quatro erros ("O nome é obrigatório.", "Informe um e-mail válido...", "A idade deve ser um número inteiro entre 16 e 90.", "O nível de raciocínio deve ser um número inteiro entre 1 e 10."). O total de estudantes permaneceu em 26.
- **Evidência:** Apêndice (T06).

### Testes complementares

As cinco regras de negócio foram testadas (Apêndice, seção "Regras"). Também foram testados:

- **SQL injection:** pesquisar `' OR '1'='1` retorna 0 resultados, porque o texto é tratado como valor e não como comando.
- **XSS:** um nome com `<b>Negrito</b>` aparece escapado (`&lt;b&gt;`) na listagem.
- **Controle de acesso:** abrir `dashboard.php` sem login redireciona para `login.php`, e um POST de exclusão sem login não apaga nada.
- **Restrições do banco:** `INSERT` direto com idade 5 é recusado pela restrição `ck_estud_idade`.

### Desafio: falha identificada

**Falha:** os formulários de cadastro, edição e exclusão **não têm proteção contra CSRF** (falsificação de requisição entre sites). Como o sistema só confere se a Secretaria está logada, uma página maliciosa poderia induzir o navegador de uma Secretaria logada a enviar um POST para `estudantes/excluir.php`, apagando registros sem que ela perceba. Os navegadores atuais reduzem esse risco com cookies `SameSite=Lax` por padrão, mas o sistema não deveria depender disso. Há ainda uma falha relacionada: o login **não limita tentativas de senha**, o que permite tentar senhas em sequência.

**Consequências:** exclusão ou alteração de dados sem intenção da usuária, e possibilidade de descobrir a senha por tentativa e erro.

**Solução (CSRF):** gerar um token aleatório por sessão, colocá-lo em um campo oculto de todo formulário e conferi-lo no servidor antes de gravar:

```php
// includes/funcoes.php
function tokenCsrf(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function conferirCsrf(): void {
    $enviado = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $enviado)) {
        http_response_code(403);
        exit('Requisição inválida.');
    }
}
// em cada formulário:   <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
// no início de cada POST: conferirCsrf();
```

Também seria definido `session_set_cookie_params(['samesite' => 'Strict'])`. Para o login, a solução é contar as tentativas falhas na sessão e no banco e bloquear temporariamente após, por exemplo, cinco erros seguidos.

---

## 5. Análise crítica

**Qual foi a funcionalidade mais complexa de desenvolver?**
A listagem com pesquisa, filtros, ordenação e paginação (`estudantes/index.php`). Ela exige montar o `WHERE` dinamicamente sem concatenar valores do usuário, ligar os parâmetros com o tipo certo (`LIMIT` e `OFFSET` precisam ser inteiros), tratar o `ORDER BY` por lista branca (porque não aceita parâmetro), calcular o total de páginas com uma consulta `COUNT` equivalente e manter tudo nos links da paginação.

**Qual é o maior risco de inconsistência no seu banco?**
O controle de vagas. A regra "curso lotado" é aplicada no PHP: conta-se quantos estudantes há e, depois, grava-se. Entre a contagem e a gravação, outra requisição simultânea pode entrar, e o curso passar do limite. O banco não tem como impor essa regra sozinho. Além disso, o status "Perdido" libera a vaga por convenção do código, não por restrição do banco.

**Por que utilizar PDO e prepared statements?**
Porque separam o **comando SQL** dos **dados**. O banco recebe primeiro a estrutura da consulta e depois os valores, que nunca são interpretados como comando. Isso elimina o SQL injection (comprovado no teste com `' OR '1'='1`), trata aspas e caracteres especiais automaticamente e permite reaproveitar a consulta. O PDO ainda funciona com vários bancos, não só MySQL, e com `ERRMODE_EXCEPTION` permite tratar falhas com `try/catch`.

**O que você mudaria na arquitetura do projeto?**

1. Separar o acesso ao banco em funções ou classes próprias (hoje o SQL está dentro das páginas), caminhando para uma arquitetura MVC.
2. Usar transação com `SELECT ... FOR UPDATE` no cadastro, para fechar a brecha de concorrência das vagas.
3. Guardar as credenciais do banco fora do código (arquivo de ambiente) e os usuários da Secretaria em uma tabela.
4. Adicionar proteção CSRF e limite de tentativas de login (desafio da seção 4).
5. Usar um arquivo único de entrada (front controller) e rotas amigáveis.

**Qual nova funcionalidade adicionaria e como ela afetaria o banco?**
**Matrículas por disciplina com notas.** Seria criada a tabela `matriculas` (`id`, `estudante_id` FK, `curso_id` FK, `nota`, `data_matricula`, com `UNIQUE(estudante_id, curso_id)`), transformando a relação em N:N: um estudante poderia cursar vários cursos. A coluna `estudantes.curso_id` deixaria de ser a fonte da verdade, e o cálculo de vagas passaria a contar as linhas de `matriculas`. Também seria criada a tabela `professores`, com `cursos.professor_id` como FK.

---

## 6. Entrega

O repositório do GitHub contém:

| Item | Local |
|---|---|
| Código PHP | raiz, `includes/`, `estudantes/`, `cursos/` |
| Scripts SQL | `database/schema.sql` |
| README com instruções de execução | `README.md` |
| Documentação técnica | `docs/DOCUMENTACAO.md` e `docs/DOCUMENTACAO.pdf` |
| Diagramas | `docs/fluxograma-cadastro.svg`, `docs/modelo-logico.svg` |
| Evidências dos testes | `docs/evidencias/saida-dos-testes.txt` (e prints, se adicionados) |
