-- SOS Estudante · Dados iniciais
-- As receitas, ingredientes e passos que estavam nas páginas HTML.

-- Receitas
INSERT INTO receitas (id, nome, dificuldade, tempo, preco, imagem, imagem_alt, dica, destaque) VALUES
  (1, 'Massa de Atum', 'Fácil', 15, 3.50, 'massa-atum.jpg', 'Prato de massa com atum',
      'Podes aproveitar massa que tenha sobrado de outra refeição.', 1),
  (2, 'Wrap de Frango', 'Fácil', 20, 4.20, 'wrap-frango.jpg', 'Wrap de frango',
      'Podes aproveitar frango cozinhado de uma refeição anterior para preparar o wrap.', 1),
  (3, 'Arroz Salteado com Legumes', 'Fácil', 15, 2.80, 'arroz-salteado.jpg', 'Arroz salteado com legumes',
      'Aproveita arroz e legumes que tenham sobrado de outras refeições.', 1);

-- Ingredientes (receita_id, ordem, texto)
INSERT INTO ingredientes (receita_id, ordem, texto) VALUES
  (1, 1, '200 g de massa'),
  (1, 2, '1 lata de atum'),
  (1, 3, '100 g de tomate'),
  (1, 4, '30 g de queijo ralado'),
  (1, 5, 'Sal e especiarias a gosto'),

  (2, 1, '1 tortilha para wrap'),
  (2, 2, '100 g de peito de frango'),
  (2, 3, '2 folhas de alface'),
  (2, 4, '2 rodelas de tomate'),
  (2, 5, 'Queijo mozzarella ralado a gosto'),
  (2, 6, 'Sumo de lima a gosto'),

  (3, 1, '1 chávena de arroz cozido'),
  (3, 2, '1 chávena de legumes variados'),
  (3, 3, '1 ovo'),
  (3, 4, '1 dente de alho'),
  (3, 5, '1 colher de sopa de azeite'),
  (3, 6, 'Sal e pimenta a gosto');

-- Passos de preparação (receita_id, ordem, texto)
INSERT INTO passos (receita_id, ordem, texto) VALUES
  (1, 1, 'Cozer a massa em água com sal.'),
  (1, 2, 'Escorrer o atum e preparar o tomate.'),
  (1, 3, 'Misturar a massa com o atum e o tomate.'),
  (1, 4, 'Adicionar o queijo e as especiarias.'),
  (1, 5, 'Servir.'),

  (2, 1, 'Grelhar o peito de frango até ficar bem cozinhado.'),
  (2, 2, 'Cortar o frango em pequenas tiras.'),
  (2, 3, 'Colocar a tortilha num prato.'),
  (2, 4, 'Adicionar a alface, o tomate e o frango.'),
  (2, 5, 'Juntar o queijo e algumas gotas de lima.'),
  (2, 6, 'Enrolar a tortilha e servir.'),

  (3, 1, 'Picar o alho e preparar os legumes.'),
  (3, 2, 'Aquecer o azeite numa frigideira.'),
  (3, 3, 'Adicionar o alho e os legumes.'),
  (3, 4, 'Deixar cozinhar durante alguns minutos.'),
  (3, 5, 'Acrescentar o arroz cozido e misturar.'),
  (3, 6, 'Bater o ovo e cozinhá-lo na frigideira.'),
  (3, 7, 'Juntar o ovo ao arroz e temperar a gosto.'),
  (3, 8, 'Misturar bem e servir.');

-- Categorias
INSERT INTO categorias (id, codigo, nome, descricao) VALUES
  (1, 'ate5',      'Até 5 €',    'Refeições simples e económicas para estudantes com um orçamento reduzido.'),
  (2, 'rapidas',   '15 minutos', 'Tens pouco tempo para cozinhar? Descobre refeições rápidas e fáceis de preparar em apenas 15 minutos.'),
  (3, 'sem-forno', 'Sem forno',  'Não tens forno na tua cozinha? Descobre refeições simples e práticas que podes preparar utilizando apenas o fogão ou uma frigideira.'),
  (4, 'fim-mes',   'Fim do mês', 'O orçamento está apertado? Descobre receitas económicas e saborosas que podes preparar com poucos ingredientes.');

