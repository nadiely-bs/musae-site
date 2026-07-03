USE bd_musae;

INSERT INTO usuarios (nome_usuario, sobrenome_usuario, email_usuario, senha_usuario, img_usuario, rotulo_usuario)
VALUES ('Usuário', 'Teste', 'usuario@email.com', '12345678', 'miffy.jpg', 'admin');

-- ==========================================================
-- 1. INSERÇÃO DE INGREDIENTES E UTENSÍLIOS
-- ==========================================================
INSERT INTO ingredientes (nome_ingrediente) VALUES 
('Leite Condensado'),
('Manteiga Sem Sal'),
('Chocolate em Pó 50%'),
('Granulado de Chocolate Gourmet'),
('Ovos'),
('Açúcar'),
('Óleo'),
('Essência de Baunilha'),
('Vinagre de Vinho'),
('Corante Alimentício Vermelho'),
('Farinha de Trigo'),
('Sal'),
('Fermento em Pó'),
('Iogurte Natural Integral'),
('Creme de Leite'),
('Requeijão Cremoso'),
('Morango(s)'),
('Suco de Limão'),
('Polvilho Doce'),
('Leite Integral'),
('Queijo'),
('Batata(s) Grande(s)'),
('Dente de Alho'),
('Pimenta do Reino'),
('Azeite de Oliva'),
('Alecrim'),
('Água'),
('Café Moído'),
('Hibisco Seco');


INSERT INTO utensilios (nome_utensilio) VALUES 
('Panela de Fundo Grosso'),
('Espátula de Silicone'),
('Tigela'),
('Fuê'),
('Forma para Assar'),
('Balança de Cozinha'),
('Colher de Pau'),
('Ralador'),
('Pincel de Cozinha'),
('Frigideira'),
('Caneca'),
('Xícara'),
('Copo'),
('Liquidificador');

-- ==========================================================
-- 2. INSERÇÃO DA RECEITA EXEMPLO
-- ==========================================================
INSERT INTO receitas (
    titulo_receita, 
    subtitulo_receita, 
    img_receita, 
    dificuldade_receita, 
    tempo_preparo_receita, 
    texto_introducao_receita, 
    porcoes_receita, 
    tipo_porcao_receita,
    
    id_autor, 
    id_subcategoria
) VALUES (
    'Brigadeiro Gourmet', 
    'Uma versão sofisticada, ultra cremosa e irresistível do docinho mais amado do Brasil.', 
    'brigadeiro.png',
    'fácil',
    '00:40:00', 
    'O segredo do brigadeiro gourmet perfeito está na qualidade dos ingredientes e no tempo correto de fogo. Usar uma panela de fundo grosso garante que ele não queime e atinja o ponto de enrolar perfeito de forma homogênea.', 
    30, 
    'unidades', 
    1,
    1
);

INSERT INTO receita_ingredientes (id_receita, id_ingrediente, medida_ingrediente, quantidade_ingrediente) VALUES 
(1, 1, 'Gramas', 395.00),
(1, 2, 'Gramas', 20.00),
(1, 3, 'Gramas', 30.00),
(1, 4, 'Gramas', 150.00);

INSERT INTO receita_utensilios (id_receita, id_utensilio) VALUES 
(1, 1),
(1, 2),
(1, 3);

-- ==========================================================
-- 3. POVOAMENTO TESTE DE RECEITAS
-- ==========================================================

-- DOCES
-- Subcategoria 2: Massas Doces
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, tipo_porcao_receita, id_autor, id_subcategoria)
VALUES ('Bolo Red Velvet', 'Vermelho e delicioso!', 'bolo.png', 'media', '01:00:00', 'Clássico das festas.', 12, 'Pedaços', 1, 2);
-- Subcategoria 3: Complementos & Docinhos
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, tipo_porcao_receita, id_autor, id_subcategoria)
VALUES ('Geleia de Morango', 'Caseira e natural', 'geleia.png', 'facil', '00:30:00', 'Acompanhamento perfeito.', 1, 'Pote', 1, 3);

-- SALGADOS
-- Subcategoria 4: Massas Salgadas
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, tipo_porcao_receita, id_autor, id_subcategoria)
VALUES ('Pão de Queijo', 'Delícia mineira', 'paodequeijo.png', 'facil', '00:40:00', 'Pãozinho de polvilho com queijo.', 20, 'Unidades', 1, 4);

