<?php
/** index.php - Página inicial da UFB - Universidade Federal da Burrice. */
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

// Placar do campus (consultas sem entrada do usuário, mas ainda assim via PDO)
$placar = $pdo->query("SELECT
    COUNT(*) AS total,
    SUM(status = 'Cursando') AS cursando,
    SUM(status = 'Perdido') AS perdidos,
    SUM(status = 'Formado') AS formados
    FROM estudantes")->fetch();

// Primeiros cursos cadastrados (os mais básicos vêm primeiro)
$cursos = $pdo->query('SELECT id, nome, descricao, nivel_minimo FROM cursos ORDER BY id LIMIT 6')->fetchAll();

// Estudante destaque: quem está cursando com maior nível (empate: quem entrou primeiro)
$destaque = $pdo->query("SELECT e.nome, e.nivel_raciocinio, c.nome AS curso
    FROM estudantes e INNER JOIN cursos c ON c.id = e.curso_id
    WHERE e.status = 'Cursando'
    ORDER BY e.nivel_raciocinio DESC, e.data_ingresso ASC
    LIMIT 1")->fetch();

$raiz = '';
$titulo = 'Início';
$menuAtivo = 'inicio';
require 'includes/header.php';
?>

<section class="aviso-hero">
  <span class="carimbo" aria-hidden="true">Matrículas abertas</span>
  <p class="aviso-topo">Edital de matrícula (leia até o fim)</p>
  <h1>Universidade Federal da Burrice</h1>
  <p class="slogan">Ensinando o óbvio, devagar e com letras grandes.</p>
  <p class="tema">A última trincheira da lógica: uma universidade num futuro em que ninguém mais lembra como se liga uma lâmpada.</p>
  <div class="hero-links">
    <a class="btn" href="vestibular.php">Fazer o Vestibular da Burrice</a>
    <a class="btn btn-sec" href="cursos/index.php">Ver os cursos</a>
  </div>
</section>

<section class="placar" aria-label="Placar do campus">
  <div><strong><?= (int) $placar['total'] ?></strong><span>estudantes registrados</span></div>
  <div><strong><?= (int) $placar['cursando'] ?></strong><span>cursando (e entendendo, quase)</span></div>
  <div><strong><?= (int) $placar['formados'] ?></strong><span>formados</span></div>
  <div class="placar-alerta"><strong><?= (int) $placar['perdidos'] ?></strong><span>perdidos procurando a sala</span></div>
</section>

<section class="patrocinio" aria-label="Curso em destaque">
  <span class="selo-patrocinio">Curso em destaque</span>
  <h2>Bacharelado em Marketing</h2>
  <p class="patrocinio-frase">&ldquo;Este curso é oferecido a você por Carl&rsquo;s Jr.&rdquo;</p>
  <a class="btn btn-sec" href="cursos/index.php?busca=Marketing">Ver vagas do curso</a>
</section>

<section>
  <div class="grade">
    <article class="papel">
      <h3>Frase do dia da Reitora</h3>
      <p>&ldquo;<?= e(fraseDoDia()) ?>&rdquo;</p>
      <p class="etiqueta">Profa. Josivalda</p>
    </article>
    <?php if ($destaque): ?>
      <article class="papel">
        <h3>Estudante destaque</h3>
        <p><strong><?= e($destaque['nome']) ?></strong>, do curso <?= e($destaque['curso']) ?>.</p>
        <p>Nível <?= (int) $destaque['nivel_raciocinio'] ?>/10: <?= e(patente((int) $destaque['nivel_raciocinio'])) ?>.</p>
        <p class="etiqueta">Leu a placa inteira, sem ajuda.</p>
      </article>
    <?php endif; ?>
  </div>
</section>

<section>
  <h2>Cursos para começar</h2>
  <div class="grade">
    <?php foreach ($cursos as $c): ?>
      <article class="papel">
        <h3><?= e($c['nome']) ?></h3>
        <p><?= e($c['descricao']) ?></p>
        <p class="etiqueta">Exige nível <?= (int) $c['nivel_minimo'] ?> de raciocínio</p>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="ver-mais"><a href="cursos/index.php">Ver todos os cursos e vagas</a></p>
</section>

<section>
  <h2>Por que estudar aqui</h2>
  <div class="grade grade-3">
    <article class="papel"><h3>Placas em todo lugar</h3><p>Cada porta tem uma placa dizendo PUXE ou EMPURRE. A gente confia em você.</p></article>
    <article class="papel"><h3>Material com letras grandes</h3><p>Todo material didático vem em fonte tamanho 40, com muitos desenhos e uma setinha mostrando por onde começar.</p></article>
    <article class="papel"><h3>Ninguém fica sem ajuda</h3><p>Tem monitor em todo corredor, inclusive para explicar o corredor.</p></article>
  </div>
</section>

<section>
  <h2>Acesso rápido</h2>
  <div class="grade grade-3">
    <a class="papel link-papel" href="vestibular.php"><h3>Vestibular</h3><p>Descubra seu nível e os cursos que aceitam você.</p></a>
    <a class="papel link-papel" href="institucional.php"><h3>A Universidade</h3><p>História, missão, professores e unidades.</p></a>
    <a class="papel link-papel" href="cursos/index.php"><h3>Cursos</h3><p>Veja vagas, exigências e cadastre novos cursos.</p></a>
    <?php if (adminLogado()): ?>
      <a class="papel link-papel" href="estudantes/index.php"><h3>Estudantes</h3><p>Pesquise, filtre e gerencie os matriculados.</p></a>
      <a class="papel link-papel" href="dashboard.php"><h3>Dashboard</h3><p>Números do campus: ocupação, status e ranking.</p></a>
    <?php else: ?>
      <a class="papel link-papel" href="login.php"><h3>Secretaria</h3><p>Área restrita: estudantes, matrículas e dashboard.</p></a>
    <?php endif; ?>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
