<?php
// Página de uma receita (receita.php?id=1)
// Uma só página para TODAS as receitas: o id no endereço diz qual mostrar.

require __DIR__ . '/inc/sessao.php';

// 1. Ler o id do endereço (?id=1). Se não for um número válido, fica false.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// 2. Ir buscar a receita. prepare() + execute() em vez de pôr o $id direto no SQL:
//    assim ninguém consegue "injetar" SQL pelo endereço.
$receita = false;
if ($id) {
    // LEFT JOIN: junta o nome de quem publicou (fica NULL nas receitas do site)
    $consulta = $bd->prepare(
        'SELECT r.*, u.nome AS autor
           FROM receitas r
           LEFT JOIN utilizadores u ON u.id = r.utilizador_id
          WHERE r.id = ?'
    );    
    $consulta->execute([$id]);
    $receita = $consulta->fetch();
}

// 3. Receita inexistente → página "não encontrada" (código 404) e parar aqui
if (!$receita) {
    http_response_code(404);
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Receita não encontrada</title>';
    echo '<p>Receita não encontrada. <a href="receitas.php">Ver todas as receitas</a></p>';
    exit;
}

// 4. Ingredientes e passos desta receita, pela ordem certa
$consulta = $bd->prepare('SELECT texto FROM ingredientes WHERE receita_id = ? ORDER BY ordem');
$consulta->execute([$id]);
$ingredientes = $consulta->fetchAll();

$consulta = $bd->prepare('SELECT texto FROM passos WHERE receita_id = ? ORDER BY ordem');
$consulta->execute([$id]);
$passos = $consulta->fetchAll();

// 5. Está na categoria "Sem forno"? (para mostrar essa etiqueta)
$consulta = $bd->prepare(
    'SELECT COUNT(*) FROM receita_categoria rc
       JOIN categorias c ON c.id = rc.categoria_id
      WHERE rc.receita_id = ? AND c.codigo = ?'
);
$consulta->execute([$id, 'sem-forno']);
$semForno = $consulta->fetchColumn() > 0;

// 6. Esta receita já está nos favoritos de quem entrou?
$guardada = false;
if ($utilizador) {
    $consulta = $bd->prepare('SELECT 1 FROM favoritos WHERE utilizador_id = ? AND receita_id = ?');
    $consulta->execute([$utilizador['id'], $id]);
    $guardada = (bool) $consulta->fetch();
}

// Link do menu que fica em destaque
$paginaAtual = 'receitas';
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($receita['nome']) ?> - SOS Estudante</title>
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

        <!-- Topo da receita: fotografia à esquerda, informação à direita -->
        <section class="receita-topo">

            <!-- Link para voltar, no topo da página -->
            <a href="receitas.php" class="voltar">&larr; Voltar às receitas</a>

            <div class="receita-colunas">

                <!-- Coluna da esquerda: fotografia -->
                <img src="img/<?= htmlspecialchars($receita['imagem']) ?>"
                     alt="<?= htmlspecialchars($receita['imagem_alt']) ?>"
                     class="imagem-receita">

                <!-- Coluna da direita: título, etiquetas e ingredientes -->
                <div class="receita-info">

                    <h1><?= htmlspecialchars($receita['nome']) ?></h1>
                    
                    <!-- Só nas receitas publicadas por utilizadores -->
                    <?php if ($receita['autor']): ?>
                        <p class="autor">Publicada por <strong><?= htmlspecialchars($receita['autor']) ?></strong></p>
                    <?php endif ?>

                    <!-- Informação rápida em etiquetas -->
                    <p class="etiquetas">
                        <span class="etiqueta"><?= htmlspecialchars($receita['dificuldade']) ?></span>
                        <span class="etiqueta"><?= $receita['tempo'] ?> min</span>
                        <span class="etiqueta"><?= number_format($receita['preco'], 2, ',', '') ?> €</span>
                        <?php if ($semForno): ?>
                            <span class="etiqueta">Sem forno</span>
                        <?php endif ?>
                    </p>
                    <!-- Guardar nos favoritos -->
                    <?php if ($utilizador): ?>
                        <!-- Com sessão: botão que guarda ou tira dos favoritos (favorito.php) -->
                        <form action="favorito.php" method="post">
                            <input type="hidden" name="receita_id" value="<?= $receita['id'] ?>">
                            <button type="submit"
                                    class="botao-favorito<?= $guardada ? ' guardada' : '' ?>"
                                    aria-pressed="<?= $guardada ? 'true' : 'false' ?>">
                                <?= $guardada ? 'Guardada nos favoritos' : 'Guardar nos favoritos' ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <!-- Sem sessão: leva a entrar e depois volta a esta receita -->
                        <a href="entrar.php?voltar=<?= urlencode('receita.php?id=' . $receita['id']) ?>"
                           class="botao-favorito">
                            Entra para guardar esta receita
                        </a>
                    <?php endif ?>
                    <!-- Caixa dos ingredientes -->
                    <div class="receita-ingredientes">
                        <h2>Ingredientes</h2>

                        <ul>
                            <?php foreach ($ingredientes as $ingrediente): ?>
                                <li><?= htmlspecialchars($ingrediente['texto']) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>

                </div>

            </div>

        </section>

        <!-- Modo de preparação, com os passos numerados em círculos -->
        <section class="preparacao">
            <h2>Modo de preparação</h2>

            <ol class="passos">
                <?php foreach ($passos as $passo): ?>
                    <li><?= htmlspecialchars($passo['texto']) ?></li>
                <?php endforeach ?>
            </ol>
        </section>

        <!-- A dica só aparece se a receita tiver uma -->
        <?php if ($receita['dica']): ?>
            <section>
                <h2>Dicas económicas</h2>
                <p><?= htmlspecialchars($receita['dica']) ?></p>
            </section>
        <?php endif ?>

        <section class="voltar-receitas">
            <a href="receitas.php" class="botao-receita">
                Voltar às receitas
            </a>
        </section>

    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>