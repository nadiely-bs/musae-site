CREATE DATABASE bd_musae;
USE bd_musae;

-- lembrar de analisar implementação do on delete cascade

-- ==========================================================
-- 1. ENTIDADES INDEPENDENTES
-- ==========================================================

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome_usuario VARCHAR(16) NOT NULL,
    sobrenome_usuario VARCHAR(70) NOT NULL,
    email_usuario VARCHAR(150) UNIQUE NOT NULL,
    senha_usuario VARCHAR(255) NOT NULL,
    img_usuario VARCHAR(100) NULL,
    rotulo_usuario ENUM('admin', 'comum') DEFAULT 'comum' NOT NULL,
    data_cadastro_usuario DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL
);

CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nome_categoria VARCHAR(50) NOT NULL,
    secao_categoria ENUM('receita', 'artigo') NOT NULL
);

CREATE TABLE ingredientes (
    id_ingrediente INT AUTO_INCREMENT PRIMARY KEY,
    nome_ingrediente VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE utensilios (
    id_utensilio INT AUTO_INCREMENT PRIMARY KEY,
    nome_utensilio VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE etiquetas (
    id_etiqueta INT AUTO_INCREMENT PRIMARY KEY,
    nome_etiqueta VARCHAR(50) NOT NULL,
    tipo_etiqueta ENUM('dieta', 'temperatura', 'evento') NOT NULL
);

-- ==========================================================
-- 2. ENTIDADES DEPENDENTES (HIERARQUIA E CONTEÚDO)
-- ==========================================================

CREATE TABLE subcategorias (
    id_subcategoria INT AUTO_INCREMENT PRIMARY KEY,
    nome_subcategoria VARCHAR(50) NOT NULL,
    
    id_categoria INT NOT NULL,
    
    CONSTRAINT fk_subcat_cat FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria) ON DELETE CASCADE
);

CREATE TABLE receitas (
    id_receita INT AUTO_INCREMENT PRIMARY KEY,
    titulo_receita VARCHAR(150) NOT NULL,
    subtitulo_receita VARCHAR(300) NOT NULL,
    img_receita VARCHAR(100) NOT NULL,
    dificuldade_receita ENUM('fácil', 'média', 'difícil') NOT NULL,
    tempo_preparo_receita TIME NOT NULL,
    texto_introducao_receita TEXT NOT NULL,
    porcoes_receita INT NOT NULL,
    tipo_porcao_receita VARCHAR(30),
    data_publicacao_receita DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
	visualizacoes_receita INT DEFAULT 0,
    
    id_autor INT NOT NULL,
    id_subcategoria INT NOT NULL,
    
    CONSTRAINT fk_receita_autor FOREIGN KEY (id_autor) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    CONSTRAINT fk_receita_subcat FOREIGN KEY (id_subcategoria) REFERENCES subcategorias(id_subcategoria) ON DELETE CASCADE
);

CREATE TABLE receita_passos (
    id_passo INT AUTO_INCREMENT PRIMARY KEY,
    ordem_passo INT NOT NULL,
    descricao_passo TEXT NOT NULL,
    img_passo VARCHAR(100) NULL,
    legenda_img_passo VARCHAR (150) NULL,
    
    id_receita INT NOT NULL,
    
    CONSTRAINT fk_rp_receita FOREIGN KEY (id_receita) REFERENCES receitas(id_receita) ON DELETE CASCADE
);

CREATE TABLE artigos (
    id_artigo INT AUTO_INCREMENT PRIMARY KEY,
    titulo_artigo VARCHAR(150) NOT NULL,
    subtitulo_artigo VARCHAR(300) NOT NULL,
    img_artigo VARCHAR(100) NOT NULL,
    data_publicacao_artigo DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
    visualizacoes_artigo INT DEFAULT 0,
    texto_introducao_artigo TEXT NOT NULL,
    
    id_autor INT NOT NULL,
    id_subcategoria INT NOT NULL,
    
    CONSTRAINT fk_artigo_autor FOREIGN KEY (id_autor) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    CONSTRAINT fk_artigo_subcat FOREIGN KEY (id_subcategoria) REFERENCES subcategorias(id_subcategoria) ON DELETE CASCADE
);

CREATE TABLE artigos_subtitulos (
    id_subtitulo INT AUTO_INCREMENT PRIMARY KEY,
    ordem_subtitulo INT NOT NULL,
    nome_subtitulo VARCHAR(100) NOT NULL,
    
    id_artigo INT NOT NULL,
    
    CONSTRAINT fk_as_artigo FOREIGN KEY (id_artigo) REFERENCES artigos(id_artigo) ON DELETE CASCADE
);

CREATE TABLE artigos_blocos (
    id_bloco INT AUTO_INCREMENT PRIMARY KEY,
    ordem_bloco INT NOT NULL,
    tipo_bloco ENUM('texto', 'imagem') NOT NULL,
    conteudo_texto TEXT NULL,
    img_bloco VARCHAR(100) NULL,
    legenda_img_bloco VARCHAR(150) NULL,
    
    id_subtitulo INT NOT NULL,
    
    CONSTRAINT fk_ab_subtitulo FOREIGN KEY (id_subtitulo) REFERENCES artigos_subtitulos(id_subtitulo) ON DELETE CASCADE
);

-- ==========================================================
-- 3. TABELAS DE RELACIONAMENTO (MUITOS PARA MUITOS)
-- ==========================================================

CREATE TABLE receita_ingredientes (
    id_receita INT,
    id_ingrediente INT,
    
    medida_ingrediente VARCHAR(30) NOT NULL,
    quantidade_ingrediente DECIMAL(5,2) NOT NULL,
    
    PRIMARY KEY (id_receita, id_ingrediente),
    
    CONSTRAINT fk_ri_receita FOREIGN KEY (id_receita) REFERENCES receitas(id_receita) ON DELETE CASCADE,
    CONSTRAINT fk_ri_ingrediente FOREIGN KEY (id_ingrediente) REFERENCES ingredientes(id_ingrediente)
);

CREATE TABLE receita_utensilios (
    id_receita INT,
    id_utensilio INT,
    
    PRIMARY KEY (id_receita, id_utensilio),
    
    CONSTRAINT fk_ru_receita FOREIGN KEY (id_receita) REFERENCES receitas(id_receita) ON DELETE CASCADE,
    CONSTRAINT fk_ru_utensilio FOREIGN KEY (id_utensilio) REFERENCES utensilios(id_utensilio)
);

CREATE TABLE receita_etiquetas (
    id_receita INT,
    id_etiqueta INT,
    
    PRIMARY KEY (id_receita, id_etiqueta),
    
    CONSTRAINT fk_re_receita FOREIGN KEY (id_receita) REFERENCES receitas(id_receita) ON DELETE CASCADE,
    CONSTRAINT fk_re_etiqueta FOREIGN KEY (id_etiqueta) REFERENCES etiquetas(id_etiqueta)
);

-- ==========================================================
-- 4. INTERAÇÃO
-- ==========================================================

CREATE TABLE favoritos_salvos (
    id_referencia INT NOT NULL,
    secao_fs ENUM('receita', 'artigo'),
    tipo_fs ENUM('favorito', 'salvo'),
    data_interacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    
	id_usuario INT NOT NULL,
    
    PRIMARY KEY (id_usuario, id_referencia, secao_fs, tipo_fs),
    
    CONSTRAINT fk_interacao_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

-- drop database bd_musae;
-- select * from usuarios;