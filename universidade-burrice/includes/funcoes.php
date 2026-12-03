<?php
/**
 * funcoes.php - Funções de apoio: segurança, mensagens, URLs, paginação e VALIDAÇÕES.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // usado só para guardar a mensagem "flash" entre redirecionamentos
}

// ---------- Área restrita (Secretaria) ----------
// Para desligar o login (e liberar tudo), troque para false.
const AREA_RESTRITA_ATIVA = true;
const ADMIN_USUARIO       = '123';
const ADMIN_SENHA_HASH    = '$2y$10$wU52OU1hMdv6aWUNSTi0cebvS6G6XQhLcs8.6w04fmsBDunNZUva6';   // hash da senha (a senha não fica escrita no código)

const STATUS_VALIDOS    = ['Cursando', 'Em Recuperação', 'Perdido', 'Formado'];
const NIVEL_FORMATURA   = 7;   // regra de negócio: nível mínimo para se formar
const POR_PAGINA        = 8;   // estudantes por página
const POR_PAGINA_CURSOS = 5;   // cursos por página

/** A Secretaria está logada? (sempre true se a área restrita estiver desligada) */
function adminLogado(): bool
{
    return !AREA_RESTRITA_ATIVA || !empty($_SESSION['admin']);
}

/** Barra quem não está logado. $raiz = caminho até a raiz do projeto ('' ou '../'). */
function exigirLogin(string $raiz = ''): void
{
    if (!adminLogado()) {
        flash('erro', 'Área restrita da Secretaria. Faça login para continuar.');
        redirecionar($raiz . 'login.php');
    }
}

/** Escapa texto antes de imprimir no HTML (proteção contra XSS). */
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/** Guarda uma mensagem para ser exibida na próxima página. */
function flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $mensagem];
}

function exibirFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alerta alerta-' . e($f['tipo']) . '" role="alert">' . e($f['msg']) . '</div>';
    }
}

function redirecionar(string $destino): void
{
    header('Location: ' . $destino);
    exit;
}

/** Lê um ID inteiro positivo de $_GET ou $_POST. Retorna 0 se for inválido. */
function lerId(string $chave = 'id'): int
{
    $id = filter_var($_GET[$chave] ?? $_POST[$chave] ?? null, FILTER_VALIDATE_INT);
    return ($id !== false && $id > 0) ? (int) $id : 0;
}

/** Monta a query string mantendo pesquisa, filtros e ordenação atuais (usado na paginação). */
function urlCom(array $alteracoes): string
{
    $parametros = array_merge($_GET, $alteracoes);
    $parametros = array_filter($parametros, fn($v) => $v !== '' && $v !== null);
    return '?' . http_build_query($parametros);
}

/** Escapa os curingas do LIKE (% e _) para que o usuário não "burle" a pesquisa. */
function escaparLike(string $texto): string
{
    return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $texto);
}

/** Patente divertida de acordo com o nível de raciocínio (1 a 10). */
function patente(int $nivel): string
{
    if ($nivel >= 9) {
        return 'Gênio da Aldeia (lê as instruções)';
    }
    if ($nivel >= 7) {
        return 'Conta até 20 sem tirar o sapato';
    }
    if ($nivel >= 5) {
        return 'Liga a lâmpada sozinho';
    }
    if ($nivel >= 3) {
        return 'Lê o rótulo (às vezes)';
    }
    return 'Perdido na porta (puxa em vez de empurrar)';
}

/** Frase da reitora: muda uma vez por dia (usa o dia do ano para escolher). */
function fraseDoDia(): string
{
    $frases = [
        'Se a placa diz PUXE, não empurre. Respire e tente de novo.',
        'Ler as instruções não é fraqueza: é o primeiro passo.',
        'Reiniciar o roteador resolve 90% dos problemas. Os outros 10% também, só demora mais.',
        'Planta precisa de água, não de refrigerante. Isso cai na prova.',
        'Antes de apertar o botão, pergunte-se: o que ele faz?',
        'Não existe pergunta boba, mas existe pergunta feita três vezes.',
        'Sua senha forte não é tão forte depois que você conta para o grupo da família.',
    ];
    return $frases[(int) date('z') % count($frases)];
}

function classeStatus(string $status): string
{
    $mapa = ['Cursando' => 'cursando', 'Em Recuperação' => 'recuperacao', 'Perdido' => 'perdido', 'Formado' => 'formado'];
    return 'status-' . ($mapa[$status] ?? 'cursando');
}

