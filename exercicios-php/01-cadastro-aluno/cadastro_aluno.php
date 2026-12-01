<?php
/*
EXERCÍCIO 1 — CADASTRO DE ALUNO

ANÁLISE ANTES DO CÓDIGO
- Informações que chegam pelo formulário (POST): nome, curso e idade.
- Precisam ser validadas:
    nome  -> obrigatório (não pode ficar vazio depois do trim)
    idade -> precisa ser um número maior que zero
- Permanecem preenchidas após o envio: nome, curso e idade.

ETAPAS
ETAPA 1 -> Criar as variáveis da aplicação
ETAPA 2 -> Detectar o envio do formulário via POST
ETAPA 3 -> Receber os dados e limpar os espaços
ETAPA 4 -> Validar os campos
ETAPA 5 -> Montar o resumo (de forma segura) se os dados forem válidos
ETAPA 6 -> Devolver os valores para os campos do HTML
*/

# ETAPA 1 - Variáveis da aplicação
$nome  = "";
$curso = "";
$idade = "";

# Lista de erros encontrados e controle do resumo
$erros    = [];
$sucesso  = false;

# ETAPA 2 - Verifica se o usuário enviou o formulário
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    # ETAPA 3 - Recebe os dados (?? evita erro se o campo não vier)
    $nome  = trim($_POST["nome"] ?? "");
    $curso = trim($_POST["curso"] ?? "");
    $idade = trim($_POST["idade"] ?? "");

    # ETAPA 4 - Validações
    if ($nome === "") {
        $erros[] = "O nome do aluno é obrigatório.";
    }

    if (!is_numeric($idade) || (int) $idade <= 0) {
        $erros[] = "A idade deve ser um número maior que zero.";
    }

    # ETAPA 5 - Se não houve erro, o cadastro é válido
    if (count($erros) === 0) {
        $sucesso = true;
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 30px auto; }
        input { padding: 6px; width: 260px; }
        .erro { color: #b00020; }
        .resumo { background: #eef6ee; border: 1px solid #9c9; padding: 10px 16px; }
    </style>
</head>

<body>

    <h1>Cadastro de Aluno</h1>

    <!-- ETAPA 6 - Os valores digitados voltam para os campos -->
    <form method="POST">

        <label for="nome">Nome do aluno:</label><br>
        <input type="text" id="nome" name="nome"
               value="<?= htmlspecialchars($nome, ENT_QUOTES, "UTF-8") ?>">

        <br><br>

        <label for="curso">Curso:</label><br>
        <input type="text" id="curso" name="curso"
               value="<?= htmlspecialchars($curso, ENT_QUOTES, "UTF-8") ?>">

        <br><br>

        <label for="idade">Idade:</label><br>
        <input type="number" id="idade" name="idade"
               value="<?= htmlspecialchars($idade, ENT_QUOTES, "UTF-8") ?>">

        <br><br>

        <button type="submit">Cadastrar</button>

    </form>

    <?php if (count($erros) > 0): ?>
        <div class="erro">
            <p><strong>Existem dados inválidos:</strong></p>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= htmlspecialchars($erro, ENT_QUOTES, "UTF-8") ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <div class="resumo">
            <h2>Resumo do cadastro</h2>
            <p><strong>Nome:</strong> <?= htmlspecialchars($nome, ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Curso:</strong> <?= htmlspecialchars($curso !== "" ? $curso : "Não informado", ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Idade:</strong> <?= (int) $idade ?> anos</p>
        </div>
    <?php endif; ?>

</body>

</html>
