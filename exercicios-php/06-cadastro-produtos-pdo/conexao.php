<?php
/*
 * conexao.php
 * Cria a conexão com o MySQL usando PDO.
 * Ajuste usuário e senha conforme o seu ambiente
 * (no XAMPP o padrão é usuário "root" e senha vazia).
 */

$host    = "localhost";
$banco   = "loja";
$usuario = "root";
$senha   = "";

$dsn = "mysql:host={$host};dbname={$banco};charset=utf8mb4";

$pdo = new PDO($dsn, $usuario, $senha, [
    // Erros do banco viram exceções (tratadas com try/catch)
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Resultados de consultas como array associativo
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Usa prepared statements reais do MySQL
    PDO::ATTR_EMULATE_PREPARES   => false,
]);
