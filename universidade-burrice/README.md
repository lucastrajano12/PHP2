# 💡 UFB - Universidade Federal da Burrice

**Projeto Final – My Crazy University (PHP + MySQL)**

**Integrante:** Lucas Silva
**Tema:** sátira de um futuro em que o óbvio virou matéria de faculdade (inspirada no filme *Idiocracia*)
**Slogan:** *Ensinando o óbvio, devagar e com letras grandes.*

## Descrição

Sistema web de uma universidade fictícia que ensina o básico num futuro em que ninguém lembra como ligar uma lâmpada. O sistema controla os **Estudantes** e os **Cursos**, com regras de negócio próprias do tema (vagas, nível de raciocínio mínimo, formatura, estudantes perdidos).

## Tecnologias

- PHP 8+ (puro, estilo procedural, sem framework)
- MySQL / MariaDB com PDO (`prepare()`, `bindValue()`, `execute()`, `fetch()`)
- HTML5 e CSS3 (sem bibliotecas), fontes Google Fonts (Bowlby One e Nunito)

## Funcionalidades

**Área pública (visitante/aluno):** página inicial, página institucional, consulta de cursos (somente leitura, com pesquisa, filtro, ordenação e paginação) e Vestibular da Burrice.

**Área da Secretaria (com login):** CRUD de Estudantes, CRUD de Cursos, Dashboard e Carteirinha.

- Página inicial e página institucional
- 2 CRUDs completos: **Estudantes** e **Cursos** (cadastrar, consultar, editar, excluir com confirmação), com cadastro, edição e exclusão restritos à Secretaria
- Pesquisa com `LIKE` (parcial), filtros (curso, status, disponibilidade), ordenação e paginação (`LIMIT`/`OFFSET`) que preservam os parâmetros
- **Dashboard** (`dashboard.php`): indicadores, estudantes por status, ocupação por curso, ranking e últimos cadastros (`COUNT`, `SUM`, `AVG`, `GROUP BY`, `JOIN`)
- **Vestibular da Burrice** (`vestibular.php`): questionário POST validado que calcula o nível e consulta os cursos compatíveis
- **Carteirinha de Estudante** (`estudantes/carteirinha.php`): página imprimível gerada a partir do banco
- Validação no servidor com mensagens claras e proteção contra XSS (`htmlspecialchars`)

## Acesso da Secretaria

Clique em **Secretaria** no menu e entre com o usuário e a senha da Secretaria, informados pelo autor na apresentação (não ficam escritos neste repositório).

A senha fica gravada como hash (`password_hash`) em `includes/funcoes.php` e é conferida com `password_verify()`. Para desligar o login e liberar tudo, troque `AREA_RESTRITA_ATIVA` para `false` nesse arquivo.

## Documentação (Parte 2)

- `docs/DOCUMENTACAO.pdf` (ou `docs/DOCUMENTACAO.md`): arquitetura, CRUDs, modelo do banco, dicionário de dados, 5 regras de negócio, 6 testes com evidências, falha identificada e análise crítica.
- `docs/fluxograma-cadastro.svg`: caminho dos dados, do formulário ao banco.
- `docs/modelo-logico.svg`: tabelas, PK, FK e cardinalidade.
- `docs/evidencias/saida-dos-testes.txt`: saída real dos testes.

## Carga de dados

O arquivo `database/schema.sql` cria a estrutura (tabelas, chaves e restrições) e já faz a **carga inicial de dados**: 14 cursos e 26 estudantes de exemplo. Reimportar o arquivo restaura o banco ao estado inicial.

## Como executar (XAMPP)

1. Instale o [XAMPP](https://www.apachefriends.org/) e abra o **XAMPP Control Panel**.
2. Clique em **Start** em **Apache** e em **MySQL**.
3. Copie a pasta `universidade-burrice` para `C:\xampp\htdocs\` (Windows) ou `/opt/lampp/htdocs/` (Linux).
4. Acesse **http://localhost/phpmyadmin**, clique em **Importar**, escolha o arquivo `database/schema.sql` e clique em **Importar** (ele cria o banco `universidade_burrice`, as tabelas e dados de exemplo).
5. Confira a conexão em `includes/conexao.php` (padrão do XAMPP: usuário `root`, senha vazia). Se o seu MySQL tem senha, altere a variável `$senha`.
6. Abra **http://localhost/universidade-burrice/** no navegador.

> Editor: pode usar o VS Code para editar os arquivos; o XAMPP só serve para rodar o Apache e o MySQL.

## Estrutura de arquivos

```
universidade-burrice/
├── index.php               Página inicial
├── institucional.php       Página institucional
├── login.php / logout.php  Entrada e saída da Secretaria
├── dashboard.php           Dashboard (restrito)
├── vestibular.php          Vestibular da Burrice
├── includes/
│   ├── conexao.php         Conexão PDO
│   ├── funcoes.php         Escape (e), mensagens, paginação e validações
│   ├── header.php          Cabeçalho, menu e letreiro
│   └── footer.php          Rodapé
├── estudantes/             CRUD 1 (index, cadastrar, editar, excluir, carteirinha, _form)
├── cursos/                 CRUD 2 (index, cadastrar, editar, excluir, _form)
├── assets/css/style.css    Identidade visual
├── assets/img/favicon.svg
├── database/schema.sql     Criação do banco + dados de exemplo
└── docs/                   Documentação sistêmica (Parte 2)
```

## Regras de negócio

1. Cada curso tem limite de vagas; estudantes **Perdidos** liberam a vaga.
2. Curso com estudantes não pode ser excluído (PHP + `FOREIGN KEY ... ON DELETE RESTRICT`).
3. O e-mail de cada estudante é único.
4. Só pode ficar **Formado** quem tem nível de raciocínio 7 ou mais.
5. O estudante precisa ter o nível mínimo de raciocínio exigido pelo curso.
