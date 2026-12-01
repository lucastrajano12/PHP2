<?php
// resultado.php  (antigo visualizar_resultado.php)

// [16] Inicia a sessão antes de exibir HTML.
session_start();

// [17] Recupera o aluno da sessão; null se não houver cadastro.
$aluno = $_SESSION["aluno"] ?? null;

// [18] Recupera a mensagem de sucesso e apaga SOMENTE ela
// (flash message): ao atualizar a página, o aluno continua,
// mas a mensagem não aparece de novo.
$mensagem = $_SESSION["mensagem"] ?? "";
unset($_SESSION["mensagem"]);

// [19] Carrega o cabeçalho.
include "includes/cabecalho.php";
?>
<h2>Resultado do cadastro</h2>
<?php if ($mensagem !== ""): ?>
    <p><?= htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php if ($aluno !== null): ?>
    <p>Nome: <?= htmlspecialchars($aluno["nome"], ENT_QUOTES, "UTF-8") ?></p>
    <p>E-mail: <?= htmlspecialchars($aluno["email"], ENT_QUOTES, "UTF-8") ?></p>
    <p>Idade: <?= (int) $aluno["idade"] ?></p>
<?php else: ?>
    <p>Nenhum aluno cadastrado nesta sessão.</p>
<?php endif; ?>
<p><a href="cadastro.php">Novo cadastro</a> | <a href="logout.php">Encerrar sessão</a></p>
<?php
// [20] Carrega o rodapé.
include "includes/rodape.php";
?>
