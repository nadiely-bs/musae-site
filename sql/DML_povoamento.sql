USE bd_musae;

-- ==========================================================
-- POVOAMENTO (CATEGORIAS E SUBCATEGORIAS, ETIQUETAS)
-- ==========================================================

-- CATEGORIAS PRINCIPAIS
INSERT INTO categorias (id_categoria, nome_categoria, secao_categoria) VALUES 
(1, 'Doces', 'receita'),
(2, 'Salgados', 'receita'),
(3, 'Bebidas', 'receita'),
(4, 'Dicas', 'artigo'),
(5, 'Explorações', 'artigo');

-- SUBCATEGORIAS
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

-- ETIQUETAS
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