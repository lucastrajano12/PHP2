<?php
/**
 * vestibular.php - Vestibular da Burrice.
 * Formulário (POST) -> validação -> cálculo do nível -> consulta PDO dos cursos compatíveis.
 * Não grava nada no banco: é uma triagem divertida que usa a regra "nível mínimo do curso".
 */
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

// Cada opção vale 1, 2 ou 3 pontos (a chave do array é a pontuação).
$perguntas = [
    'q1' => ['A lâmpada da sala queimou. O que você faz?', [
        1 => 'Ligo e desligo o interruptor 40 vezes',
        2 => 'Pergunto no grupo da família',
        3 => 'Troco a lâmpada',
    ]],
    'q2' => ['Você chega a uma porta com a placa EMPURRE. Qual é a sua reação?', [
        1 => 'Puxo com toda a força',
        2 => 'Puxo, depois empurro, só para ter certeza',
        3 => 'Empurro',
    ]],
    'q3' => ['Quanto é 2 + 2?', [
        1 => 'Depende do dia',
        2 => 'Cinco, mas por pouco',
        3 => 'Quatro',
    ]],
    'q4' => ['O Wi-Fi caiu. Qual é a sua primeira atitude?', [
        1 => 'Grito com o roteador',
        2 => 'Chamo um parente que entende de computador',
        3 => 'Reinicio o roteador',
    ]],
    'q5' => ['Chega a mensagem: Seu prêmio está esperando! Clique aqui. E agora?', [
        1 => 'Clico e passo todos os meus dados',
        2 => 'Clico só para ver o que é',
        3 => 'Apago e sigo a vida',
    ]],
    'q6' => ['A embalagem diz: mantenha longe do fogo. Você...', [
        1 => 'Acendo um fósforo para ver o que acontece',
        2 => 'Guardo na cozinha, mas com cuidado',
        3 => 'Guardo longe do fogo',
    ]],
];

$respostas  = [];
$erros      = [];
$resultado  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $total = 0;
    foreach ($perguntas as $chave => $p) {
        // Valida: precisa ser um inteiro entre 1 e 3
        $valor = filter_var($_POST[$chave] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 3]]);
        if ($valor === false) {
            $erros[] = 'Responda a pergunta ' . substr($chave, 1) . '.';
        } else {
            $respostas[$chave] = $valor;
            $total += $valor;
        }
    }

    if (!$erros) {
        // Total vai de 6 a 18 pontos -> nível de 1 a 10
        $nivel = (int) round(1 + ($total - 6) * 9 / 12);
        $nivel = max(1, min(10, $nivel));

        // Cursos que o candidato pode cursar: nível mínimo <= seu nível e ainda com vaga
        $sql = "SELECT * FROM (
                    SELECT c.nome, c.descricao, c.nivel_minimo, c.vagas,
                           (SELECT COUNT(*) FROM estudantes s
                             WHERE s.curso_id = c.id AND s.status <> 'Perdido') AS ocupadas
                    FROM cursos c
                ) t
                WHERE t.nivel_minimo <= :nivel AND t.ocupadas < t.vagas
                ORDER BY t.nivel_minimo DESC, t.nome
                LIMIT 3";
        $st = $pdo->prepare($sql);
        $st->bindValue(':nivel', $nivel, PDO::PARAM_INT);
        $st->execute();
        $resultado = ['nivel' => $nivel, 'cursos' => $st->fetchAll()];
    }
}

$raiz = '';
$titulo = 'Vestibular da Burrice';
$menuAtivo = 'vestibular';
require 'includes/header.php';
?>

<div class="titulo-pagina"><h1>Vestibular da Burrice</h1></div>
<p class="resumo">Seis perguntas, nenhuma pegadinha (só algumas). Descubra seu nível de raciocínio e quais cursos aceitam você.</p>

<?php if ($resultado): ?>
  <section class="papel papel-largo resultado">
    <h2>Resultado: nível <?= (int) $resultado['nivel'] ?>/10</h2>
    <p>Sua patente: <strong><?= e(patente($resultado['nivel'])) ?></strong>.</p>
    <?php if ($resultado['cursos']): ?>
      <p>Você foi aprovado(a) nestes cursos:</p>
      <ul class="lista-simples">
        <?php foreach ($resultado['cursos'] as $c): ?>
          <li><strong><?= e($c['nome']) ?></strong> (nível mín. <?= (int) $c['nivel_minimo'] ?>, <?= (int) $c['vagas'] - (int) $c['ocupadas'] ?> vaga(s) livre(s)) &mdash; <?= e($c['descricao']) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if (adminLogado()): ?>
        <p><a class="btn" href="estudantes/cadastrar.php">Fazer a matrícula</a></p>
      <?php else: ?>
        <p>Para se matricular, procure a Secretaria.</p>
        <p><a class="btn" href="cursos/index.php">Ver os cursos</a></p>
      <?php endif; ?>
    <?php else: ?>
      <p>Nenhum curso com vaga aceita o seu nível agora. Volte quando alguém ficar perdido ou se formar.</p>
    <?php endif; ?>
  </section>
<?php endif; ?>

<?php if ($erros): ?>
  <div class="alerta alerta-erro" role="alert">
    <strong>Faltam respostas:</strong>
    <ul>
      <?php foreach ($erros as $erro): ?>
        <li><?= e($erro) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" action="" class="formulario" novalidate>
  <?php foreach ($perguntas as $chave => $p): ?>
    <fieldset class="pergunta campo-largo">
      <legend><?= substr($chave, 1) ?>. <?= e($p[0]) ?></legend>
      <?php foreach ($p[1] as $pontos => $texto): ?>
        <label class="opcao">
          <input type="radio" name="<?= e($chave) ?>" value="<?= (int) $pontos ?>" <?= ($respostas[$chave] ?? 0) === $pontos ? 'checked' : '' ?>>
          <?= e($texto) ?>
        </label>
      <?php endforeach; ?>
    </fieldset>
  <?php endforeach; ?>
  <div class="acoes-form">
    <button type="submit" class="btn">Ver meu resultado</button>
  </div>
</form>

<?php require 'includes/footer.php'; ?>
