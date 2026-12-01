<?php
/*
EXERCÍCIO DA NOITE — CADASTRO DE PRODUTOS NO BANCO DE DADOS

ANÁLISE ANTES DO CÓDIGO
- Dados que chegam pelo formulário (POST): nome, categoria, preco e quantidade.
- Campos obrigatórios: nome e categoria (não podem ficar vazios).
- Valores que precisam ser convertidos:
    preco      -> número decimal (aceita "250,00", "1.250,90" ou "250.00")
    quantidade -> número inteiro
- Regras validadas ANTES da gravação:
    nome preenchido | categoria preenchida | preço > 0 | quantidade >= 0 (inteira)
- Dados que continuam no formulário em caso de erro: os quatro campos.
- Parâmetros nomeados do INSERT: :nome, :categoria, :preco, :quantidade
  (o id é AUTO_INCREMENT e não entra no INSERT).
- Momento de acesso ao banco: SOMENTE depois que todos os dados forem
  validados. Com qualquer erro, o banco nem é conectado.

FLUXO
FORMULÁRIO -> POST -> RECEBER -> VALIDAR -> válidos?
    NÃO -> mostrar erros (valores continuam no formulário)
    SIM -> PREPARE -> BIND -> EXECUTE (INSERT) -> banco de dados
*/

# Variáveis da aplicação (valores exibidos nos campos)
$nome       = "";
$categoria  = "";
$preco      = "";
$quantidade = "";

$erros    = [];   # lista de dados inválidos
$sucesso  = "";   # mensagem de confirmação

# Converte o preço digitado para número.
# Retorna null quando o texto não é um número válido.
function converterPreco($texto) {
    $texto = trim($texto);

    # Formato brasileiro: ponto de milhar e vírgula decimal
    if (strpos($texto, ",") !== false) {
        $texto = str_replace(".", "", $texto);
        $texto = str_replace(",", ".", $texto);
    }

    return is_numeric($texto) ? (float) $texto : null;
}

# 1) O formulário foi enviado?
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    # 2) RECEBER os dados e remover espaços desnecessários
    $nome       = trim($_POST["nome"] ?? "");
    $categoria  = trim($_POST["categoria"] ?? "");
    $preco      = trim($_POST["preco"] ?? "");
    $quantidade = trim($_POST["quantidade"] ?? "");

    # Tratamento dos valores numéricos
    $preco_num      = converterPreco($preco);
    $quantidade_num = filter_var($quantidade, FILTER_VALIDATE_INT);

    # 3) VALIDAR (todas as regras, para mostrar todos os erros juntos)
    if ($nome === "") {
        $erros[] = "O nome do produto é obrigatório.";
    }

    if ($categoria === "") {
        $erros[] = "A categoria é obrigatória.";
    }

    if ($preco_num === null || $preco_num <= 0) {
        $erros[] = "O preço deve ser um número maior que zero.";
    }

    if ($quantidade_num === false || $quantidade_num < 0) {
        $erros[] = "A quantidade em estoque deve ser um número inteiro e não pode ser negativa.";
    }

    # 4) Dados válidos? Só então o banco é acessado
    if (count($erros) === 0) {

        try {
            require_once "conexao.php";

            # PREPARE: o SQL tem apenas parâmetros nomeados,
            # nenhum valor do formulário é concatenado no comando
            $sql = "INSERT INTO produtos (nome, categoria, preco, quantidade)
                    VALUES (:nome, :categoria, :preco, :quantidade)";

            $stmt = $pdo->prepare($sql);

            # BIND: liga cada parâmetro ao seu valor tratado
            $stmt->bindValue(":nome", $nome, PDO::PARAM_STR);
            $stmt->bindValue(":categoria", $categoria, PDO::PARAM_STR);
            $stmt->bindValue(":preco", number_format($preco_num, 2, ".", ""), PDO::PARAM_STR);
            $stmt->bindValue(":quantidade", $quantidade_num, PDO::PARAM_INT);

            # EXECUTE: grava o produto na tabela
            $stmt->execute();

            $id = $pdo->lastInsertId();

            $sucesso = "Produto cadastrado com sucesso! (ID {$id}: "
                     . "{$nome} | {$categoria} | R$ "
                     . number_format($preco_num, 2, ",", ".")
                     . " | {$quantidade_num} un.)";

            # Limpa o formulário para o próximo cadastro
            $nome = $categoria = $preco = $quantidade = "";

        } catch (PDOException $e) {
            # Não mostra detalhes técnicos ao usuário
            $erros[] = "Não foi possível salvar o produto. Verifique a conexão com o banco de dados.";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 540px; margin: 30px auto; }
        input { padding: 6px; width: 280px; }
        .erro { color: #b00020; }
        .sucesso { color: #1b6e20; font-weight: bold; }
    </style>
</head>

<body>

    <h1>Cadastro de Produtos</h1>

    <form method="POST">

        <label for="nome">Nome do produto:</label><br>
        <input type="text" id="nome" name="nome"
               value="<?= htmlspecialchars($nome, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="categoria">Categoria:</label><br>
        <input type="text" id="categoria" name="categoria"
               value="<?= htmlspecialchars($categoria, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="preco">Preço (R$):</label><br>
        <input type="text" id="preco" name="preco" placeholder="Ex.: 250,00"
               value="<?= htmlspecialchars($preco, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="quantidade">Quantidade em estoque:</label><br>
        <input type="number" id="quantidade" name="quantidade"
               value="<?= htmlspecialchars($quantidade, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <button type="submit">Cadastrar produto</button>

    </form>

    <?php if (count($erros) > 0): ?>
        <div class="erro">
            <p><strong>Dados inválidos. O produto não foi gravado:</strong></p>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= htmlspecialchars($erro, ENT_QUOTES, "UTF-8") ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($sucesso !== ""): ?>
        <p class="sucesso"><?= htmlspecialchars($sucesso, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

</body>

</html>
