<?php
/*
MISSÃO DA NOITE — SISTEMA DE INSCRIÇÃO PARA EVENTOS (EventTech)

ETAPA 1 -> Criação do formulário (Missão 1)
ETAPA 2 -> Criação das variáveis
ETAPA 3 -> Detecção do formulário via POST (Missão 2)
ETAPA 4 -> Receber as informações e limpar os dados com trim() (Missão 2)
ETAPA 5 -> Validações com if / elseif / else, na ordem pedida (Missão 3)
ETAPA 6 -> Mensagem de sucesso e exibição segura com htmlspecialchars() (Missão 4)
ETAPA 7 -> Devolver os valores para o HTML, inclusive no erro (Missão 5)
*/

# ETAPA 2 - Variáveis da aplicação
$nome   = "";
$email  = "";
$idade  = "";
$cidade = "";
$curso  = "";

# Cursos disponíveis (value do select => texto exibido)
$cursos = [
    "web" => "Desenvolvimento Web",
    "bd"  => "Banco de Dados",
    "ia"  => "Inteligência Artificial",
];

# Mensagem de erro ou de sucesso e controle do resultado
$mensagem = "";
$sucesso  = false;

# ETAPA 3 - Verifica se o participante clicou no botão de inscrição
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    # ETAPA 4 - Recebe os dados. Os nomes ("nome", "email"...) são
    # exatamente os atributos name do formulário. O ?? evita erro
    # caso algum campo não seja enviado.
    $nome   = $_POST["nome"] ?? "";
    $email  = $_POST["email"] ?? "";
    $idade  = $_POST["idade"] ?? "";
    $cidade = $_POST["cidade"] ?? "";
    $curso  = $_POST["curso"] ?? "";

    # Remove espaços do início e do final dos campos textuais
    $nome   = trim($nome);
    $email  = trim($email);
    $idade  = trim($idade);
    $cidade = trim($cidade);

    # ETAPA 5 - Validações, respeitando a ordem da Missão 3
    if ($nome === "") {
        $mensagem = "O nome é obrigatório.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "Informe um e-mail válido.";
    }
    elseif (filter_var($idade, FILTER_VALIDATE_INT) === false || (int) $idade < 16) {
        $mensagem = "A idade mínima é 16 anos.";
    }
    elseif ($cidade === "") {
        $mensagem = "Informe a cidade.";
    }
    elseif (!array_key_exists($curso, $cursos)) {
        $mensagem = "Selecione um curso.";
    }
    else {
        # ETAPA 6 - Tudo certo
        $mensagem = "Inscrição realizada com sucesso!";
        $sucesso  = true;
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrição — Workshop EventTech</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 30px auto; }
        input, select { padding: 6px; width: 280px; }
        .erro { color: #b00020; font-weight: bold; }
        .sucesso { color: #1b6e20; font-weight: bold; }
        .dados { background: #eef6ee; border: 1px solid #9c9; padding: 8px 16px; }
    </style>
</head>

<body>

    <!-- ETAPA 1 - Formulário (Missão 1) -->
    <h1>Inscrição — Workshop EventTech</h1>

    <!-- ETAPA 7 - value / selected devolvem o que foi digitado (Missão 5) -->
    <form method="POST">

        <label for="nome">Nome completo:</label><br>
        <input type="text" id="nome" name="nome"
               value="<?= htmlspecialchars($nome, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="email">E-mail:</label><br>
        <input type="text" id="email" name="email"
               value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="idade">Idade:</label><br>
        <input type="number" id="idade" name="idade"
               value="<?= htmlspecialchars($idade, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="cidade">Cidade:</label><br>
        <input type="text" id="cidade" name="cidade"
               value="<?= htmlspecialchars($cidade, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="curso">Curso desejado:</label><br>
        <select id="curso" name="curso">
            <option value="">-- Selecione um curso --</option>
            <?php foreach ($cursos as $valor => $texto): ?>
                <option value="<?= $valor ?>" <?= $curso === $valor ? "selected" : "" ?>>
                    <?= $texto ?>
                </option>
            <?php endforeach; ?>
        </select>
        <br><br>

        <button type="submit">Fazer inscrição</button>

    </form>

    <?php if ($mensagem !== ""): ?>
        <p class="<?= $sucesso ? "sucesso" : "erro" ?>">
            <?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <!-- ETAPA 6 - Exibição segura dos dados (Missão 4) -->
        <div class="dados">
            <p><strong>Participante:</strong> <?= htmlspecialchars($nome, ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Cidade:</strong> <?= htmlspecialchars($cidade, ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Curso:</strong> <?= htmlspecialchars($cursos[$curso], ENT_QUOTES, "UTF-8") ?></p>
        </div>
    <?php endif; ?>

</body>

</html>
