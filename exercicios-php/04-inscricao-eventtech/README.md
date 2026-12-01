# Missão da Noite — Inscrição EventTech

`inscricao.php`: formulário "Inscrição — Workshop EventTech" com nome, e-mail, idade, cidade e curso.

Usa `$_POST`, `??`, `trim()`, `filter_var()` com `FILTER_VALIDATE_EMAIL`, `if/elseif/else`, `htmlspecialchars()` com `ENT_QUOTES`, e preserva os valores (inclusive o curso selecionado) quando há erro.

## Checklist de testes

| Teste | Esperado | Obtido |
|---|---|---|
| Nome vazio | "O nome é obrigatório." | ✅ |
| E-mail sem @ | "Informe um e-mail válido." | ✅ |
| Idade 15 | "A idade mínima é 16 anos." | ✅ |
| Cidade vazia | "Informe a cidade." | ✅ |
| Nenhum curso | "Selecione um curso." | ✅ |
| Tudo correto | "Inscrição realizada com sucesso!" com nome, cidade e curso | ✅ |
| Envio com erro | Os demais campos continuam preenchidos | ✅ |
