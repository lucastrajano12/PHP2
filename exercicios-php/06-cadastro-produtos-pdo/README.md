# Exercício da Noite — Cadastro de Produtos com PDO

| Arquivo | Descrição |
|---|---|
| `banco.sql` | Cria o banco `loja` e a tabela `produtos` (`id` é `AUTO_INCREMENT`) |
| `conexao.php` | Conexão PDO (XAMPP: usuário `root`, senha vazia; ajuste se precisar) |
| `cadastro_produto.php` | Formulário, validação e `INSERT` com prepared statement |

## Como executar

1. Rode o `banco.sql` no MySQL Workbench ou no phpMyAdmin.
2. Coloque a pasta no `htdocs` do XAMPP.
3. Acesse `cadastro_produto.php`.

**Regra:** primeiro validar, depois gravar. Se algum dado for inválido, o banco nem é acessado. O `INSERT` usa os parâmetros `:nome`, `:categoria`, `:preco` e `:quantidade` com `prepare` → `bindValue` → `execute`.

**Exemplo:** Teclado Mecânico, Informática, R$ 250,00, 10 unidades → "Produto cadastrado com sucesso!"
