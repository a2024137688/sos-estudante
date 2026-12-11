<?php
// Cabeçalho do site, partilhado por todas as páginas PHP.
// Cada página escolhe qual o link do menu que fica em destaque, ANTES do require:
//   $paginaAtual = 'inicio';     (ou 'receitas', 'categorias', 'frigorifico', 'sobre', 'entrar')
//   require __DIR__ . '/inc/header.php';
// O $utilizador vem do inc/sessao.php (null se ninguém entrou).

$paginaAtual = $paginaAtual ?? '';
$utilizador  = $utilizador ?? null;

// Devolve os atributos do link ativo, ou nada se não for a página atual
function destaque(string $pagina, string $paginaAtual): string
{
    return $pagina === $paginaAtual ? ' class="ativo" aria-current="page"' : '';
}
?>
    <header class="cabecalho">
        <div class="cabecalho-conteudo">

            <!-- Logo: leva sempre à página inicial -->
            <a href="index.php" class="logo">
                <img src="img/logo.png" alt="" width="46" height="46">
                <span>SOS Estudante</span>
            </a>

            <!-- Botão do menu: só aparece no telemóvel (js/menu.js) -->
            <button type="button" id="menu-botao" class="menu-botao"
                    aria-expanded="false" aria-controls="menu-principal">
                Menu
            </button>

            <!-- Menu: o link da página atual recebe a classe "ativo" -->
            <nav id="menu-principal" aria-label="Principal">
                <a href="index.php"<?= destaque('inicio', $paginaAtual) ?>>Início</a>
                <a href="receitas.php"<?= destaque('receitas', $paginaAtual) ?>>Receitas</a>
                <a href="receitas.php#categorias"<?= destaque('categorias', $paginaAtual) ?>>Categorias</a>
                <a href="frigorifico.php"<?= destaque('frigorifico', $paginaAtual) ?>>O que tenho?</a>
                <a href="sobre.php"<?= destaque('sobre', $paginaAtual) ?>>Sobre o projeto</a>

                <?php if ($utilizador): ?>
                    <!-- Com sessão iniciada: nome do utilizador e botão para sair.
                         Sair é um formulário POST (como no admin do professor),
                         para não se sair só por abrir um link. -->
                        <a href="minhas-receitas.php"<?= destaque('minhas', $paginaAtual) ?>>As minhas receitas</a>
                        <form action="sair.php" method="post" class="menu-sair">
                        <button type="submit">Sair</button>
                    </form>
                <?php else: ?>
                    <!-- Sem sessão: botão para entrar -->
                    <a href="entrar.php" class="menu-entrar<?= $paginaAtual === 'entrar' ? ' ativo' : '' ?>">Entrar</a>
                <?php endif ?>
            </nav>

        </div>
    </header>