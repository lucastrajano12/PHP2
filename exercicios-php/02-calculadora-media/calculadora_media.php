<?php
/*
EXERCÍCIO 2 — CALCULADORA DE MÉDIA

ANÁLISE ANTES DO CÓDIGO
- Chegam pelo formulário (POST): nome, nota1 e nota2.
- Precisam ser convertidos para número: nota1 e nota2 (chegam como
  texto; aceitamos vírgula ou ponto como separador decimal, ex.: 7,5).
- Momento da validação: logo depois de receber os dados e ANTES de
  calcular a média. Se alguma nota estiver fora de 0 a 10, a média
  e a situação NÃO são calculadas.
- Ordem das condições da situação: da maior faixa para a menor
    média >= 7         -> APROVADO
    média >= 4 (e < 7) -> RECUPERAÇÃO
    senão              -> REPROVADO
  Como o primeiro if já trata quem tem 7 ou mais, o elseif só é
  avaliado para médias menores que 7.
- Permanecem nos campos após o envio: nome, nota1 e nota2.
*/

# Variáveis da aplicação
$nome  = "";
$nota1 = "";
$nota2 = "";

$erros    = [];
$media    = null;
$situacao = "";

# Converte o texto digitado em número (aceita "7,5" ou "7.5").
# Retorna null quando o valor não é numérico.
function converterNota($valor) {
    $valor = str_replace(",", ".", trim($valor));

    if ($valor === "" || !is_numeric($valor)) {
        return null;
    }

    return (float) $valor;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    # Recebe os dados
    $nome  = trim($_POST["nome"] ?? "");
    $nota1 = trim($_POST["nota1"] ?? "");
    $nota2 = trim($_POST["nota2"] ?? "");

    # Converte as notas para número
    $n1 = converterNota($nota1);
    $n2 = converterNota($nota2);

    # Validação (antes de qualquer cálculo)
    if ($nome === "") {
        $erros[] = "Informe o nome do aluno.";
    }

    if ($n1 === null || $n1 < 0 || $n1 > 10) {
        $erros[] = "Nota inválida: a 1ª nota deve estar entre 0 e 10.";
    }

    if ($n2 === null || $n2 < 0 || $n2 > 10) {
        $erros[] = "Nota inválida: a 2ª nota deve estar entre 0 e 10.";
    }

    # Processamento: só acontece com dados válidos
    if (count($erros) === 0) {

        $media = ($n1 + $n2) / 2;

        if ($media >= 7) {
            $situacao = "APROVADO";
        } elseif ($media >= 4) {
            $situacao = "RECUPERAÇÃO";
        } else {
            $situacao = "REPROVADO";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Média</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 520px; margin: 30px auto; }
        input { padding: 6px; width: 260px; }
        .erro { color: #b00020; }
        .resultado { background: #eef3fb; border: 1px solid #9ab; padding: 10px 16px; }
    </style>
</head>

<body>

    <h1>Calculadora de Média</h1>

    <form method="POST">

        <label for="nome">Nome do aluno:</label><br>
        <input type="text" id="nome" name="nome"
               value="<?= htmlspecialchars($nome, ENT_QUOTES, "UTF-8") ?>">

        <br><br>

        <label for="nota1">Nota 1 (0 a 10):</label><br>
        <input type="text" id="nota1" name="nota1"
               value="<?= htmlspecialchars($nota1, ENT_QUOTES, "UTF-8") ?>">

        <br><br>

        <label for="nota2">Nota 2 (0 a 10):</label><br>
        <input type="text" id="nota2" name="nota2"
               value="<?= htmlspecialchars($nota2, ENT_QUOTES, "UTF-8") ?>">

        <br><br>

        <button type="submit">Calcular média</button>

    </form>

    <?php if (count($erros) > 0): ?>
        <div class="erro">
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= htmlspecialchars($erro, ENT_QUOTES, "UTF-8") ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($media !== null): ?>
        <div class="resultado">
            <h2>Resultado</h2>
            <p><strong>Aluno:</strong> <?= htmlspecialchars($nome, ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Média:</strong> <?= number_format($media, 2, ",", ".") ?></p>
            <p><strong>Situação:</strong> <?= $situacao ?></p>
        </div>
    <?php endif; ?>

</body>

</html>
