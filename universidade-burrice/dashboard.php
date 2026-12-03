<?php
/**
 * dashboard.php - Painel com números do campus.
 * Só leitura (SELECT) com COUNT, SUM, AVG, GROUP BY, JOIN e LIMIT. Nenhum dado do usuário entra nas consultas.
 */
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';
exigirLogin();

// ---------- 1) Indicadores gerais ----------
$geral = $pdo->query('SELECT COUNT(*) AS total, ROUND(AVG(nivel_raciocinio), 1) AS media FROM estudantes')->fetch();
$cursosInfo = $pdo->query('SELECT COUNT(*) AS total, COALESCE(SUM(vagas), 0) AS vagas FROM cursos')->fetch();
$ocupadasTotal = (int) $pdo->query("SELECT COUNT(*) FROM estudantes WHERE status <> 'Perdido'")->fetchColumn();
$vagasTotal = (int) $cursosInfo['vagas'];
$taxaOcupacao = $vagasTotal > 0 ? (int) round($ocupadasTotal / $vagasTotal * 100) : 0;

// ---------- 2) Estudantes por status (GROUP BY) ----------
$porStatus = array_fill_keys(STATUS_VALIDOS, 0);   // garante os 4 status, mesmo com zero
foreach ($pdo->query('SELECT status, COUNT(*) AS total FROM estudantes GROUP BY status')->fetchAll() as $linha) {
    $porStatus[$linha['status']] = (int) $linha['total'];
}
$maiorStatus = max(1, max($porStatus));

// ---------- 3) Ocupação e nível médio por curso (LEFT JOIN + GROUP BY) ----------
$cursos = $pdo->query("SELECT c.id, c.nome, c.vagas,
        COUNT(CASE WHEN e.status <> 'Perdido' THEN 1 END) AS ocupadas,
        ROUND(AVG(e.nivel_raciocinio), 1) AS media
    FROM cursos c
    LEFT JOIN estudantes e ON e.curso_id = c.id
    GROUP BY c.id, c.nome, c.vagas
    ORDER BY ocupadas DESC, c.nome")->fetchAll();

// ---------- 4) Ranking e últimos cadastros ----------
$ranking = $pdo->query('SELECT e.nome, e.nivel_raciocinio, c.nome AS curso
    FROM estudantes e INNER JOIN cursos c ON c.id = e.curso_id
    ORDER BY e.nivel_raciocinio DESC, e.nome ASC
    LIMIT 5')->fetchAll();

$ultimos = $pdo->query('SELECT e.nome, e.status, e.data_ingresso, c.nome AS curso
    FROM estudantes e INNER JOIN cursos c ON c.id = e.curso_id
    ORDER BY e.id DESC
    LIMIT 5')->fetchAll();

$raiz = '';
$titulo = 'Dashboard';
$menuAtivo = 'dashboard';
require 'includes/header.php';
?>

<div class="titulo-pagina"><h1>Dashboard da UFB</h1></div>
<p class="resumo">Números atualizados direto do banco de dados, a cada vez que a página abre.</p>

<section class="placar" aria-label="Indicadores gerais">
  <div><strong><?= (int) $geral['total'] ?></strong><span>estudantes</span></div>
  <div><strong><?= (int) $cursosInfo['total'] ?></strong><span>cursos</span></div>
  <div><strong><?= $taxaOcupacao ?>%</strong><span>das vagas ocupadas (<?= $ocupadasTotal ?> de <?= $vagasTotal ?>)</span></div>
  <div><strong><?= e($geral['media'] ?? '0') ?></strong><span>nível médio de raciocínio</span></div>
</section>

<div class="grade grade-2">
  <section class="papel">
    <h2>Estudantes por status</h2>
    <ul class="grafico">
      <?php foreach ($porStatus as $status => $total): ?>
        <li>
          <span class="rotulo"><?= e($status) ?></span>
          <span class="barra"><span class="barra-preenchida <?= e(classeStatus($status)) ?>" style="width: <?= (int) round($total / $maiorStatus * 100) ?>%"></span></span>
          <strong><?= $total ?></strong>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="papel">
    <h2>Top 5 em raciocínio</h2>
    <ol class="ranking">
      <?php foreach ($ranking as $r): ?>
        <li>
          <strong><?= e($r['nome']) ?></strong> &mdash; nível <?= (int) $r['nivel_raciocinio'] ?>
          <small><?= e($r['curso']) ?> &middot; <?= e(patente((int) $r['nivel_raciocinio'])) ?></small>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>
</div>

<section class="papel papel-largo">
  <h2>Ocupação por curso</h2>
  <ul class="grafico grafico-cursos">
    <?php foreach ($cursos as $c): ?>
      <?php
        $vagas   = max(1, (int) $c['vagas']);
        $pct     = min(100, (int) round((int) $c['ocupadas'] / $vagas * 100));
        $lotado  = (int) $c['ocupadas'] >= (int) $c['vagas'];
      ?>
      <li>
        <span class="rotulo"><?= e($c['nome']) ?></span>
        <span class="barra"><span class="barra-preenchida <?= $lotado ? 'cheia' : '' ?>" style="width: <?= $pct ?>%"></span></span>
        <strong><?= (int) $c['ocupadas'] ?>/<?= (int) $c['vagas'] ?></strong>
        <small>nível médio: <?= $c['media'] !== null ? e($c['media']) : '&mdash;' ?><?= $lotado ? ' &middot; lotado' : '' ?></small>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<section>
  <h2>Últimos cadastros</h2>
  <div class="tabela-rolagem">
    <table class="tabela">
      <thead><tr><th>Estudante</th><th>Curso</th><th>Status</th><th>Ingresso</th></tr></thead>
      <tbody>
        <?php foreach ($ultimos as $u): ?>
          <tr>
            <td data-rotulo="Estudante"><?= e($u['nome']) ?></td>
            <td data-rotulo="Curso"><?= e($u['curso']) ?></td>
            <td data-rotulo="Status"><span class="selo <?= e(classeStatus($u['status'])) ?>"><?= e($u['status']) ?></span></td>
            <td data-rotulo="Ingresso"><?= e(date('d/m/Y', strtotime($u['data_ingresso']))) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
