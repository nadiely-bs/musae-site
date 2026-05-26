USE bd_musae;

-- ==========================================================
-- POVOAMENTO INICIAL (CATEGORIAS E SUBCATEGORIAS, ETIQUETAS)
-- ==========================================================

-- Categorias Principais
INSERT INTO categorias (id_categoria, nome_categoria, secao_categoria) VALUES 
(1, 'Doces', 'receita'),
(2, 'Salgados', 'receita'),
(3, 'Bebidas', 'receita'),
(4, 'Dicas', 'artigo'),
(5, 'Explorações', 'artigo');

-- Subcategorias
INSERT INTO subcategorias (nome_subcategoria, id_categoria) VALUES 
-- Doces
('Confeitaria', 1), 
('Massas Doces', 1), 
('Complementos & Docinhos', 1),
-- Salgados
('Massas Salgadas', 2), 
('Acompanhamentos & Aperitivos', 2),
('Outros', 2),
-- Bebidas
('Cafés', 3), 
('Chás', 3), 
('Vitaminas & Shakes', 3),
('Refrescos & Especiais', 3),
-- Dicas (Artigos)
('Técnicas de Preparo', 4), 
('Guias', 4),
-- Explorações (Artigos)
('História & Origens', 5), 
('Curiosidades', 5), 
('Mundo & Atualidades', 5);

-- Dieta
INSERT INTO etiquetas (nome_etiqueta, tipo_etiqueta) VALUES 
('Vegano', 'dieta'),
('Vegetariano', 'dieta'),
('Sem Glúten', 'dieta'),
('Sem Lactose', 'dieta');

-- Temperatura
INSERT INTO etiquetas (nome_etiqueta, tipo_etiqueta) VALUES 
('Gelado', 'temperatura'),
('Quente', 'temperatura');

-- Eventos
INSERT INTO etiquetas (nome_etiqueta, tipo_etiqueta) VALUES 
('Natal', 'evento'),
('Ano-Novo', 'evento'),
('Páscoa', 'evento'),
('Halloween', 'evento'),
('Aniversário', 'evento');

-- ==========================================================
-- POVOAMENTO TESTE DE RECEITAS
-- ==========================================================
-- autor
INSERT INTO usuarios (nome_usuario, email_usuario, senha_usuario, rotulo_usuario) 
VALUES ('Admin Musae', 'admin@musae.com', 'senha123', 'admin');

-- DOCES
-- Subcategoria 1: Confeitaria
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Brigadeiro Tradicional', 'O clássico brasileiro', 'brigadeiro.png', 'facil', '00:20:00', 'Um doce feito de chocolate e leite condensado.', 10, 1, 1);
-- Subcategoria 2: Massas Doces
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Bolo Red Velvet', 'Vermelho e delicioso!', 'bolo.png', 'media', '01:00:00', 'Clássico das festas.', 12, 1, 2);
-- Subcategoria 3: Complementos & Docinhos
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Geleia de Morango', 'Caseira e natural', 'geleia.png', 'facil', '00:30:00', 'Acompanhamento perfeito.', 1, 1, 3);

-- SALGADOS
-- Subcategoria 4: Massas Salgadas
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Pão de Queijo', 'Delícia mineira', 'paodequeijo.png', 'facil', '00:40:00', 'Pãozinho de polvilho com queijo.', 20, 1, 4);
-- Subcategoria 5: Acompanhamentos & Aperitivos
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Batata Rústica', 'Crocante por fora', 'batata.png', 'facil', '00:40:00', 'Temperada com alecrim.', 4, 1, 5);
-- Subcategoria 6: Outros
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Omelete de Ervas', 'Rápido e nutritivo', 'omelete.png', 'facil', '00:10:00', 'Para um jantar leve.', 1, 1, 6);

-- BEBIDAS
-- Subcategoria 7: Cafés
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Café Expresso', 'Energia pura', 'cafe.png', 'facil', '00:05:00', 'Café forte e quente.', 1, 1, 7);
-- Subcategoria 8: Chás
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Chá de Hibisco', 'Refrescante e digestivo', 'cha.png', 'facil', '00:05:00', 'Flor de hibisco colhida na hora.', 2, 1, 8);
-- Subcategoria 9: Vitaminas & Shakes
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Vitamina de Morango', 'Energia para o dia', 'vitamina.png', 'facil', '00:05:00', 'Bebida cremosa.', 1, 1, 9);
-- Subcategoria 10: Refrescos & Especiais
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, id_autor, id_subcategoria)
VALUES ('Limonada Suíça', 'Com leite condensado', 'limonada.png', 'facil', '00:10:00', 'Bebida geladinha.', 4, 1, 10);


-- INGREDIENTES E PASSOS
-- Ingredientes básicos
INSERT INTO ingredientes (nome_ingrediente) VALUES ('Leite Condensado'), ('Polvilho'), ('Café em pó');

-- Relacionando um ingrediente ao Brigadeiro (ID 1)
INSERT INTO receita_ingredientes (id_receita, id_ingrediente, medida_ingrediente, quantidade_ingrediente)
VALUES (1, 1, 'Lata', 1.00);

-- Passo básico para o Brigadeiro
INSERT INTO receita_passos (ordem_passo, descricao_passo, id_receita)
VALUES (1, 'Misture tudo na panela e mexa até desgrudar do fundo.', 1);


-- ==========================================================
-- POVOAMENTO TESTE DE ARTIGOS
-- ==========================================================
-- DICAS
-- Subcategoria 11: Técnicas de Preparo
INSERT INTO artigos (titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES ('Como Cortar Cebola', 'Sem chorar e com precisão', 'cebola.png', 'Aprenda a técnica correta do corte em cubos.', 1, 11);

-- Subcategoria 12: Guias
INSERT INTO artigos (titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES ('Guia de Temperos', 'O que combina com o quê?', 'temperos.png', 'Um manual prático para nunca errar na mão.', 1, 12);

-- EXPLORAÇÕES
-- Subcategoria 13: História & Origens
INSERT INTO artigos (titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES ('A Origem do Chocolate', 'Dos Maias até a barra', 'chocolate.png', 'A jornada fascinante desse alimento sagrado.', 1, 13);

-- Subcategoria 14: Curiosidades
INSERT INTO artigos (titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES ('Por que o fermento cresce?', 'A ciência na cozinha', 'fermento.png', 'Entenda a reação química por trás dos pães.', 1, 14);

-- Subcategoria 15: Mundo & Atualidades
INSERT INTO artigos (titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES ('Gastronomia Molecular', 'O futuro no prato', 'molecular.png', 'As novas tendências que estão mudando os restaurantes.', 1, 15);
