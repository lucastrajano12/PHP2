<?php
/**
 * conexao.php - Cria a conexão com o MySQL usando PDO.
 * Todos os outros arquivos fazem: require_once 'conexao.php'; e usam a variável $pdo.
 *
 * CONFIGURAÇÃO: se o seu MySQL tiver outra senha/usuário, altere as 4 linhas abaixo.
 * No XAMPP padrão: usuário "root" e senha vazia.
 */
$host    = 'localhost';
$banco   = 'universidade_burrice';
$usuario = 'root';
$senha   = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // erros viram exceções
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // fetch() retorna array associativo
            PDO::ATTR_EMULATE_PREPARES   => false,                    // prepared statements de verdade
        ]
    );
} catch (PDOException $e) {
    error_log('Erro de conexão: ' . $e->getMessage());
    http_response_code(500);
    die('<h1>Sem sinal com o banco de dados</h1><p>Verifique se o MySQL está ligado no XAMPP, se o script <code>database/schema.sql</code> foi importado e se os dados em <code>includes/conexao.php</code> estão corretos.</p>');
}
