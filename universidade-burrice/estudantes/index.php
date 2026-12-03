<?php
/**
 * estudantes/index.php - CONSULTA (R do CRUD) com pesquisa LIKE, filtros, ordenação e paginação.
 */
require_once '../includes/conexao.php';
require_once '../includes/funcoes.php';
exigirLogin('../');

// ---------- 1) Ler e sanitizar o que veio da URL (GET) ----------
$busca        = trim($_GET['busca'] ?? '');
$cursoFiltro  = filter_var($_GET['curso'] ?? '', FILTER_VALIDATE_INT) ?: 0;
$statusFiltro = $_GET['status'] ?? '';
if (!in_array($statusFiltro, STATUS_VALIDOS, true)) {
    $statusFiltro = '';
}

// Lista branca de ordenações: ORDER BY não aceita parâmetro, então só usamos valores permitidos.
$ordenacoes = [
    'nome_asc'   => ['Nome A-Z',               's.nome ASC'],
    'nome_desc'  => ['Nome Z-A',               's.nome DESC'],
    'recentes'   => ['Ingresso mais recente',  's.data_ingresso DESC, s.id DESC'],
    'antigos'    => ['Ingresso mais antigo',   's.data_ingresso ASC, s.id ASC'],
    'nivel_desc' => ['Maior nível primeiro',   's.nivel_raciocinio DESC, s.nome ASC'],
];
$ordem = $_GET['ordem'] ?? 'nome_asc';
if (!isset($ordenacoes[$ordem])) {
    $ordem = 'nome_asc';
}
$pagina = max(1, (int) ($_GET['pagina'] ?? 1));

// ---------- 2) Montar o WHERE dinamicamente (somente textos fixos + parâmetros) ----------
$condicoes  = [];
$parametros = [];
if ($busca !== '') {
    // LIKE com % dos dois lados: não precisa digitar o nome inteiro
    $condicoes[] = '(s.nome LIKE :busca_nome OR s.email LIKE :busca_email)';
    $parametros[':busca_nome']  = ['%' . escaparLike($busca) . '%', PDO::PARAM_STR];
    $parametros[':busca_email'] = ['%' . escaparLike($busca) . '%', PDO::PARAM_STR];
}
if ($cursoFiltro > 0) {
    $condicoes[]            = 's.curso_id = :curso';
    $parametros[':curso']   = [$cursoFiltro, PDO::PARAM_INT];
}
if ($statusFiltro !== '') {
    $condicoes[]            = 's.status = :status';
    $parametros[':status']  = [$statusFiltro, PDO::PARAM_STR];
}
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

// ---------- 3) Contar o total (para calcular o número de páginas) ----------
$stTotal = $pdo->prepare("SELECT COUNT(*) FROM estudantes s $where");
foreach ($parametros as $nome => $p) {
    $stTotal->bindValue($nome, $p[0], $p[1]);
}
$stTotal->execute();
$totalRegistros = (int) $stTotal->fetchColumn();
$totalPaginas   = max(1, (int) ceil($totalRegistros / POR_PAGINA));
$pagina         = min($pagina, $totalPaginas);
$offset         = ($pagina - 1) * POR_PAGINA;

// ---------- 4) Buscar só os registros da página atual (LIMIT + OFFSET) ----------
$sql = "SELECT s.id, s.nome, s.email, s.nivel_raciocinio, s.status, s.data_ingresso, c.nome AS curso
        FROM estudantes s
        INNER JOIN cursos c ON c.id = s.curso_id
        $where
        ORDER BY {$ordenacoes[$ordem][1]}
        LIMIT :limite OFFSET :offset";
$st = $pdo->prepare($sql);
foreach ($parametros as $nome => $p) {
    $st->bindValue($nome, $p[0], $p[1]);
}
$st->bindValue(':limite', POR_PAGINA, PDO::PARAM_INT);
$st->bindValue(':offset', $offset, PDO::PARAM_INT);
$st->execute();
$estudantes = $st->fetchAll();

// Cursos para o select do filtro
$cursos = $pdo->query('SELECT id, nome FROM cursos ORDER BY nome')->fetchAll();

$raiz = '../';
$titulo = 'Estudantes';
$menuAtivo = 'estudantes';
require '../includes/header.php';
?>

<div class="titulo-pagina">
  <h1>Registro de Estudantes</h1>
  <a class="btn" href="cadastrar.php">+ Cadastrar estudante</a>
