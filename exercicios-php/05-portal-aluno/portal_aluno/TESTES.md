# Portal do Aluno — Registro de Testes

**Disciplina:** Tecnologias para Internet
**Ambiente:** PHP 8.3, servidor embutido (`php -S localhost:8000` dentro de `portal_aluno/`). Também funciona no XAMPP: `http://localhost/portal_aluno/index.php`.

## 1. Organização do projeto

| Arquivo recebido | Papel no sistema | Arquivo final |
| --- | --- | --- |
| `pagina_inicial.php` | Página de entrada | `index.php` |
| `formulario_aluno.php` | Formulário de cadastro | `cadastro.php` |
| `acao_cadastrar.php` | Recebe e valida o POST | `processar_cadastro.php` |
| `visualizar_resultado.php` | Exibe os dados da sessão | `resultado.php` |
| `encerrar.php` | Encerra a sessão | `logout.php` |
| `layout_topo.php` | HTML inicial reutilizado | `includes/cabecalho.php` |
| `layout_base.php` | HTML final reutilizado | `includes/rodape.php` |
| `utilitarios.php` | Funções reutilizáveis | `includes/funcoes.php` |

As páginas principais ficam na raiz e carregam os componentes com o caminho `includes/...`. O cabeçalho e o rodapé usam `include`, e as funções usam `require_once`. Os 26 TODOs foram implementados, incluindo o bônus `limparTexto()`, que trata o nome em `processar_cadastro.php`.

## 2. Bateria de testes

| Nº | Ação de teste | Resultado esperado | Resultado obtido | Status |
| --- | --- | --- | --- | --- |
| 1 | Abrir `index.php` | Título, links e rodapé visíveis | Cabeçalho "Portal do Aluno - Senac", links Cadastrar / Consultar / Sair e rodapé exibidos | ✅ OK |
| 2 | Enviar nome vazio (só espaços) | Erro de nome obrigatório | "O nome é obrigatório." e e-mail e idade continuaram preenchidos | ✅ OK |
| 3 | Enviar e-mail `teste` / `mariana.com` | Erro de e-mail inválido | "Informe um e-mail válido." | ✅ OK |
| 4 | Enviar idade `0` | Erro de idade inválida | "A idade deve ser um número inteiro maior que zero." | ✅ OK |
| 5 | Enviar `Ana Souza`, `ana@senac.br`, `22` | Cadastro exibido no resultado | "Cadastro realizado com sucesso!" com nome, e-mail e idade | ✅ OK |
| 6 | Atualizar a página de resultado | Dados continuam, mensagem some | Dados continuaram e a mensagem não apareceu de novo | ✅ OK |
| 7 | Clicar em **Encerrar sessão** e abrir o resultado | Nenhum cadastro na sessão | Redirecionou para `index.php`; resultado mostra "Nenhum aluno cadastrado nesta sessão." | ✅ OK |
| 8 | Enviar `<h1>Ana</h1>` como nome | Texto literal, sem criar título | Exibiu `<h1>Ana</h1>` como texto (HTML gerado: `&lt;h1&gt;Ana&lt;/h1&gt;`) | ✅ OK |
| 9 | Nome `Mariana Oliveira`, e-mail `mariana.com`, idade `21` | Volta ao formulário com valores preservados | Os três campos voltaram preenchidos com o que foi digitado | ✅ OK |

### Testes extras

| Ação | Resultado obtido | Status |
| --- | --- | --- |
| Abrir `processar_cadastro.php` direto no navegador (GET) | Redirecionou para `cadastro.php` sem processar nada | ✅ OK |
| Atualizar `cadastro.php` depois de um erro | A mensagem de erro e os dados antigos não aparecem de novo | ✅ OK |
| Nome com espaços nas pontas (`" Ana Souza "`) | Gravado como `Ana Souza` (função `limparTexto`) | ✅ OK |

**Resultado: 9 de 9 testes aprovados.**

## 3. Explicando a implementação

**1. Por que algumas operações precisam ser executadas antes de qualquer HTML?**
`session_start()` e `header("Location: ...")` enviam cabeçalhos HTTP: o cookie da sessão e o redirecionamento. Os cabeçalhos são enviados antes do corpo da página. Se algum HTML ou `echo` já tiver sido enviado, o PHP não consegue mais alterá-los e gera o aviso "headers already sent".

**2. Qual a vantagem de usar componentes compartilhados?**
O cabeçalho e o rodapé ficam escritos em um único lugar e são reaproveitados com `include` em todas as páginas. Isso evita duplicar código e mantém o mesmo visual. Uma mudança no título ou no rodapé vale para o portal inteiro de uma vez.

**3. Por que as informações do estudante continuam disponíveis após um redirecionamento?**
Os dados ficam em `$_SESSION`, que é guardada no servidor. O navegador mantém apenas o identificador da sessão, no cookie `PHPSESSID`. A cada nova página, `session_start()` usa esse identificador para recuperar os dados, mesmo depois de um `header("Location: ...")`.

**4. Como a mensagem de sucesso aparece só uma vez?**
Ela funciona como uma *flash message*. Em `resultado.php`, a mensagem é lida para uma variável e logo depois apagada com `unset($_SESSION["mensagem"])`. Na próxima atualização ela não existe mais, mas `$_SESSION["aluno"]` continua lá.

**5. Qual a diferença entre remover uma informação específica e encerrar a sessão?**
`unset($_SESSION["mensagem"])` apaga só aquela chave e mantém o resto da sessão, como o aluno cadastrado. `session_unset()` limpa todas as variáveis da sessão, e `session_destroy()` destrói a sessão no servidor. O logout usa os dois.

**6. Por que não confiar diretamente nas informações enviadas por um formulário?**
O usuário pode enviar qualquer coisa: campos vazios, formatos errados, valores fora da faixa ou código HTML/JavaScript. Por isso os dados são limpos com `trim`/`limparTexto` e validados com `filter_input`, `FILTER_VALIDATE_EMAIL` e `FILTER_VALIDATE_INT` antes de serem aceitos. Na exibição, são escapados com `htmlspecialchars(..., ENT_QUOTES, "UTF-8")`, o que impede ataques XSS (teste 8).

### Perguntas extras do README

- **Por que usar `require_once` em funções?** O arquivo de funções é carregado uma única vez. Se fosse carregado de novo, o PHP daria erro fatal por redeclarar `validarEmail()` e `limparTexto()`. Além disso, sem esse arquivo o processamento não funciona, e `require` para a execução se ele não for encontrado.
- **O que mudaria sem `exit` após `header()`?** O `header()` só avisa o navegador para ir a outra página; o script continua rodando. Sem `exit`, o código seguinte seria executado. Por exemplo, um cadastro inválido poderia seguir adiante e ser salvo como válido.
- **Diferença entre `unset($_SESSION["mensagem"])` e `session_destroy()`:** o primeiro remove só a mensagem; o segundo encerra a sessão inteira no servidor.
