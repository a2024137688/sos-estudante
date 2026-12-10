<?php
// Entrar (entrar.php)
// Formulário com email e palavra-passe. Se estiverem certos, inicia a sessão
// e volta para a página de onde se veio (ou para a página inicial).

require __DIR__ . '/inc/sessao.php';

// Para onde ir depois de entrar (ex.: entrar.php?voltar=receita.php?id=3)
$voltar = enderecoDeVolta($_GET['voltar'] ?? $_POST['voltar'] ?? null);

// Já entrou? Não precisa de estar aqui.
if ($utilizador) {
    header('Location: ' . $voltar);
    exit;
}

$email = '';
$erro  = '';

// O formulário foi enviado?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $passe = $_POST['palavra_passe'] ?? ''; // a palavra-passe não leva trim

    if ($email === '' || $passe === '') {
        $erro = 'Preenche o email e a palavra-passe.';
    } else {
        $consulta = $bd->prepare('SELECT id, palavra_passe FROM utilizadores WHERE email = ?');
        $consulta->execute([strtolower($email)]);
        $conta = $consulta->fetch();

        // password_verify compara a palavra-passe escrita com o hash guardado.
        // A mensagem é a mesma quer o email não exista, quer a palavra-passe esteja errada:
        // assim não se fica a saber que emails têm conta.
        if (!$conta || !password_verify($passe, $conta['palavra_passe'])) {
            $erro = 'Email ou palavra-passe incorretos.';
        } else {
            iniciarSessao($conta['id']);
            header('Location: ' . $voltar);
            exit;
        }
    }
}

$paginaAtual = 'entrar';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - SOS Estudante</title>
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

            <h1>Entrar</h1>
            <p>Para guardares as tuas receitas preferidas e publicares as tuas.</p>

            <form action="entrar.php" method="post" class="formulario" novalidate>

                <!-- Mensagem de erro (só aparece se houver) -->
                <?php if ($erro !== ''): ?>
                    <p class="formulario-erro" role="alert"><?= htmlspecialchars($erro) ?></p>
                <?php endif ?>

                <!-- Guarda para onde voltar depois de entrar -->
                <input type="hidden" name="voltar" value="<?= htmlspecialchars($voltar) ?>">

                <label for="email">Email</label>
                <input type="email" id="email" name="email" required autocomplete="email"
                       value="<?= htmlspecialchars($email) ?>">

                <label for="palavra_passe">Palavra-passe</label>
                <input type="password" id="palavra_passe" name="palavra_passe" required
                       autocomplete="current-password">

                <button type="submit" class="botao-receita">Entrar</button>
            </form>

            <p class="formulario-rodape">
                Ainda não tens conta?
                <a href="registar.php?voltar=<?= urlencode($voltar) ?>">Cria uma aqui</a>.
            </p>

        </section>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>