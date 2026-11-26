<?php
/** institucional.php - Página institucional (conteúdo fictício estático + lista de cursos do banco). */
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$cursos = $pdo->query('SELECT nome FROM cursos ORDER BY nome')->fetchAll();

$raiz = '';
$titulo = 'A Universidade';
$menuAtivo = 'institucional';
require 'includes/header.php';
?>

<div class="titulo-pagina"><h1>A Universidade Federal da Burrice</h1></div>

<section class="papel papel-largo">
  <h2>Nossa história</h2>
  <p>No ano de 2547, depois de séculos de concursos do tipo &ldquo;quem faz menos esforço&rdquo;, a população havia esquecido como ligar uma lâmpada. A professora Josivalda, uma das últimas pessoas capazes de ler uma bula de remédio até o fim, instalou-se num prédio abandonado e escreveu no quadro: &ldquo;Leiam isto em voz alta.&rdquo; Quarenta e três pessoas leram. Foi a primeira aula da universidade.</p>
  <p>Hoje, a UFB é a única instituição do país que ainda ensina o óbvio, e o faz com paciência, letras grandes e muitos desenhos.</p>
</section>

<div class="grade grade-3">
  <section class="papel"><h2>Missão</h2><p>Ensinar o óbvio com paciência, letras grandes e muitos desenhos.</p></section>
  <section class="papel"><h2>Visão</h2><p>Que, até o ano 2600, todo cidadão consiga ligar uma lâmpada sem pedir ajuda no grupo da família.</p></section>
  <section class="papel"><h2>Valores</h2><p>Leitura antes do clique. Paciência antes do grito. Reiniciar antes de chamar o técnico.</p></section>
</div>

<h2>Unidades</h2>
<div class="grade grade-3">
  <article class="papel"><h3>Campus Central</h3><p>Sede da reitoria. Tem placa em todo canto, inclusive nas portas: PUXE e EMPURRE.</p></article>
  <article class="papel"><h3>Polo Wi-Fi</h3><p>Laboratório de redes com 40 roteadores. Todos já foram reiniciados hoje.</p></article>
  <article class="papel"><h3>Fazendinha Experimental</h3><p>Onde se comprova, com vaso e regador, que planta bebe água.</p></article>
</div>

<h2>Corpo docente</h2>
<div class="grade grade-4">
  <article class="papel"><h3>Profa. Josivalda</h3><p>Reitora. Lê o manual inteiro antes de usar qualquer coisa e, por isso, é considerada uma feiticeira.</p></article>
  <article class="papel"><h3>Prof. Zé Interruptor</h3><p>Introdução à Lâmpada. Acendeu a primeira lâmpada do campus diante de 300 pessoas aplaudindo.</p></article>
  <article class="papel"><h3>Dra. Cleide Contadora</h3><p>Contagem Avançada. Chega ao número 20 sem tirar o sapato, ao vivo e sem rede de proteção.</p></article>
  <article class="papel"><h3>Eng. Tião Ctrl+V</h3><p>Copiar e Colar. Escreveu a tese inteira com Ctrl+C e Ctrl+V, inclusive o nome do autor original.</p></article>
  <article class="papel"><h3>Prof. Dudu Reiniciar</h3><p>Wi-Fi e Roteadores. Resolve 100% dos problemas desligando e ligando de novo.</p></article>
</div>

<section class="papel papel-largo">
  <h2>Cursos oferecidos</h2>
  <ul class="lista-simples">
    <?php foreach ($cursos as $c): ?>
      <li><?= e($c['nome']) ?></li>
    <?php endforeach; ?>
  </ul>
  <p><a href="cursos/index.php">Consultar vagas e exigências</a></p>
</section>

<section class="papel papel-largo">
  <h2>Curiosidades</h2>
  <ul class="lista-simples">
    <li>A prova de Contagem Avançada é aplicada com a turma sentada, para ninguém contar nos dedos do pé.</li>
    <li>O Wi-Fi do campus se chama &ldquo;Senha_é_a_senha&rdquo; e a senha é &ldquo;senha&rdquo;.</li>
    <li>O mascote é o pombo Zé, que já aprendeu a usar o bebedouro.</li>
    <li>Todo corredor tem uma seta no chão apontando para o corredor.</li>
  </ul>
</section>

<section class="papel papel-largo">
  <h2>Cardápio do Restaurante Universitário</h2>
  <ul class="lista-simples">
    <li><strong>Segunda:</strong> sopa de letrinhas, para treinar a leitura.</li>
    <li><strong>Terça:</strong> sanduíche com instruções de montagem impressas no guardanapo.</li>
    <li><strong>Quarta:</strong> arroz com feijão, o prato que ninguém erra.</li>
    <li><strong>Quinta:</strong> suco de laranja, com a laranja à vista para conferir.</li>
    <li><strong>Sexta:</strong> pizza, sem manual (é o único dia em que o campus inteiro fica em silêncio).</li>
    <li><strong>Sobremesa:</strong> gelatina, quando alguém lembra de tirar da geladeira.</li>
  </ul>
</section>

<section class="papel papel-largo">
  <h2>Código de conduta do campus</h2>
  <ul class="lista-simples">
    <li>Proibido empurrar porta marcada com PUXE (e vice-versa).</li>
    <li>Proibido falar a senha em voz alta no corredor.</li>
    <li>Proibido clicar em &ldquo;você ganhou um prêmio&rdquo;.</li>
    <li>Proibido pedir ao professor para só ligar e desligar de novo. Ele vai fazer, mas vai te olhar feio.</li>
  </ul>
</section>

<?php require 'includes/footer.php'; ?>
