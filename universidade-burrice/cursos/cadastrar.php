<?php
/** cursos/cadastrar.php - CREATE de curso. */
require_once '../includes/conexao.php';
require_once '../includes/funcoes.php';
exigirLogin('../');

$erros = [];
$dados = ['nome' => '', 'descricao' => '', 'vagas' => '', 'nivel_minimo' => '1'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$dados, $erros] = validarCurso($pdo, $_POST);

    if (!$erros) {
        try {
            $st = $pdo->prepare('INSERT INTO cursos (nome, descricao, vagas, nivel_minimo) VALUES (:nome, :descricao, :vagas, :nivel)');
            $st->bindValue(':nome',      $dados['nome'],           PDO::PARAM_STR);
            $st->bindValue(':descricao', $dados['descricao'],      PDO::PARAM_STR);
            $st->bindValue(':vagas',     (int) $dados['vagas'],    PDO::PARAM_INT);
            $st->bindValue(':nivel',     (int) $dados['nivel_minimo'], PDO::PARAM_INT);
            $st->execute();

            flash('sucesso', 'Curso "' . $dados['nome'] . '" cadastrado com sucesso. A Josivalda já mandou imprimir o cronograma.');
            redirecionar('index.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros[] = ($ex->getCode() === '23000')
                ? 'O banco recusou o cadastro (nome de curso duplicado).'
                : 'Erro inesperado ao salvar. Tente novamente.';
        }
    }
}

$raiz = '../';
$titulo = 'Cadastrar curso';
$menuAtivo = 'cursos';
$textoBotao = 'Cadastrar curso';
require '../includes/header.php';
?>
<div class="titulo-pagina"><h1>Novo curso</h1></div>
<?php require '_form.php'; ?>
<?php require '../includes/footer.php'; ?>
