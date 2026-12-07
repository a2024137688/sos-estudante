-- SOS Estudante · Estrutura da base de dados (SQLite)
--
-- Cinco tabelas:
--   receitas           → as receitas do site
--   ingredientes       → os ingredientes de cada receita
--   passos             → os passos de preparação de cada receita
--   categorias         → Até 5 €, 15 minutos, Sem forno, Fim do mês
--   receita_categoria  → que receitas estão em que categorias
--
-- Cada ingrediente e cada passo pertence a UMA receita (relações 1:N).
-- Uma receita pode estar em várias categorias e uma categoria
-- tem várias receitas (relação N:N, por isso precisa da tabela receita_categoria).

-- Apagar primeiro as tabelas que dependem das outras
DROP TABLE IF EXISTS receita_categoria;
DROP TABLE IF EXISTS passos;
DROP TABLE IF EXISTS ingredientes;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS receitas;

CREATE TABLE receitas (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  nome         TEXT    NOT NULL,
  dificuldade  TEXT    NOT NULL CHECK (dificuldade IN ('Fácil', 'Média', 'Difícil')),
  tempo        INTEGER NOT NULL,              -- em minutos: 15
  preco        REAL    NOT NULL,              -- em euros: 3.50
  imagem       TEXT    NOT NULL,              -- nome do ficheiro na pasta img: massa-atum.jpg
  imagem_alt   TEXT    NOT NULL,              -- texto alternativo da imagem
  dica         TEXT,                          -- dica económica (pode ficar vazia)
  destaque     INTEGER NOT NULL DEFAULT 0     -- 1 = aparece nas "Receitas em destaque"
);

CREATE TABLE ingredientes (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  receita_id INTEGER NOT NULL REFERENCES receitas(id) ON DELETE CASCADE,
  ordem      INTEGER NOT NULL,               -- para os mostrar sempre pela mesma ordem
  texto      TEXT    NOT NULL                -- "200 g de massa"
);

CREATE TABLE passos (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  receita_id INTEGER NOT NULL REFERENCES receitas(id) ON DELETE CASCADE,
  ordem      INTEGER NOT NULL,               -- 1, 2, 3...
  texto      TEXT    NOT NULL
);

CREATE TABLE categorias (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo    TEXT    NOT NULL UNIQUE,         -- usado nos endereços: receitas.php?categoria=ate5
  nome      TEXT    NOT NULL,                -- "Até 5 €"
  descricao TEXT    NOT NULL
);

CREATE TABLE receita_categoria (
  receita_id   INTEGER NOT NULL REFERENCES receitas(id) ON DELETE CASCADE,
  categoria_id INTEGER NOT NULL REFERENCES categorias(id) ON DELETE CASCADE,
  PRIMARY KEY (receita_id, categoria_id)     -- a mesma receita não entra duas vezes na mesma categoria
);