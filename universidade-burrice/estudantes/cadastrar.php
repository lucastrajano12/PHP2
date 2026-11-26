<?php
/**
 * estudantes/cadastrar.php - CREATE: exibe o formulário (GET) e grava (POST).
 */
require_once '../includes/conexao.php';
require_once '../includes/funcoes.php';
exigirLogin('../');

$cursos = $pdo->query('SELECT id, nome, nivel_minimo FROM cursos ORDER BY nome')->fetchAll();
$erros  = [];
$dados  = [
    'nome' => '', 'email' => '', 'idade' => '', 'nivel_raciocinio' => '',
    'status' => 'Cursando', 'curso_id' => '', 'data_ingresso' => date('Y-m-d'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$dados, $erros] = validarEstudante($pdo, $_POST);   // 1) valida

    if (!$erros) {                                           // 2) só grava se não houver erros
        try {
            $sql = 'INSERT INTO estudantes (nome, email, idade, nivel_raciocinio, status, curso_id, data_ingresso)
                    VALUES (:nome, :email, :idade, :nivel, :status, :curso, :data)';
            $st = $pdo->prepare($sql);
            $st->bindValue(':nome',   $dados['nome'],                PDO::PARAM_STR);
            $st->bindValue(':email',  $dados['email'],               PDO::PARAM_STR);
            $st->bindValue(':idade',  (int) $dados['idade'],         PDO::PARAM_INT);
            $st->bindValue(':nivel',  (int) $dados['nivel_raciocinio'], PDO::PARAM_INT);
            $st->bindValue(':status', $dados['status'],              PDO::PARAM_STR);
            $st->bindValue(':curso',  (int) $dados['curso_id'],      PDO::PARAM_INT);
            $st->bindValue(':data',   $dados['data_ingresso'],       PDO::PARAM_STR);
            $st->execute();

            flash('sucesso', 'Estudante "' . $dados['nome'] . '" cadastrado com sucesso. Bem-vindo(a) à UFB. A Josivalda já sabe seu nome.');
            redirecionar('index.php');                       // padrão Post/Redirect/Get: evita reenvio ao atualizar
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros[] = ($ex->getCode() === '23000')
                ? 'O banco recusou o cadastro (e-mail duplicado ou curso inexistente).'
                : 'Erro inesperado ao salvar. Tente novamente.';
        }
    }
}

$raiz = '../';
$titulo = 'Cadastrar estudante';
$menuAtivo = 'estudantes';
$textoBotao = 'Cadastrar estudante';
require '../includes/header.php';
?>
<div class="titulo-pagina"><h1>Novo estudante</h1></div>
<?php require '_form.php'; ?>
<?php require '../includes/footer.php'; ?>