function exibirPaginacao(int $pagina, int $totalPaginas): void
{
    if ($totalPaginas <= 1) {
        return;
    }
    echo '<nav class="paginacao" aria-label="Paginação">';
    if ($pagina > 1) {
        echo '<a href="' . e(urlCom(['pagina' => $pagina - 1])) . '">&laquo; Anterior</a>';
    }
    for ($i = 1; $i <= $totalPaginas; $i++) {
        if ($i === $pagina) {
            echo '<span class="atual" aria-current="page">' . $i . '</span>';
        } else {
            echo '<a href="' . e(urlCom(['pagina' => $i])) . '">' . $i . '</a>';
        }
    }
    if ($pagina < $totalPaginas) {
        echo '<a href="' . e(urlCom(['pagina' => $pagina + 1])) . '">Próxima &raquo;</a>';
    }
    echo '</nav>';
}

/**
 * Nome de pessoa: só letras (com acentos), espaço, apóstrofo, ponto e hífen.
 * Precisa começar com letra e ter nome e sobrenome. Recusa números e símbolos (ex.: "/nii", "Ana 123").
 */
function nomePessoaValido(string $nome): bool
{
    return (bool) preg_match('/^\p{L}[\p{L} \'’.\-]*$/u', $nome)
        && preg_match_all('/\p{L}{2,}/u', $nome) >= 2;
}

/**
 * Nome de curso: letras (com acentos), espaço, apóstrofo, ponto, hífen e vírgula.
 * Precisa começar com letra. Recusa números e símbolos como / @ # $.
 */
function nomeCursoValido(string $nome): bool
{
    return (bool) preg_match('/^\p{L}[\p{L} \'’.,\-]*$/u', $nome);
}

/* ======================================================================
 *  VALIDAÇÃO DE ESTUDANTES
 *  Retorna [$dadosLimpos, $erros]. Se $erros estiver vazio, pode gravar.
 *  $idAtual = 0 no cadastro; = ID do registro na edição (para ignorar ele mesmo).
 * ==================================================================== */
