<?php
include 'view/include/cabecalho.php'; 
?>

<!-- BARRA DE SUBCATEGORIAS -->
<?php if (!empty($subcategorias)): ?>
    <nav class="barra_subcategorias">
        <ul>
            <?php foreach ($subcategorias as $sub): ?>
                <li>
                    <a href="index.php?action=blog&idCat=<?php echo $idCat; ?>&idSubcat=<?php echo $sub['id_subcategoria']; ?>">
                        <?php echo $sub['nome_subcategoria']; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
<?php endif; ?>

    <div class="container_titulo_btn">
        <div class="btn_filtros">
            <a href="javascript:void(0)" onclick="toggleSidebar()">
                <span class="material-symbols-rounded icon_filtro">filter_alt</span>Filtros
            </a>
        </div>

        <div class="titulo">
            <h1 class="titulo_bolinha">Blog</h1>
        </div>
    </div>

<div class="listagem_container">
    <!-- FILTROS (ESCONDIDOS POR PADRAO) -->
    <aside class="sidebar_filtros" id="sidebarFiltros">
        <form action="index.php" method="GET">
            <input type="hidden" name="action" value="artigos">

            <h3>Ordenar por</h3>
            <select name="ordem">
                <option value="data_publicacao_artigo DESC">Mais recentes (↑)</option>
                <option value="data_publicacao_artigo ASC">Mais antigos (↓)</option>
                <option value="visualizacoes_artigo DESC">Mais vistos (↑)</option>
                <option value="visualizacoes_artigo AASC">Menos vistos (↓)</option>
            </select>

            <button type="submit" class="btn_aplicar_filtros">
                <span class="btn_top_aplicar_filtros">Aplicar</span>
            </button>
        </form>
    </aside>

    <section class="conteudo_listagem">
        <div class="subtitulo">
            <p>Artigos incríveis para você ler!</p>
        </div>

        <h2 class="titulo_explorar">Explorando <?php echo $idCat ? 'categoria' : 'todas os artigos'; ?></h2>

        <div class="grid_artigos">
            <?php if (!empty($listaArtigos)): ?>
                <?php foreach ($listaArtigos as $rec): ?>
                    <div class="card_artigo">
                        <img src="imagens/<?php echo $rec['img_artigo']; ?>" alt="">
                        <h3><?php echo $rec['titulo_artigo']; ?></h3>
                        <p><?php echo $rec['subtitulo_artigo']; ?></p>
                        <a href="index.php?action=detalheArtigo&id=<?php echo $rec['id_artigo']; ?>">Ver mais</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum artigo encontrada para esta seleção.</p>
            <?php endif; ?>
        </div>

        <div id="mensagemNaoEncontrado" style="display: none; text-align: center; padding: 20px;">
            <p>Nenhum resultado encontrado para a sua busca.</p>
        </div>
    </section>

</div>

<?php 
include 'view/include/rodape.php'; 
?>