<?php
// Guardar / tirar dos favoritos (favorito.php)
// Recebe o formulário do botão "Guardar nos favoritos" (só por POST).
// Se a receita ainda não estava guardada, guarda-a; se já estava, tira-a.
// Depois volta para a página de onde se veio.

require __DIR__ . '/inc/sessao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$receitaId = filter_input(INPUT_POST, 'receita_id', FILTER_VALIDATE_INT);

// Para onde voltar: o que o formulário indicar, ou a página da receita
$voltar = enderecoDeVolta($_POST['voltar'] ?? ('receita.php?id=' . $receitaId));

// Ninguém entrou? Primeiro tem de entrar.
if (!$utilizador) {
    header('Location: entrar.php?voltar=' . urlencode($voltar));
    exit;
}

// A receita existe mesmo?
$consulta = $bd->prepare('SELECT id FROM receitas WHERE id = ?');
$consulta->execute([$receitaId]);
if (!$receitaId || !$consulta->fetch()) {
    header('Location: receitas.php');
    exit;
}

// Tentar tirar dos favoritos. Se não tirou nada (rowCount = 0),
// é porque não estava guardada: então guarda-se.
$consulta = $bd->prepare('DELETE FROM favoritos WHERE utilizador_id = ? AND receita_id = ?');
$consulta->execute([$utilizador['id'], $receitaId]);

if ($consulta->rowCount() === 0) {
    $consulta = $bd->prepare('INSERT INTO favoritos (utilizador_id, receita_id) VALUES (?, ?)');
    $consulta->execute([$utilizador['id'], $receitaId]);
}

header('Location: ' . $voltar);
exit;