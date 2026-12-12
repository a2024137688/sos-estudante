# SOS Estudante

Website de receitas universitárias fáceis, rápidas e económicas.

Projeto de grupo de Desenvolvimento da Web (ISCAC, 3.º ano de Ciência de Dados para a Gestão),
desenvolvido por **Eduarda Correia** e **Iris Antunes**.

## Como pôr o site a funcionar

É preciso ter o **PHP 8** instalado, com a extensão **pdo_sqlite** ligada
(no `php.ini`: `extension=pdo_sqlite`).

1. Abrir um terminal na pasta do projeto.
2. Criar a base de dados (cria o ficheiro `bd/sos-estudante.sqlite` com todas as receitas):
   ```
   php bd/criar-bd.php
   ```
3. Ligar o servidor do PHP:
   ```
   php -S localhost:8000
   ```
4. Abrir no browser: <http://localhost:8000>

> O site tem de ser aberto pelo servidor do PHP (`localhost:8000`).
> Abrir os ficheiros diretamente, ou com o Live Server, não corre o PHP.

## Contas de teste

| Utilizador | Email | Palavra-passe |
|---|---|---|
| iris | iris@exemplo.pt | sos12345 |
| eduarda | eduarda@exemplo.pt | sos12345 |

Também é possível criar uma conta nova em **Entrar → Cria uma aqui**.

## O que o site faz

- **Receitas** guardadas numa base de dados SQLite, com ingredientes, passos, tempo, preço e dica económica.
- **Pesquisa** de receitas pelo nome e **categorias**: Até 5 €, 15 minutos, Sem forno e Fim do mês.
- **O que tenho no frigorífico?**: escolhem-se os ingredientes que se tem em casa e o site mostra as receitas possíveis.
- **Botão "Não sei o que comer"**, que abre uma receita ao calhas.
- **Contas de utilizador**: criar conta, entrar e sair (palavras-passe guardadas com `password_hash`).
- **Favoritos**: guardar receitas e vê-las em **As minhas receitas**.
- **Publicar receitas** com fotografia, e apagar as receitas que se publicou.

## Organização das pastas

```
bd/          base de dados: esquema.sql (tabelas), dados.sql (dados iniciais),
             criar-bd.php (cria a base) e ligacao.php (ligação usada pelas páginas)
inc/         partes comuns a todas as páginas: header.php, footer.php e sessao.php
css/         estilos: style.css (geral) e um ficheiro por página quando é preciso
js/          menu do telemóvel (menu.js) e pesquisa de receitas (pesquisa.js)
img/         logótipo e fotografias das receitas
img/receitas/  fotografias enviadas pelos utilizadores (criada automaticamente)
*.php        páginas do site
```

## Segurança

- Todas as consultas usam `prepare()` com `?`, para evitar injeção de SQL.
- Todo o texto mostrado nas páginas passa por `htmlspecialchars()`.
- As palavras-passe são guardadas só em hash (`password_hash` / `password_verify`).
- Só quem publicou uma receita a pode apagar.
- As fotografias enviadas são verificadas com `getimagesize()` (só JPEG, PNG ou WebP, até 2 MB).