-- Que receitas estão em que categorias (as mesmas das páginas HTML)
INSERT INTO receita_categoria (receita_id, categoria_id) VALUES
  (1, 1), (2, 1), (3, 1),   -- Até 5 €: as três
  (1, 2), (3, 2),           -- 15 minutos: massa e arroz
  (1, 3), (2, 3), (3, 3),   -- Sem forno: as três
  (1, 4), (2, 4), (3, 4);   -- Fim do mês: as três

-- =====================================================================
-- Receitas novas (4 a 15)
-- =====================================================================

INSERT INTO receitas (id, nome, dificuldade, tempo, preco, imagem, imagem_alt, dica, destaque) VALUES
  (4,  'Omelete de Legumes', 'Fácil', 10, 2.20, 'omelete-legumes.jpg', 'Omelete de legumes num prato',
       'Usa os legumes que estão quase a acabar no frigorífico: qualquer combinação fica bem.', 0),
  (5,  'Esparguete à Bolonhesa', 'Fácil', 30, 4.80, 'esparguete-bolonhesa.jpg', 'Prato de esparguete com molho de carne',
       'Faz o dobro do molho e congela metade: fica com o jantar de outro dia pronto.', 0),
  (6,  'Chili de Feijão', 'Fácil', 25, 3.20, 'chili-feijao.jpg', 'Tigela de chili de feijão vermelho',
       'Dá para duas refeições e no dia seguinte ainda fica mais saboroso.', 0),
  (7,  'Tostas Mistas no Forno', 'Fácil', 15, 2.50, 'tostas-mistas.jpg', 'Tostas mistas douradas',
       'Não tens forno? Faz na frigideira em lume brando, com uma tampa por cima.', 0),
  (8,  'Grão Salteado com Chouriço', 'Fácil', 15, 3.40, 'grao-chourico.jpg', 'Grão salteado com chouriço e espinafres',
       'O grão em lata é barato, dura meses na despensa e já vem cozido.', 0),
  (9,  'Sopa de Legumes', 'Fácil', 40, 3.00, 'sopa-legumes.jpg', 'Prato de sopa de legumes',
       'Esta quantidade dá para quatro refeições: congela em caixas individuais.', 0),
  (10, 'Caril de Grão', 'Média', 25, 3.80, 'caril-grao.jpg', 'Caril de grão com arroz',
       'Se não tiveres leite de coco, usa um iogurte natural no fim, já com o lume desligado.', 0),
  (11, 'Massa com Pesto e Ervilhas', 'Fácil', 12, 3.10, 'massa-pesto.jpg', 'Massa com pesto verde e ervilhas',
       'Um frasco de pesto dá para várias refeições: depois de aberto, guarda-o no frigorífico.', 0),
  (12, 'Frango no Tacho com Arroz', 'Média', 35, 4.60, 'frango-tacho.jpg', 'Frango estufado com arroz',
       'As coxas de frango são mais baratas do que o peito e ficam mais suculentas.', 0),
  (13, 'Ovos Mexidos com Cogumelos', 'Fácil', 10, 2.40, 'ovos-cogumelos.jpg', 'Ovos mexidos com cogumelos e torradas',
       'Serve-se a qualquer hora: ao pequeno-almoço, ao almoço ou num jantar rápido.', 0),
  (14, 'Panquecas de Banana e Aveia', 'Fácil', 15, 1.50, 'panquecas-banana.jpg', 'Pilha de panquecas de banana',
       'Aproveita as bananas já muito maduras: quanto mais maduras, mais doces ficam.', 0),
  (15, 'Salada de Atum com Feijão-Frade', 'Fácil', 10, 3.30, 'salada-atum.jpg', 'Salada de atum com feijão-frade e ovo',
       'Leva-se bem numa caixa para a faculdade: tempera só na hora de comer.', 0);

