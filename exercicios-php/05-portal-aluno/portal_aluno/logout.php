<?php
// logout.php  (antigo encerrar.php)

// [21] Recupera a sessão atual do usuário.
session_start();

// [22] Remove todas as variáveis da sessão (aluno, mensagens...).
session_unset();

// [23] Destrói a sessão no servidor.
session_destroy();

// [24] Volta para a página inicial e encerra o script.
header("Location: index.php");
exit;
