<?php
/**
 * login.php - Entrada da Secretaria (área restrita).
 * Valida usuário e senha; a senha é conferida com password_verify() contra um hash (nunca em texto puro).
 */
require_once 'includes/funcoes.php';

if (AREA_RESTRITA_ATIVA && adminLogado()) {
    redirecionar('dashboard.php');
}

$erros   = [];
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha   = $_POST['senha'] ?? '';

    if ($usuario === '' || $senha === '') {
        $erros[] = 'Informe o usuário e a senha.';
    } elseif (!hash_equals(ADMIN_USUARIO, $usuario) || !password_verify($senha, ADMIN_SENHA_HASH)) {
        $erros[] = 'Usuário ou senha incorretos.';
    } else {
        session_regenerate_id(true);          // novo ID de sessão ao entrar (evita fixação de sessão)
        $_SESSION['admin'] = true;
        flash('sucesso', 'Bem-vinda à Secretaria. A Josivalda já foi avisada.');
        redirecionar('dashboard.php');
    }
}

$raiz = '';
$titulo = 'Secretaria';
$menuAtivo = 'login';
require 'includes/header.php';
?>

<div class="titulo-pagina"><h1>Secretaria da UFB</h1></div>

<?php if ($erros): ?>
  <div class="alerta alerta-erro login" role="alert">
    <ul>
      <?php foreach ($erros as $erro): ?><li><?= e($erro) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" action="" class="formulario login" novalidate>
  <div class="campo campo-largo">
    <label for="usuario">Usuário</label>
    <input type="text" id="usuario" name="usuario" autocomplete="username" value="<?= e($usuario) ?>">
  </div>
  <div class="campo campo-largo">
    <label for="senha">Senha</label>
    <input type="password" id="senha" name="senha" autocomplete="current-password">
  </div>
  <div class="acoes-form">
    <button type="submit" class="btn">Entrar</button>
    <a class="btn btn-sec" href="index.php">Voltar</a>
  </div>
</form>

<section class="papel login dica-login">
  <h3>Acesso de demonstração (projeto acadêmico)</h3>
  <p>Usuário: <strong>secretaria</strong><br>Senha: <strong>josivalda123</strong></p>
  <p class="etiqueta">Em um sistema real, esta dica não existiria.</p>
</section>

<?php require 'includes/footer.php'; ?>