INSERT INTO ingredientes (receita_id, ordem, texto) VALUES
  (4, 1, '3 ovos'),
  (4, 2, '1/2 pimento'),
  (4, 3, '1/2 cebola'),
  (4, 4, '1 mão-cheia de espinafres'),
  (4, 5, '1 colher de sopa de azeite'),
  (4, 6, 'Sal e pimenta a gosto'),

  (5, 1, '150 g de esparguete'),
  (5, 2, '150 g de carne picada'),
  (5, 3, '1/2 cebola'),
  (5, 4, '1 dente de alho'),
  (5, 5, '200 g de polpa de tomate'),
  (5, 6, '1 colher de sopa de azeite'),
  (5, 7, 'Sal e orégãos a gosto'),

  (6, 1, '1 lata de feijão vermelho'),
  (6, 2, '1 lata de tomate pelado'),
  (6, 3, '1/2 cebola'),
  (6, 4, '1 dente de alho'),
  (6, 5, '1/2 pimento'),
  (6, 6, '1 colher de chá de cominhos'),
  (6, 7, '1 colher de chá de colorau'),
  (6, 8, '1 colher de sopa de azeite'),
  (6, 9, 'Sal a gosto'),

  (7, 1, '4 fatias de pão de forma'),
  (7, 2, '2 fatias de fiambre'),
  (7, 3, '2 fatias de queijo'),
  (7, 4, '1 colher de sopa de manteiga'),

  (8, 1, '1 lata de grão-de-bico'),
  (8, 2, '80 g de chouriço'),
  (8, 3, '1/2 cebola'),
  (8, 4, '1 dente de alho'),
  (8, 5, '1 mão-cheia de espinafres'),
  (8, 6, '1 colher de chá de colorau'),
  (8, 7, '1 colher de sopa de azeite'),

  (9, 1, '2 batatas'),
  (9, 2, '2 cenouras'),
  (9, 3, '1 cebola'),
  (9, 4, '1 curgete'),
  (9, 5, '1 mão-cheia de espinafres'),
  (9, 6, '2 colheres de sopa de azeite'),
  (9, 7, 'Sal a gosto'),

  (10, 1, '1 lata de grão-de-bico'),
  (10, 2, '200 ml de leite de coco'),
  (10, 3, '100 g de tomate pelado'),
  (10, 4, '1/2 cebola'),
  (10, 5, '1 dente de alho'),
  (10, 6, '1 colher de sopa de caril em pó'),
  (10, 7, '1 colher de sopa de azeite'),
  (10, 8, 'Arroz para acompanhar'),

  (11, 1, '150 g de massa'),
  (11, 2, '2 colheres de sopa de pesto'),
  (11, 3, '80 g de ervilhas congeladas'),
  (11, 4, 'Queijo ralado a gosto'),

  (12, 1, '2 coxas de frango'),
  (12, 2, '1 chávena de arroz'),
  (12, 3, '1 cebola'),
  (12, 4, '1 dente de alho'),
  (12, 5, '1 cenoura'),
  (12, 6, '1 folha de louro'),
  (12, 7, '1 colher de chá de colorau'),
  (12, 8, '1 colher de sopa de azeite'),
  (12, 9, 'Sal a gosto'),

  (13, 1, '3 ovos'),
  (13, 2, '100 g de cogumelos'),
  (13, 3, '1 colher de sopa de manteiga'),
  (13, 4, '2 fatias de pão'),
  (13, 5, 'Sal e pimenta a gosto'),

  (14, 1, '1 banana bem madura'),
  (14, 2, '2 ovos'),
  (14, 3, '4 colheres de sopa de flocos de aveia'),
  (14, 4, '1 pitada de canela'),
  (14, 5, '1 colher de chá de manteiga'),

  (15, 1, '1 lata de atum'),
  (15, 2, '1 lata de feijão-frade'),
  (15, 3, '1 ovo'),
  (15, 4, '1/2 cebola roxa'),
  (15, 5, 'Salsa picada a gosto'),
  (15, 6, 'Azeite e vinagre a gosto');

