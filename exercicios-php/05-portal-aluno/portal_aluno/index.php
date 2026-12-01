<?php
// index.php  (antigo pagina_inicial.php)

// [01] Inicia ou recupera a sessão ANTES de qualquer HTML.
session_start();

// [02] Carrega o cabeçalho compartilhado da pasta includes.
include "includes/cabecalho.php";
?>
<h2>Portal do Aluno</h2>
<p>Bem-vindo ao sistema de cadastro do Senac!</p>
<p><a href="cadastro.php">Cadastrar aluno</a></p>
<p><a href="resultado.php">Consultar meu cadastro</a></p>
<p><a href="logout.php">Sair</a></p>
<?php
// [03] Carrega o rodapé compartilhado (fecha body e html).
include "includes/rodape.php";
?>
