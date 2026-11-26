<?php
/**
 * estudantes/carteirinha.php - Carteirinha de Estudante (SELECT por ID + página imprimível).
 */
require_once '../includes/conexao.php';
require_once '../includes/funcoes.php';
exigirLogin('../');

$id = lerId();
if ($id === 0) {
    flash('erro', 'Estudante inválido.');
    redirecionar('index.php');
}

$st = $pdo->prepare('SELECT s.id, s.nome, s.nivel_raciocinio, s.status, s.data_ingresso, c.nome AS curso
                     FROM estudantes s INNER JOIN cursos c ON c.id = s.curso_id
                     WHERE s.id = :id');
$st->bindValue(':id', $id, PDO::PARAM_INT);
$st->execute();
$s = $st->fetch();
if (!$s) {
    flash('erro', 'Estudante não encontrado.');
    redirecionar('index.php');
}

$matricula = 'UFB-' . str_pad((string) $s['id'], 5, '0', STR_PAD_LEFT);
$partes    = preg_split('/\s+/', trim($s['nome']));
$iniciais  = mb_strtoupper(mb_substr($partes[0], 0, 1) . mb_substr(end($partes), 0, 1));

$selos = [
    'Perdido'     => 'Perdido(a): vaga liberada',
    'Em Recuperação' => 'Em recuperação',
    'Formado'       => 'Formado(a)',
];
$selo     = $selos[$s['status']] ?? '';
$validade = $s['status'] === 'Perdido' ? 'Suspensa (procurando a sala)' : 'Até o fim do semestre';

$raiz = '../';
$titulo = 'Carteirinha';
$menuAtivo = 'estudantes';
require '../includes/header.php';
?>
<div class="titulo-pagina nao-imprimir">
  <h1>Carteirinha de Estudante</h1>
  <div>
    <button type="button" class="btn" onclick="window.print()">Imprimir</button>
    <a class="btn btn-sec" href="index.php">Voltar</a>
  </div>
</div>

<article class="carteirinha">
  <header><span>&#128161;</span> Universidade Federal da Burrice <small>Carteira de Estudante</small></header>
  <div class="carteirinha-corpo">
    <div class="foto" aria-hidden="true"><?= e($iniciais) ?></div>
    <dl>
      <dt>Nome</dt><dd><?= e($s['nome']) ?></dd>
      <dt>Matrícula</dt><dd><?= e($matricula) ?></dd>
      <dt>Curso</dt><dd><?= e($s['curso']) ?></dd>
      <dt>Nível</dt><dd><?= (int) $s['nivel_raciocinio'] ?>/10 &mdash; <?= e(patente((int) $s['nivel_raciocinio'])) ?></dd>
      <dt>Ingresso</dt><dd><?= e(date('d/m/Y', strtotime($s['data_ingresso']))) ?></dd>
      <dt>Validade</dt><dd><?= e($validade) ?></dd>
    </dl>
  </div>
  <footer>
    <span class="selo <?= e(classeStatus($s['status'])) ?>"><?= e($s['status']) ?></span>
    <span class="assinatura">Josivalda, Reitora</span>
  </footer>
  <?php if ($selo !== ''): ?>
    <span class="carimbo carimbo-cartao"><?= e($selo) ?></span>
  <?php endif; ?>
</article>

<?php require '../includes/footer.php'; ?>
