<?php
/*
EXERCÍCIO 3 — SIMULADOR DE PEDIDO

ANÁLISE ANTES DO CÓDIGO
- Dados do formulário (POST): cliente, produto, preco, quantidade e
  tipo_cliente (comum ou premium).
- Precisam ser convertidos:
    preco      -> número decimal (aceita "199,90" ou "199.90")
    quantidade -> número inteiro
- Regras que dependem de condições:
    validação: cliente e produto preenchidos; preço > 0;
               quantidade > 0; tipo comum ou premium
    desconto por valor: < 200 -> 0% | >= 200 -> 5% | >= 500 -> 10%
    cliente premium: + 2% somado ao desconto por valor
- Valores calculados: subtotal, percentual total de desconto,
  valor do desconto e valor final.
- Em caso de erro, todos os valores digitados voltam ao formulário.
*/

# Variáveis da aplicação
$cliente      = "";
$produto      = "";
$preco        = "";
$quantidade   = "";
$tipo_cliente = "comum";

$erros  = [];
$pedido = null;   # guarda o resumo quando o pedido é válido

# Formata valores em reais com duas casas decimais
function formatarMoeda($valor) {
    return "R$ " . number_format($valor, 2, ",", ".");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    # Recebendo os dados
    $cliente      = trim($_POST["cliente"] ?? "");
    $produto      = trim($_POST["produto"] ?? "");
    $preco        = trim($_POST["preco"] ?? "");
    $quantidade   = trim($_POST["quantidade"] ?? "");
    $tipo_cliente = $_POST["tipo_cliente"] ?? "comum";

    # Conversões
    # Preço: "1.250,90" ou "250,90" (padrão brasileiro) ou "250.90"
    $preco_num = $preco;
    if (strpos($preco_num, ",") !== false) {
        $preco_num = str_replace(".", "", $preco_num);   # remove milhar
        $preco_num = str_replace(",", ".", $preco_num);  # vírgula vira ponto
    }
    $preco_num = is_numeric($preco_num) ? (float) $preco_num : 0;
    $qtd_num   = filter_var($quantidade, FILTER_VALIDATE_INT);

    # Validação ANTES de qualquer cálculo
    if ($cliente === "") {
        $erros[] = "Informe o nome do cliente.";
    }

    if ($produto === "") {
        $erros[] = "Informe o produto desejado.";
    }

    if ($preco_num <= 0) {
        $erros[] = "O preço unitário deve ser maior que zero.";
    }

    if ($qtd_num === false || $qtd_num <= 0) {
        $erros[] = "A quantidade deve ser um número inteiro maior que zero.";
    }

    if ($tipo_cliente !== "comum" && $tipo_cliente !== "premium") {
        $erros[] = "Selecione um tipo de cliente válido.";
        $tipo_cliente = "comum";
    }

    # Processamento (somente com dados válidos)
    if (count($erros) === 0) {

        # 1) Valor da compra
        $subtotal = $preco_num * $qtd_num;

        # 2) Desconto pelo valor da compra (da maior faixa para a menor)
        if ($subtotal >= 500) {
            $percentual = 10;
        } elseif ($subtotal >= 200) {
            $percentual = 5;
        } else {
            $percentual = 0;
        }

        # 3) Cliente premium ganha mais 2%
        if ($tipo_cliente === "premium") {
            $percentual += 2;
        }

        # 4) Valores finais
        $valor_desconto = $subtotal * $percentual / 100;
        $valor_final    = $subtotal - $valor_desconto;

        $pedido = [
            "cliente"        => $cliente,
            "produto"        => $produto,
            "tipo"           => $tipo_cliente,
            "preco"          => $preco_num,
            "quantidade"     => $qtd_num,
            "subtotal"       => $subtotal,
            "percentual"     => $percentual,
            "valor_desconto" => $valor_desconto,
            "valor_final"    => $valor_final,
        ];
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador de Pedido</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 560px; margin: 30px auto; }
        input, select { padding: 6px; width: 260px; }
        .erro { color: #b00020; }
        table { border-collapse: collapse; margin-top: 10px; }
        td { border: 1px solid #ccc; padding: 6px 12px; }
        td:first-child { font-weight: bold; background: #f4f4f4; }
    </style>
</head>

<body>

    <h1>Simulador de Pedido</h1>

    <form method="POST">

        <label for="cliente">Nome do cliente:</label><br>
        <input type="text" id="cliente" name="cliente"
               value="<?= htmlspecialchars($cliente, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="produto">Produto:</label><br>
        <input type="text" id="produto" name="produto"
               value="<?= htmlspecialchars($produto, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="preco">Preço unitário (R$):</label><br>
        <input type="text" id="preco" name="preco"
               value="<?= htmlspecialchars($preco, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="quantidade">Quantidade:</label><br>
        <input type="number" id="quantidade" name="quantidade"
               value="<?= htmlspecialchars($quantidade, ENT_QUOTES, "UTF-8") ?>">
        <br><br>

        <label for="tipo_cliente">Tipo de cliente:</label><br>
        <select id="tipo_cliente" name="tipo_cliente">
            <option value="comum" <?= $tipo_cliente === "comum" ? "selected" : "" ?>>Comum</option>
            <option value="premium" <?= $tipo_cliente === "premium" ? "selected" : "" ?>>Premium</option>
        </select>
        <br><br>

        <button type="submit">Simular pedido</button>

    </form>

    <?php if (count($erros) > 0): ?>
        <div class="erro">
            <p><strong>Existem informações inválidas:</strong></p>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= htmlspecialchars($erro, ENT_QUOTES, "UTF-8") ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($pedido !== null): ?>
        <h2>Resumo do pedido</h2>
        <table>
            <tr><td>Cliente</td><td><?= htmlspecialchars($pedido["cliente"], ENT_QUOTES, "UTF-8") ?> (<?= $pedido["tipo"] ?>)</td></tr>
            <tr><td>Produto</td><td><?= htmlspecialchars($pedido["produto"], ENT_QUOTES, "UTF-8") ?></td></tr>
            <tr><td>Preço unitário</td><td><?= formatarMoeda($pedido["preco"]) ?></td></tr>
            <tr><td>Quantidade</td><td><?= $pedido["quantidade"] ?></td></tr>
            <tr><td>Subtotal</td><td><?= formatarMoeda($pedido["subtotal"]) ?></td></tr>
            <tr><td>Desconto total</td><td><?= $pedido["percentual"] ?>%</td></tr>
            <tr><td>Valor do desconto</td><td><?= formatarMoeda($pedido["valor_desconto"]) ?></td></tr>
            <tr><td>Valor final a pagar</td><td><strong><?= formatarMoeda($pedido["valor_final"]) ?></strong></td></tr>
        </table>
    <?php endif; ?>

</body>

</html>