INSERT INTO passos (receita_id, ordem, texto) VALUES
  (4, 1, 'Cortar a cebola e o pimento em pedaços pequenos.'),
  (4, 2, 'Saltear a cebola e o pimento no azeite durante 3 minutos.'),
  (4, 3, 'Juntar os espinafres e deixar murchar.'),
  (4, 4, 'Bater os ovos com sal e pimenta e deitar por cima dos legumes.'),
  (4, 5, 'Cozinhar em lume brando até a omelete firmar, dobrar ao meio e servir.'),

  (5, 1, 'Picar a cebola e o alho e refogar no azeite.'),
  (5, 2, 'Juntar a carne picada e mexer até perder a cor rosada.'),
  (5, 3, 'Adicionar a polpa de tomate, o sal e os orégãos e deixar apurar 15 minutos.'),
  (5, 4, 'Entretanto, cozer o esparguete em água com sal.'),
  (5, 5, 'Escorrer o esparguete e servir com o molho por cima.'),

  (6, 1, 'Picar a cebola, o alho e o pimento e refogar no azeite.'),
  (6, 2, 'Juntar os cominhos e o colorau e mexer durante 1 minuto.'),
  (6, 3, 'Adicionar o tomate pelado e o feijão escorrido.'),
  (6, 4, 'Temperar com sal e deixar cozinhar 15 minutos em lume brando.'),
  (6, 5, 'Servir sozinho ou com arroz.'),

  (7, 1, 'Ligar o forno a 200 °C.'),
  (7, 2, 'Barrar as fatias de pão com manteiga por fora.'),
  (7, 3, 'Montar as tostas com o fiambre e o queijo no meio.'),
  (7, 4, 'Levar ao forno cerca de 8 minutos, virando a meio, até ficarem douradas.'),

  (8, 1, 'Cortar o chouriço em rodelas e a cebola em meias-luas.'),
  (8, 2, 'Saltear o chouriço no azeite até largar a gordura.'),
  (8, 3, 'Juntar a cebola, o alho e o colorau e cozinhar 3 minutos.'),
  (8, 4, 'Adicionar o grão escorrido e os espinafres e envolver bem.'),
  (8, 5, 'Deixar aquecer tudo durante 5 minutos e servir.'),

  (9, 1, 'Descascar e cortar as batatas, as cenouras, a cebola e a curgete.'),
  (9, 2, 'Pôr os legumes num tacho, cobrir com água e juntar sal.'),
  (9, 3, 'Cozer durante 25 minutos, até os legumes ficarem macios.'),
  (9, 4, 'Triturar tudo com a varinha mágica.'),
  (9, 5, 'Juntar os espinafres e o azeite e deixar ferver mais 5 minutos.'),

  (10, 1, 'Picar a cebola e o alho e refogar no azeite.'),
  (10, 2, 'Juntar o caril em pó e mexer durante 1 minuto.'),
  (10, 3, 'Adicionar o tomate pelado e o grão escorrido.'),
  (10, 4, 'Deitar o leite de coco e deixar cozinhar 10 minutos em lume brando.'),
  (10, 5, 'Servir com arroz.'),

  (11, 1, 'Cozer a massa em água com sal.'),
  (11, 2, 'Nos últimos 3 minutos, juntar as ervilhas à mesma panela.'),
  (11, 3, 'Escorrer, guardando um pouco da água da cozedura.'),
  (11, 4, 'Envolver com o pesto e um pouco dessa água, para o molho ficar cremoso.'),
  (11, 5, 'Servir com queijo ralado.'),

  (12, 1, 'Temperar as coxas com sal e colorau.'),
  (12, 2, 'Alourar as coxas no azeite, num tacho, e retirar.'),
  (12, 3, 'No mesmo tacho, refogar a cebola, o alho e a cenoura às rodelas.'),
  (12, 4, 'Voltar a pôr o frango, juntar o louro e um copo de água e deixar estufar 15 minutos.'),
  (12, 5, 'Juntar o arroz e duas chávenas de água a ferver e cozinhar mais 12 minutos.'),

  (13, 1, 'Laminar os cogumelos e saltear na manteiga até ficarem dourados.'),
  (13, 2, 'Bater os ovos com sal e pimenta.'),
  (13, 3, 'Deitar os ovos na frigideira e mexer em lume brando até ficarem cremosos.'),
  (13, 4, 'Torrar o pão e servir os ovos por cima.'),

  (14, 1, 'Esmagar a banana com um garfo.'),
  (14, 2, 'Juntar os ovos, a aveia e a canela e misturar bem.'),
  (14, 3, 'Aquecer uma frigideira com um pouco de manteiga.'),
  (14, 4, 'Deitar pequenas porções da massa e cozinhar 2 minutos de cada lado.'),

  (15, 1, 'Cozer o ovo durante 10 minutos e cortá-lo em quartos.'),
  (15, 2, 'Escorrer o atum e o feijão-frade.'),
  (15, 3, 'Picar a cebola roxa e a salsa.'),
  (15, 4, 'Misturar tudo numa taça e temperar com azeite, vinagre e sal.');

