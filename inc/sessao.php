<?php
// Sessão dos utilizadores (inc/sessao.php)
// Vai no topo de TODAS as páginas, antes de qualquer HTML:
//   require __DIR__ . '/inc/sessao.php';
// Depois disto, a página tem:
//   $bd          → a ligação à base de dados
//   $utilizador  → o utilizador que entrou (['id', 'nome', 'email']), ou null se ninguém entrou

require_once __DIR__ . '/../bd/ligacao.php';

// Iniciar a sessão. httponly: o JavaScript da página não consegue ler o cookie.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Quem entrou? A sessão só guarda o id; o resto vem da base de dados.
$utilizador = null;
if (isset($_SESSION['utilizador_id'])) {
    $consulta = $bd->prepare('SELECT id, nome, email FROM utilizadores WHERE id = ?');
    $consulta->execute([$_SESSION['utilizador_id']]);
    $utilizador = $consulta->fetch() ?: null;
}

// Marca na sessão que este utilizador entrou (usado no registar.php e no entrar.php)
function iniciarSessao(int $idUtilizador): void
{
    session_regenerate_id(true); // id de sessão novo ao entrar: mais seguro
    $_SESSION['utilizador_id'] = $idUtilizador;
}

// Endereço para onde voltar depois de entrar (ex.: a receita onde se carregou em "Guardar").
// Só aceita páginas do próprio site: nada de "https://..." nem "//outro-site".
function enderecoDeVolta(?string $voltar): string
{
    if ($voltar && preg_match('/^[a-z0-9-]+\.php(\?[a-z0-9=&_-]*)?$/i', $voltar)) {
        return $voltar;
    }
    return 'index.php';
}