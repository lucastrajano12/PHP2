<?php
/**
 * cursos/excluir.php - DELETE de curso com confirmação.
 * Regra de negócio 2: curso com estudantes NÃO pode ser excluído.
 * Dupla proteção: checagem no PHP (mensagem amigável) + FOREIGN KEY ... ON DELETE RESTRICT no banco.
 */
require_once '../includes/conexao.php';
require_once '../includes/funcoes.php';
exigirLogin('../');

$id = lerId();
if ($id === 0) {
    flash('erro', 'Curso inválido.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT id, nome FROM cursos WHERE id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$curso = $st->fetch();
if (!$curso) {
    flash('erro', 'Curso não encontrado. Ele pode já ter sido removido.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT COUNT(*) FROM estudantes WHERE curso_id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$matriculados = (int) $st->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($matriculados > 0) {
        flash('erro', 'O curso "' . $curso['nome'] . '" ainda tem ' . $matriculados . ' estudante(s) e não pode ser excluído.');
        redirecionar('index.php');
    }
    try {
        $del = $pdo->prepare('DELETE FROM cursos WHERE id = :id');
        $del->bindValue(':id', $id, PDO::PARAM_INT);
        $del->execute();
        flash('sucesso', 'Curso "' . $curso['nome'] . '" excluído.');
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        flash('erro', 'O banco recusou a exclusão: o curso ainda está em uso.');
    }
    redirecionar('index.php');
}

$raiz = '../';
$titulo = 'Excluir curso';
$menuAtivo = 'cursos';
require '../includes/header.php';
?>
<div class="aviso-confirmacao">
  <h1>Confirmar exclusão</h1>
  <?php if ($matriculados > 0): ?>
    <p>O curso <strong><?= e($curso['nome']) ?></strong> tem <strong><?= $matriculados ?></strong> estudante(s) vinculado(s).</p>
    <p>Mova ou remova esses estudantes antes de excluir o curso.</p>
    <a class="btn btn-sec" href="index.php">Voltar</a>
    <a class="btn" href="../estudantes/index.php?curso=<?= (int) $curso['id'] ?>">Ver estudantes deste curso</a>
  <?php else: ?>
    <p>Você vai apagar permanentemente o curso <strong><?= e($curso['nome']) ?></strong>.</p>
    <p>Essa ação não pode ser desfeita.</p>
    <form method="post" action="">
      <input type="hidden" name="id" value="<?= (int) $curso['id'] ?>">
      <button type="submit" class="btn btn-perigo">Sim, excluir</button>
      <a class="btn btn-sec" href="index.php">Cancelar</a>
    </form>
  <?php endif; ?>
</div>
<?php require '../includes/footer.php'; ?>