-- Categorias das receitas novas
-- (1 = Até 5 €, 2 = 15 minutos, 3 = Sem forno, 4 = Fim do mês)
INSERT INTO receita_categoria (receita_id, categoria_id) VALUES
  (4, 1),  (4, 2),  (4, 3),  (4, 4),    -- Omelete de Legumes
  (5, 1),  (5, 3),                      -- Esparguete à Bolonhesa
  (6, 1),  (6, 3),  (6, 4),             -- Chili de Feijão
  (7, 1),  (7, 2),  (7, 4),             -- Tostas Mistas no Forno (leva forno!)
  (8, 1),  (8, 2),  (8, 3),  (8, 4),    -- Grão Salteado com Chouriço
  (9, 1),  (9, 3),  (9, 4),             -- Sopa de Legumes
  (10, 1), (10, 3),                     -- Caril de Grão
  (11, 1), (11, 2), (11, 3), (11, 4),   -- Massa com Pesto e Ervilhas
  (12, 1), (12, 3),                     -- Frango no Tacho com Arroz
  (13, 1), (13, 2), (13, 3), (13, 4),   -- Ovos Mexidos com Cogumelos
  (14, 1), (14, 2), (14, 3), (14, 4),   -- Panquecas de Banana e Aveia
  (15, 1), (15, 2), (15, 3), (15, 4);   -- Salada de Atum com Feijão-Frade

  
-- =====================================================================
-- Utilizadores de teste e receitas guardadas
-- =====================================================================

-- A palavra-passe dos dois é "sos12345". Na base fica só o hash, criado com:
--   php -r "echo password_hash('sos12345', PASSWORD_DEFAULT);"
INSERT INTO utilizadores (id, nome, email, palavra_passe) VALUES
  (1, 'iris', 'iris@exemplo.pt', '$2y$10$6I74OIceZ5XNR0HDrscVk.yv3Ki2z.XCIchnojhKTzTL.TSEgkLyO'),
  (2, 'eduarda', 'eduarda@exemplo.pt', '$2y$10$YFkA3gwxx/VueoGY/93xS.cybUjski9W7XCrtUlbYKB299iNWslHG');

-- Receitas que cada uma já guardou nos favoritos
INSERT INTO favoritos (utilizador_id, receita_id) VALUES
  (1, 1), (1, 6), (1, 14),   -- iris: Massa de Atum, Chili de Feijão, Panquecas
  (2, 2), (2, 10);           -- eduarda: Wrap de Frango, Caril de Grão