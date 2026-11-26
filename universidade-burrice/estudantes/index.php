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
  <div class="tabela-rolagem">
    <table class="tabela">
      <thead>
        <tr><th>Nome</th><th>E-mail</th><th>Curso</th><th>Nível</th><th>Status</th><th>Ingresso</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php foreach ($estudantes as $s): ?>
          <tr>
            <td data-rotulo="Nome"><?= e($s['nome']) ?></td>
            <td data-rotulo="E-mail"><?= e($s['email']) ?></td>
            <td data-rotulo="Curso"><?= e($s['curso']) ?></td>
            <td data-rotulo="Nível">
              <span class="nivel" title="Nível <?= (int) $s['nivel_raciocinio'] ?> de 10">
                <span class="nivel-barra" style="width: <?= (int) $s['nivel_raciocinio'] * 10 ?>%"></span>
              </span>
              <?= (int) $s['nivel_raciocinio'] ?>/10
              <small class="patente"><?= e(patente((int) $s['nivel_raciocinio'])) ?></small>
            </td>
            <td data-rotulo="Status"><span class="selo <?= e(classeStatus($s['status'])) ?>"><?= e($s['status']) ?></span></td>
            <td data-rotulo="Ingresso"><?= e(date('d/m/Y', strtotime($s['data_ingresso']))) ?></td>
            <td data-rotulo="Ações" class="acoes">
              <a href="carteirinha.php?id=<?= (int) $s['id'] ?>">Carteirinha</a>
              <a href="editar.php?id=<?= (int) $s['id'] ?>">Editar</a>
              <a class="perigo" href="excluir.php?id=<?= (int) $s['id'] ?>">Excluir</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php exibirPaginacao($pagina, $totalPaginas); ?>
<?php endif; ?>

<?php require '../includes/footer.php'; ?>
