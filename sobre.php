<?php
// Página "Sobre o projeto" (sobre.php)
// Usa a base de dados para mostrar as categorias e o número de receitas de cada uma.

require __DIR__ . '/inc/sessao.php';

// Categorias com o número de receitas de cada uma.
// LEFT JOIN: uma categoria sem receitas também aparece, com total 0.
$categorias = $bd->query('
    SELECT c.codigo, c.nome, c.descricao, COUNT(rc.receita_id) AS total
      FROM categorias c
      LEFT JOIN receita_categoria rc ON rc.categoria_id = c.id
     GROUP BY c.id
     ORDER BY c.id
')->fetchAll();

// Link do menu que fica em destaque (usado no inc/header.php)
$paginaAtual = 'sobre';
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre o projeto - SOS Estudante</title>
    <meta name="description" content="Conhece o SOS Estudante, um projeto de receitas económicas criado por estudantes do ISCAC.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo.png" type="image/png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/categorias.css">
    <link rel="stylesheet" href="css/sobre.css">
    <script src="js/menu.js" defer></script>
</head>

<body>

<?php require __DIR__ . '/inc/header.php'; ?>

    <main>

        <!-- Apresentação da página -->
        <section class="apresentacao">
              <h1>Sobre o SOS Estudante</h1>

            <!-- Missão do site, num cartão em destaque -->
            <div class="missao">
                <p class="missao-rotulo">A nossa missão</p>
                <p class="missao-texto">
                    Ajudar qualquer estudante a comer bem, gastar pouco
                    e cozinhar sem complicações, mesmo no fim do mês.
                </p>
            </div>
        </section>

        <!-- Propósito do site: logótipo ao lado do texto no computador -->
        <section class="historia">
            <div class="historia-conteudo">
                <img src="img/logo-completo.png" alt="Logótipo do SOS Estudante: Receitas Universitárias"
                    width="700" height="471" loading="lazy" class="historia-logo">

                <div class="historia-texto">
                    <h2>Porque criámos este site?</h2>

                    <p class="historia-destaque">
                        Quem nunca chegou a casa depois de um dia de aulas, abriu o
                        frigorífico e percebeu que não tinha nada pensado para o jantar?
                    </p>

                    <p>
                        Foi exatamente isso que nos aconteceu, vezes sem conta, ao longo
                        do nosso percurso universitário. O SOS Estudante nasceu dessa
                        necessidade: ter sempre à mão ideias para almoços e jantares que
                        se fazem com o que há na despensa, sem gastar muito dinheiro e
                        sem perder horas na cozinha.
                    </p>

                    <p>
                        Aqui não vais encontrar receitas complicadas nem ingredientes
                        difíceis de arranjar. Só refeições simples, pensadas para a vida
                        real de quem estuda, trabalha e ainda tem de se lembrar de comer.
                    </p>
                </div>
            </div>
        </section>

        <!-- Como funciona: os 3 passos para usar o site -->
        <section class="como-funciona">
            <h2>Como funciona</h2>

            <ol class="como-passos">
                <li>
                    <h3>Escolhe a categoria</h3>
                    <p>
                        Pouco dinheiro, pouco tempo ou sem forno?
                        Escolhe a categoria que combina com o teu dia.
                    </p>
                </li>

                <li>
                    <h3>Vê a receita</h3>
                    <p>
                        Cada receita mostra o tempo, o custo, os ingredientes
                        e o modo de preparação, passo a passo.
                    </p>
                </li>

                <li>
                    <h3>Cozinha e poupa</h3>
                    <p>
                        Segue os passos e aproveita as dicas económicas
                        para gastar ainda menos.
                    </p>
                </li>
            </ol>
        </section>

        <!-- O que se encontra no site -->
        <section class="encontrar">
            <h2>O que vais encontrar</h2>

            <div class="grelha-categorias">
                <?php foreach ($categorias as $cat): ?>
                    <a href="receitas.php?categoria=<?= htmlspecialchars($cat['codigo']) ?>" class="cartao-categoria">
                        <h3><?= htmlspecialchars($cat['nome']) ?></h3>
                        <p><?= htmlspecialchars($cat['descricao']) ?></p>
                        <span class="cartao-categoria-total">
                            <?= $cat['total'] ?> <?= $cat['total'] == 1 ? 'receita' : 'receitas' ?>
                        </span>
                    </a>
                <?php endforeach ?>
            </div>
        </section>

        <!-- Equipa -->
        <section class="equipa">
            <h2>Quem somos</h2>

            <p class="equipa-intro">
                Tal como muitos estudantes, também já passámos pelo dilema diário
                do «o que é que vou comer hoje?», e decidimos transformar esse
                problema num projeto.
            </p>

            <div class="grelha-equipa">
                <article class="cartao-pessoa">
                    <span class="iniciais" aria-hidden="true">EC</span>
                    <h3>Eduarda Correia</h3>
                    <p class="pessoa-curso">Ciência de Dados para a Gestão, 3.º ano</p>
                </article>

                <article class="cartao-pessoa">
                    <span class="iniciais" aria-hidden="true">ÍA</span>
                    <h3>Íris Antunes</h3>
                    <p class="pessoa-curso">Ciência de Dados para a Gestão, 3.º ano</p>
                </article>
            </div>

            <p class="equipa-nota">
                Projeto desenvolvido para a unidade curricular de
                Desenvolvimento da Web, ISCAC.
            </p>
        </section>

    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>
