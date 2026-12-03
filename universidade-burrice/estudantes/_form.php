<?php
/**
 * _form.php - Formulário reutilizado no cadastro e na edição de estudantes.
 * Espera: $dados (valores dos campos), $erros (lista de mensagens), $cursos (lista de cursos), $textoBotao.
 * O atributo "novalidate" desliga a validação do navegador para que o PHP mostre as mensagens.
 */
?>
<?php if ($erros): ?>
  <div class="alerta alerta-erro" role="alert">
    <strong>Não foi possível salvar. Corrija os itens abaixo:</strong>
    <ul>
      <?php foreach ($erros as $erro): ?>
        <li><?= e($erro) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" action="" class="formulario" novalidate>
  <div class="campo campo-largo">
    <label for="nome">Nome completo</label>
    <input type="text" id="nome" name="nome" maxlength="100" value="<?= e($dados['nome']) ?>">
  </div>

  <div class="campo campo-largo">
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" maxlength="120" value="<?= e($dados['email']) ?>">
  </div>

  <div class="campo">
    <label for="idade">Idade (16 a 90)</label>
    <input type="number" id="idade" name="idade" min="16" max="90" value="<?= e($dados['idade']) ?>">
  </div>

  <div class="campo">
    <label for="nivel_raciocinio">Nível de raciocínio (1 a 10)</label>
    <input type="number" id="nivel_raciocinio" name="nivel_raciocinio" min="1" max="10" value="<?= e($dados['nivel_raciocinio']) ?>">
  </div>

  <div class="campo">
    <label for="curso_id">Curso</label>
    <select id="curso_id" name="curso_id">
      <option value="">Selecione...</option>
      <?php foreach ($cursos as $c): ?>
        <option value="<?= (int) $c['id'] ?>" <?= (string) $dados['curso_id'] === (string) $c['id'] ? 'selected' : '' ?>>
          <?= e($c['nome']) ?> (nível mín. <?= (int) $c['nivel_minimo'] ?>)
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="campo">
    <label for="status">Status</label>
    <select id="status" name="status">
      <?php foreach (STATUS_VALIDOS as $s): ?>
        <option value="<?= e($s) ?>" <?= $dados['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="campo">
    <label for="data_ingresso">Data de ingresso</label>
    <input type="date" id="data_ingresso" name="data_ingresso" value="<?= e($dados['data_ingresso']) ?>">
  </div>

  <div class="acoes-form">
    <button type="submit" class="btn"><?= e($textoBotao) ?></button>
    <a class="btn btn-sec" href="index.php">Cancelar</a>
  </div>
</form>