-- Subcategoria 5: Acompanhamentos & Aperitivos
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, tipo_porcao_receita, id_autor, id_subcategoria)
VALUES ('Batata Rústica', 'Crocante por fora', 'batata.png', 'facil', '00:40:00', 'Temperada com alecrim.', 4, 'Porções', 1, 5);

-- Subcategoria 6: Outros
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, tipo_porcao_receita, id_autor, id_subcategoria)
VALUES ('Omelete de Ervas', 'Rápido e nutritivo', 'omelete.png', 'facil', '00:10:00', 'Para um jantar leve.', 1, 'Porção', 1, 6);

-- BEBIDAS
-- Subcategoria 7: Cafés
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, tipo_porcao_receita, id_autor, id_subcategoria)
VALUES ('Café Expresso', 'Energia pura', 'cafe.png', 'facil', '00:05:00', 'Café forte e quente.', 1, 'Xícara', 1, 7);

-- Subcategoria 8: Chás
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, tipo_porcao_receita, id_autor, id_subcategoria)
VALUES ('Chá de Hibisco', 'Refrescante e digestivo', 'cha.png', 'facil', '00:05:00', 'Flor de hibisco colhida na hora.', 2, 'Xícaras', 1, 8);

-- Subcategoria 9: Vitaminas & Shakes
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, tipo_porcao_receita, id_autor, id_subcategoria)
VALUES ('Vitamina de Morango', 'Energia para o dia', 'vitamina.png', 'facil', '00:05:00', 'Bebida cremosa.', 1, 'Copo', 1, 9);

-- Subcategoria 10: Refrescos & Especiais
INSERT INTO receitas (titulo_receita, subtitulo_receita, img_receita, dificuldade_receita, tempo_preparo_receita, texto_introducao_receita, porcoes_receita, tipo_porcao_receita, id_autor, id_subcategoria)
VALUES ('Limonada Suíça', 'Com leite condensado', 'limonada.png', 'facil', '00:10:00', 'Bebida geladinha.', 4, 'Copos', 1, 10);

-- ==========================================================
-- 4. VÍNCULO DE INGREDIENTES (tabela receita_ingredientes)
-- ==========================================================
INSERT INTO receita_ingredientes (id_receita, id_ingrediente, medida_ingrediente, quantidade_ingrediente) VALUES 
-- Receita: Bolo Red Velvet
(2, 5, 'Unidade(s)', 3.00),
(2, 6, 'Gramas', 275.00),
(2, 7, 'mL', 210.00),      
(2, 8, 'Colher(es) de chá', 1.00), 
(2, 9, 'mL', 12.00),      
(2, 10, 'Colher(es) de chá', 1.00),
(2, 3, 'Gramas', 20.00),         
(2, 11, 'Gramas', 205.00),         
(2, 12, 'Pitada', 1.00),      
(2, 13, 'Gramas', 14.00),        
(2, 14, 'Gramas', 170.00),
(2, 1, 'Gramas', 395.00),         
(2, 15, 'Gramas', 300.00),         
(2, 16, 'Gramas', 115.00),

-- Receita: Geleia de Morango
(3, 6, 'Gramas', 130.00),
(3, 17, 'Gramas', 340.00),
(3, 18, 'mL', 5.00),

-- Receita: Pão de Queijo
(4, 19, 'Gramas', 500.00),   
(4, 7, 'mL', 150.00),   
(4, 20, 'mL', 250.00),  
(4, 5, 'Unidade(s)', 3.00),     
(4, 21, 'Gramas', 300.00),
(4, 12, 'Pitada', 1.00),

-- Receita: Batata Rústica
(5, 22, 'Unidade(s)', 5.00),      
(5, 26, 'Ramo(s)', 2.00),    
(5, 12, 'Pitada', 1.00),      
(5, 24, 'Pitada', 1.00),   
(5, 23, 'Unidade(s)', 10.00), 
(5, 25, 'Fio', 1.00),

-- Receita: Omelete de Ervas
(6, 5, 'Unidade(s)', 2.00),   
(6, 12, 'Pitada', 1.00),      
(6, 24, 'Pitada', 1.00),        
(6, 26, 'Ramo(s)', 1.00),     
(6, 2, 'Gramas', 10.00), 
       
-- Receita: Café Expresso
(7, 28, 'mL', 50.00),        
(7, 27, 'Gramas', 10.00),   
    
