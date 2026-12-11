<?php
// Página das receitas (receitas.php)
// Uma só página para "Todas as receitas" e para cada categoria:
//   receitas.php                     → todas as receitas
//   receitas.php?categoria=ate5      → só as receitas da categoria "Até 5 €"
// Substitui o receitas.html e as quatro páginas das categorias.

require __DIR__ . '/inc/sessao.php';

// 1. Todas as categorias, para os botões em pílula
$categorias = $bd->query('SELECT * FROM categorias ORDER BY id')->fetchAll();

// 2. Ler a categoria do endereço (?categoria=ate5). Se não houver, fica null.
$codigo = $_GET['categoria'] ?? null;
$categoria = null;

if ($codigo !== null) {
    $consulta = $bd->prepare('SELECT * FROM categorias WHERE codigo = ?');
    $consulta->execute([$codigo]);
    $categoria = $consulta->fetch();

    // Código que não existe (ex.: ?categoria=pizza) → "não encontrada" (404)
    if (!$categoria) {
        http_response_code(404);
        echo '<!DOCTYPE html><meta charset="utf-8"><title>Categoria não encontrada</title>';
        echo '<p>Categoria não encontrada. <a href="receitas.php">Ver todas as receitas</a></p>';
        exit;
    }
}

// 3. As receitas a mostrar: todas, ou só as da categoria escolhida
if ($categoria) {
    // JOIN: junta cada receita às suas categorias, e fica só com as desta categoria
    $consulta = $bd->prepare(
        'SELECT r.* FROM receitas r
           JOIN receita_categoria rc ON rc.receita_id = r.id
          WHERE rc.categoria_id = ?
          ORDER BY r.nome'
    );
    $consulta->execute([$categoria['id']]);
    $receitas = $consulta->fetchAll();
} else {
    $receitas = $bd->query('SELECT * FROM receitas ORDER BY nome')->fetchAll();
}

// 4. Textos do topo da página, conforme a categoria
$titulo    = $categoria ? 'Receitas: ' . $categoria['nome'] : 'Todas as receitas';
$descricao = $categoria ? $categoria['descricao'] : 'Descobre receitas fáceis, rápidas e económicas para o teu dia a dia.';

// 5. Fotografia da faixa do topo: uma para cada categoria, e outra para "Todas"
$fotosTopo = [
    'ate5'      => 'massa-atum.jpg',
    'rapidas'   => 'omelete-legumes.jpg',
    'sem-forno' => 'grao-chourico.jpg',
    'fim-mes'   => 'sopa-legumes.jpg',
];
$fotoTopo = $fotosTopo[$categoria['codigo'] ?? ''] ?? 'esparguete-bolonhesa.jpg';
// Link do menu em destaque: "Categorias" se houver categoria, senão "Receitas"
$paginaAtual = $categoria ? 'categorias' : 'receitas';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?> - SOS Estudante</title>
    <meta name="description" content="<?= htmlspecialchars($descricao) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo.png" type="image/png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/categorias.css">
    <script src="js/menu.js" defer></script>
    <script src="js/pesquisa.js" defer></script>
</head>
<body>

<?php require __DIR__ . '/inc/header.php'; ?>

    <main>

        <!-- Apresentação da página, com fotografia de fundo (muda conforme a categoria) -->
        <section class="faixa-foto">
            <!-- Fotografia de fundo (decorativa, por isso alt vazio) -->
            <img src="img/<?= $fotoTopo ?>" alt="" class="faixa-foto-imagem">
            <h1><?= htmlspecialchars($titulo) ?></h1>
            <p><?= htmlspecialchars($descricao) ?></p>
        </section>

        <!-- Pesquisa e categorias -->
        <section id="categorias">
            <h2>Encontra a receita ideal</h2>

            <!-- Pesquisa pelo nome da receita (js/pesquisa.js) -->
            <input type="search" id="pesquisa"
                   placeholder="Procurar receita, por exemplo: frango"
                   aria-label="Procurar receita">

            <!-- Categorias em pílula: fica em destaque a que está aberta,
                 ou "Todas" se não houver nenhuma -->
            <nav class="filtros" aria-label="Categorias">
                <a href="receitas.php"
                   class="pilula<?= $categoria ? '' : ' ativo' ?>">Todas</a>

                <?php foreach ($categorias as $cat): ?>
                    <a href="receitas.php?categoria=<?= htmlspecialchars($cat['codigo']) ?>"
                       class="pilula<?= ($categoria && $categoria['id'] === $cat['id']) ? ' ativo' : '' ?>">
                        <?= htmlspecialchars($cat['nome']) ?>
                    </a>
                <?php endforeach ?>
            </nav>
        </section>

        <!-- Lista de receitas (vem da base de dados) -->
        <section id="lista-receitas">

            <h2>As nossas receitas</h2>
            <p><?= count($receitas) ?> receitas</p>

            <div class="grupo-receitas">

                <?php foreach ($receitas as $receita): ?>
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

                    </article>
                <?php endforeach ?>

            </div>

            <!-- Categoria ainda sem receitas -->
            <?php if (count($receitas) === 0): ?>
                <p class="sem-resultados">Ainda não há receitas nesta categoria.</p>
            <?php endif ?>

            <!-- Só aparece quando a pesquisa não encontra nada (js/pesquisa.js) -->
            <p id="sem-resultados" class="sem-resultados" hidden>
                Não encontrámos nenhuma receita com esse nome.
                Experimenta outra palavra.
            </p>

        </section>

    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>