</div>

<form method="get" class="filtros">
  <div class="campo campo-largo">
    <label for="busca">Pesquisar por nome ou e-mail</label>
    <input type="text" id="busca" name="busca" placeholder="Ex.: mar" value="<?= e($busca) ?>">
  </div>
  <div class="campo">
    <label for="curso">Curso</label>
    <select id="curso" name="curso">
      <option value="">Todos</option>
      <?php foreach ($cursos as $c): ?>
        <option value="<?= (int) $c['id'] ?>" <?= $cursoFiltro === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="campo">
    <label for="status">Status</label>
    <select id="status" name="status">
      <option value="">Todos</option>
      <?php foreach (STATUS_VALIDOS as $s): ?>
        <option value="<?= e($s) ?>" <?= $statusFiltro === $s ? 'selected' : '' ?>><?= e($s) ?></option>
      <?php endforeach; ?>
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

<p class="resumo"><?= $totalRegistros ?> estudante(s) encontrado(s) &mdash; página <?= $pagina ?> de <?= $totalPaginas ?></p>

<?php if (!$estudantes): ?>
  <div class="vazio">
    <p>Nenhum estudante encontrado com esses critérios. Ou eles se perderam no corredor.</p>
    <a class="btn btn-sec" href="index.php">Limpar filtros</a>
  </div>
<?php else: ?>
  <div class="cartoes">
    <?php foreach ($estudantes as $s): ?>
      <?php
        $partes = preg_split('/\s+/', trim($s['nome']));
        $iniciais = mb_strtoupper(mb_substr($partes[0], 0, 1) . (count($partes) > 1 ? mb_substr(end($partes), 0, 1) : ''));
        $nivelAluno = (int) $s['nivel_raciocinio'];
        $classe = classeStatus($s['status']);
      ?>
      <article class="ficha">
        <div class="ficha-faixa <?= e($classe) ?>"></div>
        <div class="ficha-corpo">
          <div class="ficha-cab">
            <span class="avatar <?= e($classe) ?>"><?= e($iniciais) ?></span>
            <div class="ficha-id">
              <h2 class="ficha-nome"><?= e($s['nome']) ?></h2>
              <p class="ficha-email"><?= e($s['email']) ?></p>
            </div>
            <details class="menu-acoes">
              <summary aria-label="Ações de <?= e($s['nome']) ?>">&#8943;</summary>
              <div class="menu-lista">
                <a href="editar.php?id=<?= (int) $s['id'] ?>"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M3 17.2V21h3.8L18 9.8 14.2 6 3 17.2zM20.7 7.1a1 1 0 0 0 0-1.4l-2.4-2.4a1 1 0 0 0-1.4 0l-1.9 1.9 3.8 3.8 1.9-1.9z" fill="currentColor"/></svg> Editar dados</a>
                <a class="perigo" href="excluir.php?id=<?= (int) $s['id'] ?>"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M6 19a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V8H6v11zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" fill="currentColor"/></svg> Excluir...</a>
              </div>
            </details>
          </div>
          <p class="ficha-curso"><span>Curso</span><?= e($s['curso']) ?></p>
          <div class="ficha-nivel" title="Nível <?= $nivelAluno ?> de 10">
            <span class="nivel nivel-largo"><span class="nivel-barra" style="width: <?= $nivelAluno * 10 ?>%"></span></span>
            <strong><?= $nivelAluno ?>/10</strong>
            <small class="patente"><?= e(patente($nivelAluno)) ?></small>
          </div>
          <div class="ficha-rodape">
            <span class="selo <?= e($classe) ?>"><?= e($s['status']) ?></span>
            <span class="ficha-data">Desde <?= e(date('d/m/Y', strtotime($s['data_ingresso']))) ?></span>
          </div>
        </div>
        <a class="ficha-cartao" href="carteirinha.php?id=<?= (int) $s['id'] ?>"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm5 3a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-3 8h6v-.5C11 14.5 9.5 14 8 14s-3 .5-3 1.5V16zm9-6v2h6v-2h-6zm0 3.5v2h4v-2h-4z" fill="currentColor"/></svg> Ver carteirinha</a>
      </article>
    <?php endforeach; ?>
  </div>
  <?php exibirPaginacao($pagina, $totalPaginas); ?>
<?php endif; ?>

<?php require '../includes/footer.php'; ?>
