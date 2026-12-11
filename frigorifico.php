<?php
// Página "O que tenho no frigorífico?" (frigorifico.php)

require __DIR__ . '/inc/sessao.php';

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

// Juntar os alimentos de todos os grupos numa só lista: código => alimento
$alimentos = [];
foreach ($grupos as $lista) {
    $alimentos = $alimentos + $lista;
}

// Aceitar só códigos que existem na lista (ignora valores inventados no endereço)
$tenho = array_values(array_intersect((array) $tenho, array_keys($alimentos)));

// 3. Procurar as receitas que usam pelo menos um dos alimentos marcados
$resultados = [];

if (count($tenho) > 0) {
    $receitas = $bd->query('SELECT id, nome, tempo, preco, imagem, imagem_alt FROM receitas')->fetchAll();

    // Consulta preparada: a mesma consulta, repetida para cada receita
    $consulta = $bd->prepare('SELECT texto FROM ingredientes WHERE receita_id = ?');

    foreach ($receitas as $receita) {
        $consulta->execute([$receita['id']]);

        // Todos os ingredientes da receita num só texto, em minúsculas
        $texto = mb_strtolower(implode(' | ', $consulta->fetchAll(PDO::FETCH_COLUMN)));

        // Que alimentos da lista aparecem nos ingredientes desta receita?
        $usa = [];
        foreach ($alimentos as $codigo => $alimento) {
            foreach ($alimento['palavras'] as $palavra) {
                if (str_contains($texto, $palavra)) {
                    $usa[] = $codigo;
                    break;
                }
            }
        }

        $tens  = array_intersect($usa, $tenho);   // os que a receita usa e tu tens
        $falta = array_diff($usa, $tenho);        // os que a receita usa e tu não tens

        if (count($tens) > 0) {
            $receita['tens']  = $tens;
            $receita['falta'] = $falta;
            $resultados[] = $receita;
        }
    }

    // Ordenar: primeiro as que têm menos coisas em falta;
    // em caso de empate, as que usam mais alimentos dos que tens
    usort($resultados, function ($a, $b) {
        return count($a['falta']) <=> count($b['falta'])
            ?: count($b['tens']) <=> count($a['tens']);
    });
}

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

        <!-- Apresentação da página, com fotografia de fundo -->
        <section class="faixa-foto">

            <!-- Fotografia de fundo (decorativa, por isso alt vazio) -->
            <img src="img/omelete-legumes.jpg" alt="" class="faixa-foto-imagem">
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

        <!-- Resultados: só aparecem depois de se carregar em "Mostrar receitas" -->
        <?php if (count($tenho) > 0): ?>
            <section id="resultados" class="frigorifico-resultados">
                <h2>Receitas que podes fazer</h2>

                <?php if (count($resultados) === 0): ?>
                    <p>Nenhuma receita usa esses ingredientes. Experimenta marcar mais alguns.</p>
                <?php else: ?>
                    <p>
                        <?= count($resultados) ?> <?= count($resultados) === 1 ? 'receita usa' : 'receitas usam' ?>
                        pelo menos um dos teus ingredientes.
                    </p>

                    <div class="grupo-receitas">
                        <?php foreach ($resultados as $receita): ?>
                            <article class="cartao-receita">

                                <img src="img/<?= htmlspecialchars($receita['imagem']) ?>"
                                     alt="<?= htmlspecialchars($receita['imagem_alt']) ?>"
                                     class="imagem-cartao">

                                <h3><?= htmlspecialchars($receita['nome']) ?></h3>

                                <p class="etiquetas">
                                    <span class="etiqueta"><?= $receita['tempo'] ?> min</span>
                                    <span class="etiqueta"><?= number_format($receita['preco'], 2, ',', '') ?> €</span>
                                </p>

                                <!-- O que falta para fazer esta receita -->
                                <?php if (count($receita['falta']) === 0): ?>
                                    <p class="frigorifico-estado completo">Tens tudo!</p>
                                <?php else: ?>
                                    <p class="frigorifico-estado">
                                        Falta:
                                        <?php
                                        $nomes = [];
                                        foreach ($receita['falta'] as $codigo) {
                                            $nomes[] = mb_strtolower($alimentos[$codigo]['nome']);
                                        }
                                        echo htmlspecialchars(implode(', ', $nomes));
                                        ?>
                                    </p>
                                <?php endif ?>

                                <a href="receita.php?id=<?= $receita['id'] ?>" class="botao-receita">
                                    Ver receita
                                </a>

                            </article>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            </section>
        <?php endif ?>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

</body>
</html>