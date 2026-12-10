<?php
// Criar conta (registar.php)
// Valida os dados, guarda o utilizador com a palavra-passe em hash
// e já deixa a pessoa com a sessão iniciada.

require __DIR__ . '/inc/sessao.php';

$voltar = enderecoDeVolta($_GET['voltar'] ?? $_POST['voltar'] ?? null);

// Já entrou? Não precisa de criar conta.
if ($utilizador) {
    header('Location: ' . $voltar);
    exit;
}

$nome  = '';
$email = '';
$erros = []; // um erro por campo: ['nome' => '...', 'email' => '...']

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = trim($_POST['nome'] ?? '');
    $email     = strtolower(trim($_POST['email'] ?? ''));
    $passe     = $_POST['palavra_passe'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    // 1. Validar cada campo
    if (!preg_match('/^[a-z0-9._-]{3,30}$/i', $nome)) {
        $erros['nome'] = 'Entre 3 e 30 caracteres: letras sem acentos, números, ponto, hífen ou _.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = 'Indica um email válido.';
    }
    if (strlen($passe) < 8) {
        $erros['palavra_passe'] = 'A palavra-passe tem de ter pelo menos 8 caracteres.';
    } elseif ($passe !== $confirmar) {
        $erros['confirmar'] = 'As duas palavras-passe não são iguais.';
    }

    // 2. Nome e email já usados por outra conta?
    if (!isset($erros['nome'])) {
        $consulta = $bd->prepare('SELECT 1 FROM utilizadores WHERE nome = ?');
        $consulta->execute([$nome]);
        if ($consulta->fetch()) {
            $erros['nome'] = 'Este nome já está a ser usado.';
        }
    }
    if (!isset($erros['email'])) {
        $consulta = $bd->prepare('SELECT 1 FROM utilizadores WHERE email = ?');
        $consulta->execute([$email]);
        if ($consulta->fetch()) {
            $erros['email'] = 'Já existe uma conta com este email.';
        }
    }

    // 3. Tudo certo: criar a conta e iniciar a sessão
    if (!$erros) {
        $consulta = $bd->prepare(
            'INSERT INTO utilizadores (nome, email, palavra_passe) VALUES (?, ?, ?)'
        );
        // password_hash: guarda-se só o hash, nunca a palavra-passe em si
        $consulta->execute([$nome, $email, password_hash($passe, PASSWORD_DEFAULT)]);

        iniciarSessao((int) $bd->lastInsertId());
        header('Location: ' . $voltar);
        exit;
    }
}

// Mostra a mensagem de erro de um campo, se houver
function erroDoCampo(array $erros, string $campo): string
{
    return isset($erros[$campo])
        ? '<p class="campo-erro">' . htmlspecialchars($erros[$campo]) . '</p>'
        : '';
}

$paginaAtual = 'entrar';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta - SOS Estudante</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo.png" type="image/png">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/menu.js" defer></script>
</head>
<body>

<?php require __DIR__ . '/inc/header.php'; ?>

    <main>
        <section class="pagina-formulario">

            <h1>Criar conta</h1>
            <p>Guarda as receitas de que gostas e partilha as tuas com outros estudantes.</p>

            <form action="registar.php" method="post" class="formulario" novalidate>

                <input type="hidden" name="voltar" value="<?= htmlspecialchars($voltar) ?>">

                <label for="nome">Nome de utilizador</label>
                <input type="text" id="nome" name="nome" required autocomplete="username"
                       value="<?= htmlspecialchars($nome) ?>">
                <?= erroDoCampo($erros, 'nome') ?>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required autocomplete="email"
                       value="<?= htmlspecialchars($email) ?>">
                <?= erroDoCampo($erros, 'email') ?>

                <label for="palavra_passe">Palavra-passe (mínimo 8 caracteres)</label>
                <input type="password" id="palavra_passe" name="palavra_passe" required
                       autocomplete="new-password">
                <?= erroDoCampo($erros, 'palavra_passe') ?>

                <label for="confirmar">Repetir a palavra-passe</label>
                <input type="password" id="confirmar" name="confirmar" required
                       autocomplete="new-password">
                <?= erroDoCampo($erros, 'confirmar') ?>

                <button type="submit" class="botao-receita">Criar conta</button>
            </form>

            <p class="formulario-rodape">
                Já tens conta?
                <a href="entrar.php?voltar=<?= urlencode($voltar) ?>">Entra aqui</a>.
            </p>

        </section>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>