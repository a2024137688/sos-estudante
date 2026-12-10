<?php
// Apagar uma receita publicada (apagar-receita.php)
// Só por POST, e só se a receita for de quem entrou.
// Os ingredientes, passos, categorias e favoritos dessa receita
// apagam-se sozinhos (ON DELETE CASCADE no esquema.sql).

require __DIR__ . '/inc/sessao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$utilizador) {
    header('Location: minhas-receitas.php');
    exit;
}

$receitaId = filter_input(INPUT_POST, 'receita_id', FILTER_VALIDATE_INT);

// A receita existe E foi publicada por este utilizador?
// (sem esta verificação, qualquer pessoa podia apagar receitas dos outros)
$consulta = $bd->prepare('SELECT imagem FROM receitas WHERE id = ? AND utilizador_id = ?');
$consulta->execute([$receitaId, $utilizador['id']]);
$receita = $consulta->fetch();

if ($receita) {
    $consulta = $bd->prepare('DELETE FROM receitas WHERE id = ?');
    $consulta->execute([$receitaId]);

    // Apagar também a fotografia (só as enviadas pelos utilizadores, em img/receitas/)
    $ficheiro = __DIR__ . '/img/' . $receita['imagem'];
    if (str_starts_with($receita['imagem'], 'receitas/') && is_file($ficheiro)) {
        unlink($ficheiro);
    }
}

header('Location: minhas-receitas.php');
exit;
