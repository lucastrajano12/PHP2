<?php
/**
 * cursos/index.php - CONSULTA de cursos: pesquisa LIKE, filtro de disponibilidade, ordenação e paginação.
 */
require_once '../includes/conexao.php';
require_once '../includes/funcoes.php';

$admin = adminLogado();   // só a Secretaria vê os botões de cadastrar, editar e excluir

$busca = trim($_GET['busca'] ?? '');
$disp  = $_GET['disp'] ?? '';
if (!in_array($disp, ['com_vagas', 'lotado'], true)) {
    $disp = '';
}

$ordenacoes = [
    'nome_asc'   => ['Nome A-Z',        'c.nome ASC'],
    'nome_desc'  => ['Nome Z-A',        'c.nome DESC'],
    'mais_vagas' => ['Mais vagas',      'c.vagas DESC, c.nome ASC'],
    'nivel_desc' => ['Mais exigentes',  'c.nivel_minimo DESC, c.nome ASC'],
];
$ordem = $_GET['ordem'] ?? 'nome_asc';
if (!isset($ordenacoes[$ordem])) {
    $ordem = 'nome_asc';
}
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));

// Subconsulta: vagas ocupadas (perdidos liberam a vaga)
$ocupadasSql = "(SELECT COUNT(*) FROM estudantes s WHERE s.curso_id = c.id AND s.status <> 'Perdido')";

$condicoes  = [];
$parametros = [];
if ($busca !== '') {
    $condicoes[] = 'c.nome LIKE :busca';
    $parametros[':busca'] = ['%' . escaparLike($busca) . '%', PDO::PARAM_STR];
}
if ($disp === 'com_vagas') {
    $condicoes[] = "$ocupadasSql < c.vagas";
} elseif ($disp === 'lotado') {
    $condicoes[] = "$ocupadasSql >= c.vagas";
}
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

$stTotal = $pdo->prepare("SELECT COUNT(*) FROM cursos c $where");
foreach ($parametros as $nome => $p) {
    $stTotal->bindValue($nome, $p[0], $p[1]);
}
$stTotal->execute();
$totalRegistros = (int) $stTotal->fetchColumn();
$totalPaginas   = max(1, (int) ceil($totalRegistros / POR_PAGINA_CURSOS));
$pagina         = min($pagina, $totalPaginas);
$offset         = ($pagina - 1) * POR_PAGINA_CURSOS;

$sql = "SELECT c.id, c.nome, c.descricao, c.vagas, c.nivel_minimo, $ocupadasSql AS ocupadas
        FROM cursos c
        $where
        ORDER BY {$ordenacoes[$ordem][1]}
        LIMIT :limite OFFSET :offset";
$st = $pdo->prepare($sql);
foreach ($parametros as $nome => $p) {
    $st->bindValue($nome, $p[0], $p[1]);
}
$st->bindValue(':limite', POR_PAGINA_CURSOS, PDO::PARAM_INT);
$st->bindValue(':offset', $offset, PDO::PARAM_INT);
$st->execute();
$cursos = $st->fetchAll();

$raiz = '../';
$titulo = 'Cursos';
$menuAtivo = 'cursos';
require '../includes/header.php';
?>

<div class="titulo-pagina">
  <h1>Grade de Cursos (leia com calma)</h1>
  <?php if ($admin): ?><a class="btn" href="cadastrar.php">+ Cadastrar curso</a><?php endif; ?>
</div>

<form method="get" class="filtros">
  <div class="campo campo-largo">
    <label for="busca">Pesquisar pelo nome do curso</label>
    <input type="text" id="busca" name="busca" placeholder="Ex.: barri" value="<?= e($busca) ?>">
  </div>
  <div class="campo">
    <label for="disp">Disponibilidade</label>
    <select id="disp" name="disp">
      <option value="">Todos</option>
      <option value="com_vagas" <?= $disp === 'com_vagas' ? 'selected' : '' ?>>Com vagas</option>
      <option value="lotado" <?= $disp === 'lotado' ? 'selected' : '' ?>>Lotados</option>
    </select>
  </div>
  <div class="campo">
    <label for="ordem">Ordenar por</label>
    <select id="ordem" name="ordem">
      <?php foreach ($ordenacoes as $chave => $info): ?>
        <option value="<?= e($chave) ?>" <?= $ordem === $chave ? 'selected' : '' ?>><?= e($info[0]) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="acoes-form">
    <button type="submit" class="btn">Filtrar</button>
    <a class="btn btn-sec" href="index.php">Limpar</a>
  </div>
</form>

<p class="resumo"><?= $totalRegistros ?> curso(s) encontrado(s) &mdash; página <?= $pagina ?> de <?= $totalPaginas ?></p>

<?php if (!$cursos): ?>
  <div class="vazio">
    <p>Nenhum curso encontrado com esses critérios. Talvez a Josivalda ainda não tenha aprovado essa grade.</p>
    <a class="btn btn-sec" href="index.php">Limpar filtros</a>
  </div>
<?php else: ?>
  <div class="cartoes cartoes-cursos">
    <?php foreach ($cursos as $c): ?>
      <?php
        $ocupadas = (int) $c['ocupadas'];
        $totalVagas = (int) $c['vagas'];
        $lotado = $ocupadas >= $totalVagas;
        $percentual = min(100, (int) round($ocupadas / max(1, $totalVagas) * 100));
      ?>
      <article class="cartaz<?= $lotado ? ' cartaz-lotado' : '' ?>">
        <div class="cartaz-topo">
          <span class="cartaz-nivel">Nível <?= (int) $c['nivel_minimo'] ?>+</span>
          <?php if ($lotado): ?><span class="selo status-perdido">Lotado</span><?php endif; ?>
          <?php if ($admin): ?>
          <details class="menu-acoes menu-claro">
            <summary aria-label="Ações do curso <?= e($c['nome']) ?>">&#8943;</summary>
            <div class="menu-lista">
              <a href="editar.php?id=<?= (int) $c['id'] ?>"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M3 17.2V21h3.8L18 9.8 14.2 6 3 17.2zM20.7 7.1a1 1 0 0 0 0-1.4l-2.4-2.4a1 1 0 0 0-1.4 0l-1.9 1.9 3.8 3.8 1.9-1.9z" fill="currentColor"/></svg> Editar curso</a>
              <a class="perigo" href="excluir.php?id=<?= (int) $c['id'] ?>"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M6 19a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8H6v11zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" fill="currentColor"/></svg> Excluir...</a>
            </div>
          </details>
          <?php endif; ?>
        </div>
        <h2 class="cartaz-nome"><?= e($c['nome']) ?></h2>
        <p class="cartaz-desc"><?= e($c['descricao']) ?></p>
        <div class="cartaz-vagas">
          <span class="barra"><span class="barra-preenchida<?= $lotado ? ' cheia' : '' ?>" style="width: <?= $percentual ?>%"></span></span>
          <p><strong><?= $ocupadas ?>/<?= $totalVagas ?></strong> vagas preenchidas</p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
  <?php exibirPaginacao($pagina, $totalPaginas); ?>
<?php endif; ?>

<?php require '../includes/footer.php'; ?>
