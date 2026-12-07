<?php
// Página de teste: só serve para confirmar que a base de dados funciona.
// Depois de confirmarem, podem apagá-la.

require __DIR__ . '/bd/ligacao.php';

$receitas = $bd->query('SELECT * FROM receitas ORDER BY nome')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Teste da base de dados</title>
</head>
<body>
    <h1>Receitas na base de dados</h1>

    <ul>
        <?php foreach ($receitas as $receita): ?>
            <li>
                <?= htmlspecialchars($receita['nome']) ?>
                (<?= $receita['tempo'] ?> min, <?= number_format($receita['preco'], 2, ',', '') ?> €)
            </li>
        <?php endforeach ?>
    </ul>
</body>
</html>