<?php
/** header.php - Topo comum. Variáveis opcionais: $raiz (caminho até a raiz), $titulo e $menuAtivo. */
$raiz      = $raiz      ?? '';
$titulo    = $titulo    ?? 'Início';
$menuAtivo = $menuAtivo ?? '';

// Manchetes do letreiro (enfeite; o leitor de tela ignora)
$manchetes = [
    'Urgente: aluno liga a lâmpada sozinho e recebe aplausos de pé',
    'Reitoria reafirma: a porta continua sendo de empurrar',
    'Aula de Contagem Avançada chega ao número 20 sem intercorrências',
    'Roteador da biblioteca é reiniciado pela 4.000ª vez no mês',
    'Este curso é oferecido a você por Carl\'s Jr.',
    'Pesquisa conclui: 9 em cada 10 estudantes leram só o título',
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> | UFB - Universidade Federal da Burrice</title>
  <link rel="icon" href="<?= $raiz ?>assets/img/favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bowlby+One&family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $raiz ?>assets/css/style.css?v=<?= (int) @filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body>
<div class="faixa-listras" aria-hidden="true"></div>
<header class="topo">
  <a class="marca" href="<?= $raiz ?>index.php">
    <span class="marca-simbolo" aria-hidden="true">&#128161;</span>
    <span class="marca-texto">UFB<small>Universidade Federal da Burrice</small></span>
  </a>
  <nav class="menu" aria-label="Menu principal">
    <a href="<?= $raiz ?>index.php" class="<?= $menuAtivo === 'inicio' ? 'ativo' : '' ?>">Início</a>
    <a href="<?= $raiz ?>institucional.php" class="<?= $menuAtivo === 'institucional' ? 'ativo' : '' ?>">A Universidade</a>
    <a href="<?= $raiz ?>vestibular.php" class="<?= $menuAtivo === 'vestibular' ? 'ativo' : '' ?>">Vestibular</a>
    <a href="<?= $raiz ?>cursos/index.php" class="<?= $menuAtivo === 'cursos' ? 'ativo' : '' ?>">Cursos</a>
    <?php if (adminLogado()): ?>
      <a href="<?= $raiz ?>estudantes/index.php" class="<?= $menuAtivo === 'estudantes' ? 'ativo' : '' ?>">Estudantes</a>
      <a href="<?= $raiz ?>dashboard.php" class="<?= $menuAtivo === 'dashboard' ? 'ativo' : '' ?>">Dashboard</a>
    <?php endif; ?>
    <?php if (AREA_RESTRITA_ATIVA): ?>
      <?php if (adminLogado()): ?>
        <a class="menu-secretaria" href="<?= $raiz ?>logout.php">Sair da Secretaria</a>
      <?php else: ?>
        <a class="menu-secretaria <?= $menuAtivo === 'login' ? 'ativo' : '' ?>" href="<?= $raiz ?>login.php">Secretaria</a>
      <?php endif; ?>
    <?php endif; ?>
  </nav>
</header>
<div class="ticker" aria-hidden="true">
  <div class="ticker-trilho">
    <?php for ($i = 0; $i < 2; $i++): foreach ($manchetes as $m): ?>
      <span><?= e($m) ?></span>
    <?php endforeach; endfor; ?>
  </div>
</div>
<main class="conteudo">
<?php exibirFlash(); ?>
