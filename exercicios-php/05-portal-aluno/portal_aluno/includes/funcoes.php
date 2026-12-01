<?php
/*
 * includes/funcoes.php  (antigo utilitarios.php)
 * Funções reutilizáveis do Portal do Aluno.
 * Carregado com require_once em processar_cadastro.php.
 */

// [25] validarEmail(): devolve true se o formato do e-mail for
// válido e false se não for, usando o filtro nativo do PHP.
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// [26 - BÔNUS] limparTexto(): remove os espaços do início e do
// final do texto. Ex.: "  Maria Oliveira  " -> "Maria Oliveira".
// Usada no processamento do nome do estudante.
function limparTexto($texto) {
    return trim((string) $texto);
}
