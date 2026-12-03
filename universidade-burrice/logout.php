<?php
/** logout.php - Encerra a sessão da Secretaria. */
require_once 'includes/funcoes.php';

unset($_SESSION['admin']);
session_regenerate_id(true);
flash('sucesso', 'Você saiu da Secretaria.');
redirecionar('index.php');
