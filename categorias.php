<?php
// Página "Categorias" (categorias.php)

require __DIR__ . '/inc/sessao.php';

// Para cada categoria: o número de receitas e o preço médio.
// Junta 3 tabelas: categorias → receita_categoria → receitas.
// LEFT JOIN: uma categoria sem receitas também aparece, com total 0.
$categorias = $bd->query('
    SELECT c.codigo, c.nome, c.descricao,
           COUNT(r.id)  AS total,
           AVG(r.preco) AS preco_medio
      FROM categorias c
      LEFT JOIN receita_categoria rc ON rc.categoria_id = c.id
      LEFT JOIN receitas r           ON r.id = rc.receita_id
     GROUP BY c.id
     ORDER BY c.id
')->fetchAll();

// Link do menu que fica em destaque (usado no inc/header.php)
$paginaAtual = 'categorias';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias - SOS Estudante</title>
    <meta name="description" content="Escolhe uma categoria: receitas até 5 €, prontas em 15 minutos, sem forno ou para o fim do mês.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo.png" type="image/png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/categorias.css">
    <script src="js/menu.js" defer></script>
</head>
<body>

<?php require __DIR__ . '/inc/header.php'; ?>

    <main>

        <!-- Apresentação da página, com fotografia de fundo -->
        <section class="faixa-foto">

            <!-- Fotografia de fundo (decorativa, por isso alt vazio) -->
            <img src="img/massa-atum.jpg" alt="" class="faixa-foto-imagem">
            <h1>Categorias</h1>

            <p>
                Pouco dinheiro, pouco tempo ou sem forno?
                Escolhe a categoria que combina com o teu dia.
            </p>
        </section>

        <!-- Cartões das categorias: tudo vem da base de dados -->
        <section>
            <div class="grelha-categorias">
                <?php foreach ($categorias as $cat): ?>
                    <a href="receitas.php?categoria=<?= htmlspecialchars($cat['codigo']) ?>" class="cartao-categoria">
                        <h3><?= htmlspecialchars($cat['nome']) ?></h3>
                        <p><?= htmlspecialchars($cat['descricao']) ?></p>

                        <div class="cartao-categoria-dados">
                            <span class="cartao-categoria-total">
                                <?= $cat['total'] ?> <?= $cat['total'] == 1 ? 'receita' : 'receitas' ?>
                            </span>

                            <?php if ($cat['total'] > 0): ?>
                                <span class="cartao-categoria-total">
                                    média de <?= number_format($cat['preco_medio'], 2, ',', '') ?> €
                                </span>
                            <?php endif ?>
                        </div>
                    </a>
                <?php endforeach ?>
            </div>

            <p class="categorias-todas">
                <a href="receitas.php" class="botao-receita">Ver todas as receitas</a>
            </p>
        </section>

    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>