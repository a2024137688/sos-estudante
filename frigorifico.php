<?php
// Página "O que tenho no frigorífico?" (frigorifico.php)

require __DIR__ . '/bd/ligacao.php';

// 1. Os alimentos que se podem marcar, organizados por grupos.

$grupos = [
    'Carne, peixe e ovos' => [
        'atum'     => ['nome' => 'Atum',          'palavras' => ['atum']],
        'frango'   => ['nome' => 'Frango',        'palavras' => ['frango']],
        'carne'    => ['nome' => 'Carne picada',  'palavras' => ['carne picada']],
        'chourico' => ['nome' => 'Chouriço',      'palavras' => ['chouriço']],
        'fiambre'  => ['nome' => 'Fiambre',       'palavras' => ['fiambre']],
        'ovos'     => ['nome' => 'Ovos',          'palavras' => ['ovo']],
    ],
    'Massa, arroz e pão' => [
        'massa'    => ['nome' => 'Massa',         'palavras' => ['massa', 'esparguete']],
        'arroz'    => ['nome' => 'Arroz',         'palavras' => ['arroz']],
        'pao'      => ['nome' => 'Pão',           'palavras' => ['pão']],
        'tortilha' => ['nome' => 'Tortilhas',     'palavras' => ['tortilha']],
        'aveia'    => ['nome' => 'Aveia',         'palavras' => ['aveia']],
    ],
    'Legumes e fruta' => [
        'tomate'     => ['nome' => 'Tomate',      'palavras' => ['tomate']],
        'cebola'     => ['nome' => 'Cebola',      'palavras' => ['cebola']],
        'cenoura'    => ['nome' => 'Cenoura',     'palavras' => ['cenoura']],
        'batata'     => ['nome' => 'Batata',      'palavras' => ['batata']],
        'pimento'    => ['nome' => 'Pimento',     'palavras' => ['pimento']],
        'espinafres' => ['nome' => 'Espinafres',  'palavras' => ['espinafres']],
        'cogumelos'  => ['nome' => 'Cogumelos',   'palavras' => ['cogumelos']],
        'curgete'    => ['nome' => 'Curgete',     'palavras' => ['curgete']],
        'alface'     => ['nome' => 'Alface',      'palavras' => ['alface']],
        'ervilhas'   => ['nome' => 'Ervilhas',    'palavras' => ['ervilhas']],
        'legumes'    => ['nome' => 'Legumes congelados', 'palavras' => ['legumes variados']],
        'banana'     => ['nome' => 'Banana',      'palavras' => ['banana']],
    ],
    'Despensa e frigorífico' => [
        'feijao'    => ['nome' => 'Feijão',        'palavras' => ['feijão']],
        'grao'      => ['nome' => 'Grão-de-bico',  'palavras' => ['grão']],
        'queijo'    => ['nome' => 'Queijo',        'palavras' => ['queijo']],
        'manteiga'  => ['nome' => 'Manteiga',      'palavras' => ['manteiga']],
        'leitecoco' => ['nome' => 'Leite de coco', 'palavras' => ['leite de coco']],
        'pesto'     => ['nome' => 'Pesto',         'palavras' => ['pesto']],
    ],
];

// 2. Os alimentos que o utilizador marcou (vêm do endereço: ?tenho[]=atum&tenho[]=massa)
$tenho = $_GET['tenho'] ?? [];

// Link do menu que fica em destaque (usado no inc/header.php)
$paginaAtual = 'frigorifico';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O que tenho no frigorífico? - SOS Estudante</title>
    <meta name="description" content="Marca os ingredientes que tens em casa e descobre que receitas podes fazer com eles.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="img/logo.png" type="image/png">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/frigorifico.css">
    <script src="js/menu.js" defer></script>
</head>
<body>

<?php require __DIR__ . '/inc/header.php'; ?>

    <main>

        <!-- Apresentação da página -->
        <section>
            <h1>O que tenho no frigorífico?</h1>

            <p>
                Marca os ingredientes que tens em casa e descobre
                que receitas podes fazer com eles.
            </p>
        </section>

        <!-- Formulário: uma caixa para cada alimento -->
        <section class="frigorifico">
            <form action="frigorifico.php" method="get" class="frigorifico-form">

                <?php foreach ($grupos as $grupo => $lista): ?>
                    <fieldset>
                        <legend><?= htmlspecialchars($grupo) ?></legend>

                        <div class="frigorifico-opcoes">
                            <?php foreach ($lista as $codigo => $alimento): ?>
                                <label class="frigorifico-opcao">
                                    <input type="checkbox" name="tenho[]" value="<?= $codigo ?>"
                                        <?= in_array($codigo, (array) $tenho) ? 'checked' : '' ?>>
                                    <?= htmlspecialchars($alimento['nome']) ?>
                                </label>
                            <?php endforeach ?>
                        </div>
                    </fieldset>
                <?php endforeach ?>

                <p class="frigorifico-nota">
                    Sal, azeite, alho e especiarias contam como básicos da despensa.
                </p>

                <div class="frigorifico-botoes">
                    <button type="submit" class="botao-receita">Mostrar receitas</button>
                    <a href="frigorifico.php" class="frigorifico-limpar">Limpar tudo</a>
                </div>
            </form>
        </section>

        <!-- RESULTADOS: entram aqui no passo F2 -->

    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>