-- Receita: Chá de Hibisco
(8, 28, 'mL', 500.00),        
(8, 29, 'Gramas', 10.00),   
     
-- Receita: Vitamina de Morango
(9, 17, 'Gramas', 200.00),     
(9, 20, 'mL', 200.00),           
(9, 6, 'Gramas', 20.00),    
     
-- Receita: Limonada Suíça
(10, 18, 'mL', 50.00),           
(10, 1, 'Gramas', 100.00),       
(10, 27, 'mL', 500.00);           

-- ==========================================================
-- 5. VÍNCULO DE UTENSÍLIOS (tabela receita_utensilios)
-- ==========================================================
INSERT INTO receita_utensilios (id_receita, id_utensilio) VALUES 
-- Receita: Bolo Red Velvet
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(2, 6),
-- Receita: Geleia de Morango
(3, 1),
(3, 7),
(3, 2),
-- Receita: Pão de Queijo
(4, 1),
(4, 5),
(4, 6),
(4, 8),
-- Receita: Batata Rústica
(5, 3),
(5, 5),
-- Receita: Omelete de Ervas
(6, 3), 
(6, 4), 
(6, 10),
-- Receita: Café Expresso
(7, 1), 
(7, 11), 
-- Receita: Chá de Hibisco
(8, 1),  
(8, 12), 
-- Receita: Vitamina de Morango
(9, 13), 
(9, 14),
-- Receita: Limonada Suíça
(10, 13), 
(10, 14);

