<?php
/** _form.php - Formulário reutilizado no cadastro e na edição de cursos. */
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
    <label for="nome">Nome do curso</label>
    <input type="text" id="nome" name="nome" maxlength="80" value="<?= e($dados['nome']) ?>">
  </div>

  <div class="campo campo-largo">
    <label for="descricao">Descrição (10 a 255 caracteres)</label>
    <textarea id="descricao" name="descricao" rows="3" maxlength="255"><?= e($dados['descricao']) ?></textarea>
  </div>

  <div class="campo">
    <label for="vagas">Vagas (1 a 500)</label>
    <input type="number" id="vagas" name="vagas" min="1" max="500" value="<?= e($dados['vagas']) ?>">
  </div>

  <div class="campo">
    <label for="nivel_minimo">Nível mínimo exigido (1 a 10)</label>
    <input type="number" id="nivel_minimo" name="nivel_minimo" min="1" max="10" value="<?= e($dados['nivel_minimo']) ?>">
  </div>

  <div class="acoes-form">
    <button type="submit" class="btn"><?= e($textoBotao) ?></button>
    <a class="btn btn-sec" href="index.php">Cancelar</a>
  </div>
</form>
