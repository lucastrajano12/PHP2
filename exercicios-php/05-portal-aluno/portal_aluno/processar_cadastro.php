<?php
// processar_cadastro.php  (antigo acao_cadastrar.php)
// Este arquivo não gera HTML: só processa e redireciona.

// [09] Inicia ou recupera a sessão.
session_start();

// [10] Importa as funções UMA ÚNICA VEZ (require_once evita
// carregar o arquivo de novo e redeclarar as funções).
require_once "includes/funcoes.php";

// [11] Só processa se os dados vieram por POST. Se alguém abrir
// este endereço direto no navegador (GET), volta para o cadastro.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.php");
    exit;
}

// [12] Recebimento dos dados com filter_input.
//  - nome: texto sem espaços nas pontas (limparTexto = bônus);
//          se não vier, filter_input devolve null -> vira "".
//  - email: FILTER_VALIDATE_EMAIL -> o e-mail, false (inválido)
//          ou null (campo não enviado).
//  - idade: FILTER_VALIDATE_INT -> o inteiro, false ou null.
$nome  = limparTexto(filter_input(INPUT_POST, "nome") ?? "");
$email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
$idade = filter_input(INPUT_POST, "idade", FILTER_VALIDATE_INT);

// [13] Validação na ordem de prioridade. $erro fica vazio
// quando não há nenhum problema.
$erro = "";

if ($nome === "") {
    $erro = "O nome é obrigatório.";
} elseif ($email === false || $email === null || !validarEmail($email)) {
    $erro = "Informe um e-mail válido.";
} elseif ($idade === false || $idade === null || $idade <= 0) {
    $erro = "A idade deve ser um número inteiro maior que zero.";
}

// [14] Cadastro inválido: guarda o erro e os valores digitados,
// volta ao formulário e interrompe a execução.
if ($erro !== "") {
    $_SESSION["erro"] = $erro;
    $_SESSION["dados_anteriores"] = [
        "nome"  => $nome,
        // valor bruto, para o aluno ver o que digitou e corrigir
        "email" => trim($_POST["email"] ?? ""),
        "idade" => trim($_POST["idade"] ?? ""),
    ];
    header("Location: cadastro.php");
    exit;
}

// [15] Cadastro válido: guarda o aluno (array associativo) e a
// mensagem de sucesso na sessão, vai para o resultado e encerra.
$_SESSION["aluno"] = [
    "nome"  => $nome,
    "email" => $email,
    "idade" => $idade,
];
$_SESSION["mensagem"] = "Cadastro realizado com sucesso!";

header("Location: resultado.php");
exit;
