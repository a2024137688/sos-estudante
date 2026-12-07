<?php
// Ligação à base de dados, partilhada por todas as páginas PHP do site.
// Cada página faz:  require __DIR__ . '/bd/ligacao.php';
// e passa a ter a variável $bd pronta a usar.

$ficheiroBD = __DIR__ . '/sos-estudante.sqlite';

// Sem esta verificação, o PDO criava um ficheiro vazio e o erro só aparecia mais à frente
if (!file_exists($ficheiroBD)) {
    throw new RuntimeException('A base de dados ainda não foi criada. Corra bd/criar-bd.php.');
}

$bd = new PDO('sqlite:' . $ficheiroBD);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);       // erros SQL viram exceções
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);  // cada linha como ['coluna' => valor]
$bd->exec('PRAGMA foreign_keys = ON');