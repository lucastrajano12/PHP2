<?php
/**
 * estudantes/editar.php - UPDATE: identifica pelo ID, busca no banco, preenche o formulário,
 * valida e executa o UPDATE.
 */
require_once '../includes/conexao.php';
require_once '../includes/funcoes.php';
exigirLogin('../');

$id = lerId();
if ($id === 0) {
    flash('erro', 'Estudante inválido.');
    redirecionar('index.php');
}

// Busca o registro atual
$st = $pdo->prepare('SELECT nome, email, idade, nivel_raciocinio, status, curso_id, data_ingresso FROM estudantes WHERE id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$dados = $st->fetch();
if (!$dados) {
    flash('erro', 'Estudante não encontrado. Ele pode já ter sido removido.');
    redirecionar('index.php');
}

$cursos = $pdo->query('SELECT id, nome, nivel_minimo FROM cursos ORDER BY nome')->fetchAll();
$erros  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$dados, $erros] = validarEstudante($pdo, $_POST, $id);   // $id evita acusar "e-mail duplicado" dele mesmo

    if (!$erros) {
        try {
            $sql = 'UPDATE estudantes
                    SET nome = :nome, email = :email, idade = :idade, nivel_raciocinio = :nivel,
                        status = :status, curso_id = :curso, data_ingresso = :data
                    WHERE id = :id';
            $st = $pdo->prepare($sql);
            $st->bindValue(':nome',   $dados['nome'],                PDO::PARAM_STR);
            $st->bindValue(':email',  $dados['email'],               PDO::PARAM_STR);
            $st->bindValue(':idade',  (int) $dados['idade'],         PDO::PARAM_INT);
            $st->bindValue(':nivel',  (int) $dados['nivel_raciocinio'], PDO::PARAM_INT);
            $st->bindValue(':status', $dados['status'],              PDO::PARAM_STR);
            $st->bindValue(':curso',  (int) $dados['curso_id'],      PDO::PARAM_INT);
            $st->bindValue(':data',   $dados['data_ingresso'],       PDO::PARAM_STR);
            $st->bindValue(':id',     $id,                           PDO::PARAM_INT);
            $st->execute();

            flash('sucesso', 'Dados de "' . $dados['nome'] . '" atualizados com sucesso.');
            redirecionar('index.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros[] = ($ex->getCode() === '23000')
                ? 'O banco recusou a alteração (e-mail duplicado ou curso inexistente).'
                : 'Erro inesperado ao salvar. Tente novamente.';
        }
    }
}

$raiz = '../';
$titulo = 'Editar estudante';
$menuAtivo = 'estudantes';
$textoBotao = 'Salvar alterações';
require '../includes/header.php';
?>
<div class="titulo-pagina"><h1>Editar estudante #<?= $id ?></h1></div>
<?php require '_form.php'; ?>
<?php require '../includes/footer.php'; ?>