function validarEstudante(PDO $pdo, array $in, int $idAtual = 0): array
{
    $erros = [];
    $d = [
        'nome'                => trim($in['nome'] ?? ''),
        'email'               => trim($in['email'] ?? ''),
        'idade'               => trim($in['idade'] ?? ''),
        'nivel_raciocinio' => trim($in['nivel_raciocinio'] ?? ''),
        'status'              => $in['status'] ?? '',
        'curso_id'            => trim($in['curso_id'] ?? ''),
        'data_ingresso'       => trim($in['data_ingresso'] ?? ''),
    ];

    // --- Nome
    $tam = mb_strlen($d['nome']);
    if ($d['nome'] === '') {
        $erros[] = 'O nome é obrigatório.';
    } elseif ($tam < 3 || $tam > 100) {
        $erros[] = 'O nome deve ter entre 3 e 100 caracteres.';
    } elseif (!nomePessoaValido($d['nome'])) {
        $erros[] = 'O nome deve ter nome e sobrenome, só com letras (sem números ou símbolos como / @ #).';
    }

    // --- E-mail (formato + único)
    if ($d['email'] === '') {
        $erros[] = 'O e-mail é obrigatório.';
    } elseif (strlen($d['email']) > 120 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido (ex.: nome@ufb.edu.br).';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM estudantes WHERE email = :email AND id <> :id');
        $st->bindValue(':email', $d['email'], PDO::PARAM_STR);
        $st->bindValue(':id', $idAtual, PDO::PARAM_INT);
        $st->execute();
        if ((int) $st->fetchColumn() > 0) {
            $erros[] = 'Este e-mail já está cadastrado para outro estudante.';
        }
    }

    // --- Idade
    $idade = filter_var($d['idade'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 90]]);
    if ($d['idade'] === '') {
        $erros[] = 'A idade é obrigatória.';
    } elseif ($idade === false) {
        $erros[] = 'A idade deve ser um número inteiro entre 16 e 90.';
    }

    // --- Nível de raciocínio
    $nivel = filter_var($d['nivel_raciocinio'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
    if ($d['nivel_raciocinio'] === '') {
        $erros[] = 'O nível de raciocínio é obrigatório.';
    } elseif ($nivel === false) {
        $erros[] = 'O nível de raciocínio deve ser um número inteiro entre 1 e 10.';
    }

    // --- Status
    if (!in_array($d['status'], STATUS_VALIDOS, true)) {
        $erros[] = 'Selecione um status válido.';
    }

    // --- Data de ingresso
    $dt = DateTime::createFromFormat('Y-m-d', $d['data_ingresso']);
    if ($d['data_ingresso'] === '') {
        $erros[] = 'A data de ingresso é obrigatória.';
    } elseif (!$dt || $dt->format('Y-m-d') !== $d['data_ingresso']) {
        $erros[] = 'A data de ingresso é inválida.';
    } elseif ($dt > new DateTime('today')) {
        $erros[] = 'A data de ingresso não pode estar no futuro.';
    }

    // --- Curso (precisa existir)
    $curso = false;
    $cursoId = filter_var($d['curso_id'], FILTER_VALIDATE_INT);
    if ($d['curso_id'] === '') {
        $erros[] = 'Selecione um curso.';
    } elseif ($cursoId === false) {
        $erros[] = 'Curso inválido.';
    } else {
        $st = $pdo->prepare('SELECT id, nome, vagas, nivel_minimo FROM cursos WHERE id = :id');
        $st->bindValue(':id', $cursoId, PDO::PARAM_INT);
        $st->execute();
        $curso = $st->fetch();
        if (!$curso) {
            $erros[] = 'O curso selecionado não existe.';
        }
    }

    // ================== REGRAS DE NEGÓCIO ==================
    // Regra 4: só pode se formar quem tem nível >= 7
    if ($d['status'] === 'Formado' && $nivel !== false && $nivel < NIVEL_FORMATURA) {
        $erros[] = 'Para ficar com status "Formado" o nível de raciocínio precisa ser pelo menos ' . NIVEL_FORMATURA . '.';
    }
    if ($curso) {
        // Regra 5: nível mínimo exigido pelo curso
        if ($nivel !== false && $nivel < (int) $curso['nivel_minimo']) {
            $erros[] = 'O curso "' . $curso['nome'] . '" exige nível de raciocínio mínimo ' . $curso['nivel_minimo'] . '.';
        }
        // Regra 1: limite de vagas (perdidos liberam a vaga)
        if ($d['status'] !== 'Perdido') {
            $st = $pdo->prepare("SELECT COUNT(*) FROM estudantes WHERE curso_id = :c AND status <> 'Perdido' AND id <> :id");
            $st->bindValue(':c', (int) $curso['id'], PDO::PARAM_INT);
            $st->bindValue(':id', $idAtual, PDO::PARAM_INT);
            $st->execute();
            if ((int) $st->fetchColumn() >= (int) $curso['vagas']) {
                $erros[] = 'O curso "' . $curso['nome'] . '" está lotado (' . $curso['vagas'] . ' vagas).';
            }
        }
    }

    return [$d, $erros];
}

/* ======================================================================
 *  VALIDAÇÃO DE CURSOS
 * ==================================================================== */
function validarCurso(PDO $pdo, array $in, int $idAtual = 0): array
{
    $erros = [];
    $d = [
        'nome'         => trim($in['nome'] ?? ''),
        'descricao'    => trim($in['descricao'] ?? ''),
        'vagas'        => trim($in['vagas'] ?? ''),
        'nivel_minimo' => trim($in['nivel_minimo'] ?? ''),
    ];

    $tam = mb_strlen($d['nome']);
    if ($d['nome'] === '') {
        $erros[] = 'O nome do curso é obrigatório.';
    } elseif ($tam < 3 || $tam > 80) {
        $erros[] = 'O nome do curso deve ter entre 3 e 80 caracteres.';
    } elseif (!nomeCursoValido($d['nome'])) {
        $erros[] = 'O nome do curso deve ter só letras (sem números ou símbolos como / @ #).';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM cursos WHERE nome = :nome AND id <> :id');
        $st->bindValue(':nome', $d['nome'], PDO::PARAM_STR);
        $st->bindValue(':id', $idAtual, PDO::PARAM_INT);
        $st->execute();
        if ((int) $st->fetchColumn() > 0) {
            $erros[] = 'Já existe um curso com este nome.';
        }
    }

    $tam = mb_strlen($d['descricao']);
    if ($d['descricao'] === '') {
        $erros[] = 'A descrição é obrigatória.';
    } elseif ($tam < 10 || $tam > 255) {
        $erros[] = 'A descrição deve ter entre 10 e 255 caracteres.';
    }

    $vagas = filter_var($d['vagas'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 500]]);
    if ($d['vagas'] === '') {
        $erros[] = 'O número de vagas é obrigatório.';
    } elseif ($vagas === false) {
        $erros[] = 'As vagas devem ser um número inteiro entre 1 e 500.';
    } elseif ($idAtual > 0) {
        // Não permite reduzir as vagas abaixo da quantidade já ocupada
        $st = $pdo->prepare("SELECT COUNT(*) FROM estudantes WHERE curso_id = :id AND status <> 'Perdido'");
        $st->bindValue(':id', $idAtual, PDO::PARAM_INT);
        $st->execute();
        $ocupadas = (int) $st->fetchColumn();
        if ($vagas < $ocupadas) {
            $erros[] = "O curso já tem $ocupadas vagas ocupadas; não é possível reduzir para $vagas.";
        }
    }

    $nivel = filter_var($d['nivel_minimo'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
    if ($d['nivel_minimo'] === '') {
        $erros[] = 'O nível mínimo é obrigatório.';
    } elseif ($nivel === false) {
        $erros[] = 'O nível mínimo deve ser um número inteiro entre 1 e 10.';
    }

    return [$d, $erros];
}
