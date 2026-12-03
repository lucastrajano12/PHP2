<?php
/** cursos/editar.php - UPDATE de curso (busca pelo ID, preenche o formulário, valida, atualiza). */
require_once '../includes/conexao.php';
require_once '../includes/funcoes.php';
exigirLogin('../');

$id = lerId();
if ($id === 0) {
    flash('erro', 'Curso inválido.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT nome, descricao, vagas, nivel_minimo FROM cursos WHERE id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$dados = $st->fetch();
if (!$dados) {
    flash('erro', 'Curso não encontrado. Ele pode já ter sido removido.');
    redirecionar('index.php');
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$dados, $erros] = validarCurso($pdo, $_POST, $id);

    if (!$erros) {
        try {
            $st = $pdo->prepare('UPDATE cursos SET nome = :nome, descricao = :descricao, vagas = :vagas, nivel_minimo = :nivel WHERE id = :id');
            $st->bindValue(':nome',      $dados['nome'],           PDO::PARAM_STR);
            $st->bindValue(':descricao', $dados['descricao'],      PDO::PARAM_STR);
            $st->bindValue(':vagas',     (int) $dados['vagas'],    PDO::PARAM_INT);
            $st->bindValue(':nivel',     (int) $dados['nivel_minimo'], PDO::PARAM_INT);
            $st->bindValue(':id',        $id,                      PDO::PARAM_INT);
            $st->execute();

            flash('sucesso', 'Curso "' . $dados['nome'] . '" atualizado com sucesso.');
            redirecionar('index.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $erros[] = ($ex->getCode() === '23000')
                ? 'O banco recusou a alteração (nome de curso duplicado).'
                : 'Erro inesperado ao salvar. Tente novamente.';
        }
    }
}

$raiz = '../';
$titulo = 'Editar curso';
$menuAtivo = 'cursos';
$textoBotao = 'Salvar alterações';
require '../includes/header.php';
?>
<div class="titulo-pagina"><h1>Editar curso #<?= $id ?></h1></div>
<?php require '_form.php'; ?>
<?php require '../includes/footer.php'; ?>
