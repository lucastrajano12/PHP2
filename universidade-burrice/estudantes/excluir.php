<?php
/**
 * estudantes/excluir.php - DELETE com confirmação.
 *  GET  -> mostra a tela "Tem certeza?"
 *  POST -> executa o DELETE (excluir nunca é feito por link simples, evita exclusão acidental)
 */
require_once '../includes/conexao.php';
require_once '../includes/funcoes.php';
exigirLogin('../');

$id = lerId();
if ($id === 0) {
    flash('erro', 'Estudante inválido.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT s.id, s.nome, s.email, c.nome AS curso
                     FROM estudantes s INNER JOIN cursos c ON c.id = s.curso_id
                     WHERE s.id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$estudante = $st->fetch();
if (!$estudante) {
    flash('erro', 'Estudante não encontrado. Ele pode já ter sido removido.');
    redirecionar('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $del = $pdo->prepare('DELETE FROM estudantes WHERE id = :id');
    $del->bindValue(':id', $id, PDO::PARAM_INT);
    $del->execute();
    flash('sucesso', '"' . $estudante['nome'] . '" foi removido do registro da universidade. Esperamos que tenha sido só uma transferência.');
    redirecionar('index.php');
}

$raiz = '../';
$titulo = 'Excluir estudante';
$menuAtivo = 'estudantes';
require '../includes/header.php';
?>
<div class="aviso-confirmacao">
  <h1>Confirmar exclusão</h1>
  <p>Você vai apagar permanentemente <strong><?= e($estudante['nome']) ?></strong>
     (<?= e($estudante['email']) ?>), do curso <?= e($estudante['curso']) ?>.</p>
  <p>Essa ação não pode ser desfeita.</p>
  <form method="post" action="">
    <input type="hidden" name="id" value="<?= (int) $estudante['id'] ?>">
    <button type="submit" class="btn btn-perigo">Sim, excluir</button>
    <a class="btn btn-sec" href="index.php">Cancelar</a>
  </form>
</div>
<?php require '../includes/footer.php'; ?>
