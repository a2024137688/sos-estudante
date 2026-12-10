<?php
// As minhas receitas (minhas-receitas.php)
// Página pessoal de quem entrou: as receitas que publicou
// e as que guardou nos favoritos.

require __DIR__ . '/inc/sessao.php';

// Só para quem entrou: os outros vão para o "Entrar" e voltam aqui depois
if (!$utilizador) {
    header('Location: entrar.php?voltar=minhas-receitas.php');
    exit;
}

// Receitas guardadas por este utilizador, das mais recentes para as mais antigas.
// JOIN: junta cada favorito à receita respetiva, para ter o nome, a imagem, etc.
$consulta = $bd->prepare(
    'SELECT r.* FROM receitas r
       JOIN favoritos f ON f.receita_id = r.id
      WHERE f.utilizador_id = ?
      ORDER BY f.guardada_em DESC, r.nome'
);
$consulta->execute([$utilizador['id']]);
$favoritas = $consulta->fetchAll();

// Receitas que este utilizador publicou, das mais recentes para as mais antigas
$consulta = $bd->prepare('SELECT * FROM receitas WHERE utilizador_id = ? ORDER BY criada_em DESC, id DESC');
$consulta->execute([$utilizador['id']]);
$publicadas = $consulta->fetchAll();

$paginaAtual = 'minhas';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>As minhas receitas - SOS Estudante</title>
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

        <!-- Apresentação -->
        <section>
            <h1>As minhas receitas</h1>
            <p>Olá, <?= htmlspecialchars($utilizador['nome']) ?>! Aqui ficam as receitas que publicaste e as que guardaste.</p>
        </section>

        <!-- Receitas publicadas por este utilizador -->
        <section id="publicadas">

            <h2>Receitas que publiquei</h2>
            <p><?= count($publicadas) ?> receitas</p>

            <a href="nova-receita.php" class="botao-receita">Publicar uma receita</a>

            <div class="grupo-receitas">

                <?php foreach ($publicadas as $receita): ?>
                    <article class="cartao-receita">

                        <img src="img/<?= htmlspecialchars($receita['imagem']) ?>"
                             alt="<?= htmlspecialchars($receita['imagem_alt']) ?>"
                             class="imagem-cartao">

                        <h3><?= htmlspecialchars($receita['nome']) ?></h3>

                        <p class="etiquetas">
                            <span class="etiqueta"><?= $receita['tempo'] ?> min</span>
                            <span class="etiqueta"><?= number_format($receita['preco'], 2, ',', '') ?> €</span>
                        </p>

                        <a href="receita.php?id=<?= $receita['id'] ?>" class="botao-receita">
                            Ver receita
                        </a>

                        <!-- Apagar: pede confirmação antes de enviar -->
                        <form action="apagar-receita.php" method="post" class="form-remover"
                              onsubmit="return confirm('Apagar esta receita? Não dá para desfazer.');">
                            <input type="hidden" name="receita_id" value="<?= $receita['id'] ?>">
                            <button type="submit">Apagar receita</button>
                        </form>

                    </article>
                <?php endforeach ?>

            </div>

        </section>

        <!-- Receitas guardadas nos favoritos -->
        <section id="lista-receitas">

            <h2>Receitas guardadas</h2>
            <p><?= count($favoritas) ?> receitas</p>

            <?php if (count($favoritas) === 0): ?>
                <!-- Ainda não guardou nenhuma -->
                <p class="sem-resultados">
                    Ainda não guardaste nenhuma receita.
                    Abre uma receita e carrega em "Guardar nos favoritos".
                </p>
                <a href="receitas.php" class="botao-receita">Ver receitas</a>
            <?php endif ?>

            <div class="grupo-receitas">

                <?php foreach ($favoritas as $receita): ?>
                    <article class="cartao-receita">

                        <img src="img/<?= htmlspecialchars($receita['imagem']) ?>"
                             alt="<?= htmlspecialchars($receita['imagem_alt']) ?>"
                             class="imagem-cartao">

                        <h3><?= htmlspecialchars($receita['nome']) ?></h3>

                        <p class="etiquetas">
                            <span class="etiqueta"><?= $receita['tempo'] ?> min</span>
                            <span class="etiqueta"><?= number_format($receita['preco'], 2, ',', '') ?> €</span>
                        </p>

                        <a href="receita.php?id=<?= $receita['id'] ?>" class="botao-receita">
                            Ver receita
                        </a>

                        <!-- Tirar dos favoritos sem sair desta página -->
                        <form action="favorito.php" method="post" class="form-remover">
                            <input type="hidden" name="receita_id" value="<?= $receita['id'] ?>">
                            <input type="hidden" name="voltar" value="minhas-receitas.php">
                            <button type="submit">Tirar dos favoritos</button>
                        </form>

                    </article>
                <?php endforeach ?>

            </div>

        </section>

    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>