-- ==========================================================
-- 6. VÍNCULO DE ETIQUETAS (tabela receita_etiquetas)
-- ==========================================================
INSERT INTO receita_etiquetas (id_receita, id_etiqueta) VALUES 
-- Receita: Brigadeiro Gourmet
(1, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Aniversário')),
(1, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Gelado')),

-- Receita: Bolo Red Velvet
(2, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Gelado')),
(2, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Aniversário')),

-- Receita: Geleia de Morango
(3, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Gelado')),
(3, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Vegano')),
(3, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Sem Glúten')),
(3, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Vegetariano')),

-- Receita: Pão de Queijo
(4, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Quente')),
(4, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Vegetariano')),

-- Receita: Batata Rústica
(5, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Quente')),
(5, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Vegano')),
(5, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Sem Glúten')),

-- Receita: Omelete de Ervas
(6, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Quente')),
(6, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Vegetariano')),
(6, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Sem Glúten')),

-- Receita: Café Expresso
(7, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Quente')),
(7, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Vegano')),

-- Receita: Chá de Hibisco
(8, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Quente')),
(8, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Vegano')),

-- Receita: Vitamina de Morango
(9, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Gelado')),
(9, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Vegetariano')),

-- Receita: Limonada Suíça
(10, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Gelado')),
(10, (SELECT id_etiqueta FROM etiquetas WHERE nome_etiqueta = 'Vegetariano'));

-- ==========================================================
-- 7. PASSOS DA RECEITA (deixando img de passos e legenda vazios/NULL, para poder facilitar)
-- ==========================================================
INSERT INTO receita_passos (ordem_passo, descricao_passo, img_passo, legenda_img_passo, id_receita) VALUES 
-- Receita: Brigadeiro Gourmet
(1, 'Na panela de fundo grosso, adicione o leite condensado, a manteiga e o chocolate em pó. Misture tudo muito bem antes de levar ao fogo para evitar pelotas.', NULL, NULL, 1),
(2, 'Leve a panela ao fogo baixo e mexa continuamente com a espátula de silicone, raspando bem o fundo e as laterais para não queimar.', NULL, NULL, 1),
(3, 'Cozinhe até que a massa engrosse e desgrude totalmente do fundo da panela (ponto de bloco). Ao levantar a espátula, a massa deve cair em pedaços e não em fio.', NULL, NULL, 1),
(4, 'Despeje o brigadeiro em um prato untado ou coberto com plástico filme em contato e deixe esfriar completamente em temperatura ambiente.', NULL, NULL, 1),
(5, 'Após esfriar, unte as mãos com um pouco de manteiga, modele bolinhas de aproximadamente 15g e passe-as no granulado gourmet.', NULL, NULL, 1),

-- Receita: Bolo Red Velvet
(1, 'Preaqueça o forno a 180 °C e unte a forma. Reserve.', NULL, NULL, 2),
(2, 'Em uma tigela grande, adicione os ovos, o açúcar e o óleo. Misture bem com um fuê até obter uma mistura homogênea.', NULL, NULL, 2),
(3, 'Acrescente o iogurte natural, o leite condensado e a essência de baunilha. Continue misturando até ficar bem incorporado.', NULL, NULL, 2),
(4, 'Adicione o corante alimentício vermelho e misture até atingir uma cor uniforme e intensa.', NULL, NULL, 2),
(5, 'Peneire a farinha de trigo, o chocolate em pó e a pitada de sal. Em seguida, incorpore essa mistura seca, misturando com cuidado para não formar grumos.', NULL, NULL, 2),
(6, 'Adicione o vinagre à massa e misture levemente. Por último, acrescente o fermento em pó e mexa suavemente apenas para incorporar.', NULL, NULL, 2),
(7, 'Despeje a massa na forma untada com a ajuda de uma espátula e leve ao forno por aproximadamente 35 a 45 minutos, ou até que ao inserir um palito ele saia limpo.', NULL, NULL, 2),
(8, 'Em outra tigela, misture o creme de leite com o requeijão cremoso até obter um creme liso e homogêneo.', NULL, NULL, 2),
(10, 'Com o bolo já frio, corte-o no sentido horizontal em 3 partes', NULL, NULL, 2),
(11, 'Utilize a própria forma que assou o bolo para fazer a montagem. Coloque uma das partes da massa e coloque uma camada de Recheio. Repita o processo até o último pedaço de massa.', NULL, NULL, 2),
(12, 'Desenforme o bolo e cubra com a cobertura. Utilize os próprios farelos do bolo e frutas vermelhas para a decoração.', NULL, NULL, 2),

-- Receita: Geleia de Morango
(1, 'Em uma panela, adicione os morangos picados e o açúcar. Misture bem e deixe descansar por alguns minutos até que os morangos comecem a soltar líquido.', NULL, NULL, 3),
(2, 'Leve a panela ao fogo baixo e mexa ocasionalmente até que os morangos comecem a se desmanchar.', NULL, NULL, 3),
(3, 'Com a ajuda de uma colher ou espátula, amasse levemente os pedaços de morango para obter uma textura mais uniforme.', NULL, NULL, 3),
(4, 'Adicione o suco de limão e misture bem. Continue cozinhando em fogo baixo, mexendo de vez em quando para não grudar no fundo da panela.', NULL, NULL, 3),
(5, 'Cozinhe até que a mistura reduza e atinja uma consistência mais espessa, semelhante a uma geleia.', NULL, NULL, 3),
(6, 'Desligue o fogo e deixe a geleia esfriar completamente antes de armazenar.', NULL, NULL, 3),
(7, 'Transfira para um recipiente limpo e com tampa e leve à geladeira.', NULL, NULL, 3),

-- Receita: Pão de Queijo
(1, 'Preaqueça o forno a 180 °C e unte uma assadeira.', NULL, NULL, 4),
(2, 'Em uma panela, aqueça o leite, o óleo e o sal até começar a ferver levemente.', NULL, NULL, 4),
(3, 'Em uma tigela, coloque o polvilho e despeje a mistura quente por cima. Misture bem até formar uma massa homogênea.', NULL, NULL, 4),
(4, 'Deixe a massa amornar e adicione os ovos, misturando bem até incorporar completamente.', NULL, NULL, 4),
(5, 'Rale o queijo. Acrescente-o e misture até obter uma massa uniforme e levemente pegajosa.', NULL, NULL, 4),
(6, 'Com as mãos levemente untadas, modele bolinhas e distribua na assadeira, deixando espaço entre elas.', NULL, NULL, 4),
(7, 'Leve ao forno por aproximadamente 20 a 30 minutos, ou até que os pães de queijo estejam levemente dourados.', NULL, NULL, 4),
(8, 'Retire do forno e sirva ainda quente.', NULL, NULL, 4),

-- Receita: Batata Rústica
(1, 'Preaqueça o forno a 200 °C.', NULL, NULL, 5),
(2, 'Lave bem as batatas e corte em pedaços grandes, mantendo a casca.', NULL, NULL, 5),
(3, 'Em uma tigela, adicione as batatas, o alho, o azeite, o sal, a pimenta e o alecrim. Misture bem.', NULL, NULL, 5),
(4, 'Distribua as batatas em uma assadeira.', NULL, NULL, 5),
(5, 'Leve ao forno por aproximadamente 30 a 40 minutos, ou até ficarem douradas e macias.', NULL, NULL, 5),
(6, 'Retire do forno e sirva quente.', NULL, NULL, 5),

-- Receita: Omelete de Ervas
(1, 'Em uma tigela, quebre os ovos e misture bem.', NULL, NULL, 6),
(2, 'Adicione o sal, a pimenta e o alecrim picado. Misture novamente.', NULL, NULL, 6),
(3, 'Leve uma frigideira ao fogo e adicione a manteiga.', NULL, NULL, 6),
(4, 'Despeje a mistura de ovos e cozinhe em fogo baixo até firmar.', NULL, NULL, 6),
(5, 'Dobre a omelete ao meio e sirva.', NULL, NULL, 6),

-- Receita: Café Expresso
(1, 'Aqueça a água até quase ferver.', NULL, NULL, 7),
(2, 'Adicione o café moído em um recipiente com filtro.', NULL, NULL, 7),
(3, 'Despeje a água quente sobre o café.', NULL, NULL, 7),
(4, 'Sirva na caneca, adicione açúcar se achar necessário.', NULL, NULL, 7),

-- Receita: Chá de Hibisco
(1, 'Aqueça a água até ferver.', NULL, NULL, 8),
(2, 'Adicione o hibisco seco na água.', NULL, NULL, 8),
(3, 'Deixe em infusão por alguns minutos.', NULL, NULL, 8),
(4, 'Coe se necessário e sirva.', NULL, NULL, 8),

-- Receita: Vitamina de Morango
(1, 'No liquidificador, adicione os morangos, o leite e o açúcar.', NULL, NULL, 9),
(2, 'Bata bem até obter uma mistura homogênea.', NULL, NULL, 9),
(3, 'Despeje no copo e sirva.', NULL, NULL, 9),

-- Receita: Limonada Suíça
(1, 'No liquidificador, adicione o suco de limão, o leite condensado e a água.', NULL, NULL, 10),
(2, 'Bata bem até ficar homogêneo.', NULL, NULL, 10),
(3, 'Sirva em copos.', NULL, NULL, 10);

-- ==========================================================
-- 8. INSERÇÃO DO ARTIGO EXEMPLO
-- ==========================================================
-- Subcategoria 13: História & Origens
INSERT INTO artigos (id_artigo, titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES (
    1, 
    'A Origem do Chocolate', 
    'De bebida sagrada e amarga dos deuses astecas ao ouro negro que conquistou o paladar do mundo moderno.', 
    'chocolate.png',
    'O chocolate que conhecemos hoje, doce, sólido e derretendo na boca, passou por uma metamorfose impressionante ao longo dos séculos. Muito antes de virar barra em mercados europeus, o fruto do cacaueiro era sinônimo de status, misticismo e poder na Mesoamérica. Para civilizações antigas, o chocolate não era um doce, mas sim uma bebida densa, amarga, condimentada e extremamente valiosa, reservada quase que exclusivamente para a elite e rituais espirituais.', 
    1, 
    13 -- Subcategoria 13: História & Origens
);

-- 8.1 INSERÇÃO DOS SUBTÍTULOS E SEUS BLOCOS DE CONTEÚDO
-- Bloco 1: O Alimento dos Deuses
INSERT INTO artigos_subtitulos (id_subtitulo, ordem_subtitulo, nome_subtitulo, id_artigo)
VALUES (1, 1, 'Alimento dos Deuses', 1);

-- Bloco de Texto do Subtítulo 1
INSERT INTO artigos_blocos (ordem_bloco, tipo_bloco, conteudo_texto, img_bloco, legenda_img_bloco, id_subtitulo)
VALUES (1, 'texto', 'Os primeiros registros do consumo do cacau remontam aos Olmecas, por volta de 1500 a.C. No entanto, foram os Maias que transformaram o grão em uma parte central de sua cultura. Eles colhiam as sementes, deixavam-nas fermentar, secar e depois as torravam para moer até virar uma pasta fina. Misturada com água, farinha de milho, pimenta e outras especiarias, a bebida era batida vigorosamente até formar uma espuma espessa, considerada a parte mais nobre da preparação. O líquido, chamado de "xocolatl" (água amarga), era associado à fertilidade e à energia vital.', NULL, NULL, 1);

-- Bloco de Imagem do Subtítulo 1
INSERT INTO artigos_blocos (ordem_bloco, tipo_bloco, conteudo_texto, img_bloco, legenda_img_bloco, id_subtitulo)
VALUES (2, 'imagem', NULL, 'ilustracao.png', 'Ilustração da antiga cidade maia de Calakmul representa o preparo e o consumo do cacau.', 1);


-- Bloco 2: Moeda de Troca
INSERT INTO artigos_subtitulos (id_subtitulo, ordem_subtitulo, nome_subtitulo, id_artigo)
VALUES (2, 2, 'Moeda de Troca Asteca', 1);

-- Bloco de Texto do Subtítulo 2
INSERT INTO artigos_blocos (ordem_bloco, tipo_bloco, conteudo_texto, img_bloco, legenda_img_bloco, id_subtitulo)
VALUES (1, 'texto', 'Quando os Astecas dominaram a região, o cacau ganhou ainda mais valor comercial, já que o clima seco de sua capital impedia o cultivo da planta. Os grãos passaram a ser cobrados como impostos das tribos conquistadas e transformaram-se oficialmente em moedas de troca. Para se ter uma ideia do valor, quatro grãos compravam uma abóbora, e cem grãos podiam comprar um bom assistente ou mercadoria de alto valor. O imperador Montezuma era conhecido por consumir dezenas de taças de chocolate por dia, acreditando que a bebida lhe dava vigor físico e sabedoria extrema.', NULL, NULL, 2);

-- Bloco de Imagem do Subtítulo 2
INSERT INTO artigos_blocos (ordem_bloco, tipo_bloco, conteudo_texto, img_bloco, legenda_img_bloco, id_subtitulo)
VALUES (2, 'imagem', NULL, 'montezuma.png', 'Ilustração histórica retratando o imperador asteca Montezuma.', 2);


-- Bloco 3: A Chegada na Europa
INSERT INTO artigos_subtitulos (id_subtitulo, ordem_subtitulo, nome_subtitulo, id_artigo)
VALUES (3, 3, 'A Chegada na Europa', 1);

-- Bloco de Texto do Subtítulo 3
INSERT INTO artigos_blocos (ordem_bloco, tipo_bloco, conteudo_texto, img_bloco, legenda_img_bloco, id_subtitulo)
VALUES (1, 'texto', 'Em 1519, o conquistador espanhol Hernán Cortés conheceu a bebida na corte de Montezuma. Inicialmente, os espanhóis detestaram o gosto amargo e gorduroso do xocolatl nativo. Porém, ao levarem os grãos para a Espanha, alguém teve a brilhante ideia de retirar as pimentas e adicionar açúcar de cana, canela e baunilha, servindo a mistura bem quente. Essa nova versão adocicada virou uma febre instantânea e secreta entre a realeza espanhola, que escondeu o segredo do chocolate do restante do mundo por quase um século antes dele se espalhar pela França e Inglaterra, iniciando a revolução industrial do doce.', NULL, NULL, 3);


-- ==========================================================
-- 9. POVOAMENTO TESTE DE ARTIGOS
-- ==========================================================
-- DICAS
-- Subcategoria 11: Técnicas de Preparo
INSERT INTO artigos (titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES ('Como Cortar Cebola', 'Sem chorar e com precisão', 'cebola.png', 'Aprenda a técnica correta do corte em cubos.', 1, 11);

-- Subcategoria 12: Guias
INSERT INTO artigos (titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES ('Guia de Temperos', 'O que combina com o quê?', 'temperos.png', 'Um manual prático para nunca errar na mão.', 1, 12);

-- EXPLORAÇÕES
-- Subcategoria 14: Curiosidades
INSERT INTO artigos (titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES ('Por que o fermento cresce?', 'A ciência na cozinha', 'fermento.png', 'Entenda a reação química por trás dos pães.', 1, 14);

-- Subcategoria 15: Mundo & Atualidades
INSERT INTO artigos (titulo_artigo, subtitulo_artigo, img_artigo, texto_introducao_artigo, id_autor, id_subcategoria)
VALUES ('Gastronomia Molecular', 'O futuro no prato', 'molecular.png', 'As novas tendências que estão mudando os restaurantes.', 1, 15);