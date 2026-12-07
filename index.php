<?php
// Página inicial (index.php)
// Vai buscar à base de dados as receitas em destaque e uma receita ao calhas.

require __DIR__ . '/bd/ligacao.php';

// Receitas em destaque: as que têm destaque = 1 na base de dados
$destaques = $bd->query('SELECT * FROM receitas WHERE destaque = 1 ORDER BY id')->fetchAll();

// Botão "Não sei o que comer": escolhe o id de uma receita qualquer
$idAleatorio = $bd->query('SELECT id FROM receitas ORDER BY RANDOM() LIMIT 1')->fetchColumn();

// Link do menu que fica em destaque (usado no inc/header.php)
$paginaAtual = 'inicio';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOS Estudante - Receitas Universitárias</title>
    <meta name="description" content="Receitas simples, rápidas e económicas para estudantes universitários: refeições até 5 €, em 15 minutos e sem forno.">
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
        <!-- Apresentação do SOS Estudante -->
        <section class="apresentacao">

            <img src="img/logo-completo.png"
                 alt="SOS Estudante - Receitas Universitárias"
                 class="logo-destaque">

            <h1>Receitas para sobreviver à universidade!</h1>

            <p>
                Pouco tempo, pouco dinheiro e muita fome?
                Descobre refeições simples, rápidas e económicas
                para facilitar a tua vida universitária.
            </p>

            <div class="botoes-apresentacao">
                <a href="receitas.php" class="botao-receita">
                    Explorar receitas
                </a>

                <!-- Abre uma receita ao calhas (escolhida pelo PHP lá em cima) -->
                <a href="receita.php?id=<?= $idAleatorio ?>" class="botao-secundario">
                    Não sei o que comer
                </a>
            </div>

        </section>

        <!-- Categorias da página inicial -->
        <section id="categorias">

            <h2>O que precisas hoje?</h2>

            <div class="filtros">
                <a href="receitas.php?categoria=ate5" class="botao-receita">Até 5 €</a>
                <a href="receitas.php?categoria=rapidas" class="botao-receita">15 minutos</a>
                <a href="receitas.php?categoria=sem-forno" class="botao-receita">Sem forno</a>
                <a href="receitas.php?categoria=fim-mes" class="botao-receita">Fim do mês</a>
            </div>

        </section>

        <!-- Receitas em destaque (vêm da base de dados) -->
        <section id="receitas">

            <h2>Receitas em destaque</h2>

            <p>
                Descobre algumas das nossas receitas favoritas,
                rápidas e económicas para o dia a dia.
            </p>

            <div class="grupo-receitas">

                <?php foreach ($destaques as $receita): ?>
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

            <a href="receitas.php" class="botao-receita botao-ver-todas">
                Ver todas as receitas
            </a>

        </section>

    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>