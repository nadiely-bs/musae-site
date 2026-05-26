<?php
include 'view/include/cabecalho.php'; 
?>

<!-- BARRA DE SUBCATEGORIAS -->
<?php if (!empty($subcategorias)): ?>
    <nav class="barra_subcategorias">
        <ul>
            <?php foreach ($subcategorias as $sub): ?>
                <li>
                    <a href="index.php?action=receitas&idCat=<?php echo $idCat; ?>&idSubcat=<?php echo $sub['id_subcategoria']; ?>">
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
        <h1 class="titulo_bolinha">Receitas</h1>
    </div>
</div>
<div class="subtitulo">
    <p>Receitas deliciosas para você fazer!</p>
</div>

<div class="listagem_container">

    <!-- FILTROS (ESCONDIDOS POR PADRAO) -->
    <aside class="sidebar_filtros" id="sidebarFiltros">
        <form action="index.php" method="GET">
            <input type="hidden" name="action" value="receitas">
            
            <h3>Temperatura</h3>
            <div class="grupo_filtro">
                <label><input type="checkbox" name="etiqueta[]" value="Quente"> Quente</label>
                <label><input type="checkbox" name="etiqueta[]" value="Gelado"> Gelado</label>
            </div>

            <h3>Dieta</h3>
            <div class="grupo_filtro">
                <label><input type="checkbox" name="etiqueta[]" value="Vegano"> Vegana</label>
                <label><input type="checkbox" name="etiqueta[]" value="Vegetariano"> Vegetariana</label>
                <label><input type="checkbox" name="etiqueta[]" value="Sem Glúten"> Sem Glúten</label>
                <label><input type="checkbox" name="etiqueta[]" value="Sem Lactose"> Sem Lactose</label>
            </div>

            <h3>Dificuldade</h3>
            <div class="grupo_filtro">
                <label><input type="checkbox" name="dificuldade[]" value="facil"> Fácil</label>
                <label><input type="checkbox" name="dificuldade[]" value="media"> Média</label>
                <label><input type="checkbox" name="dificuldade[]" value="dificil"> Difícil</label>
            </div>
            
            <h3>Eventos especiais</h3>
            <div class="grupo_filtro">
                <label><input type="checkbox" name="etiqueta[]" value="Natal"> Natal</label>
                <label><input type="checkbox" name="etiqueta[]" value="Ano-Novo"> Ano-Novo</label>
                <label><input type="checkbox" name="etiqueta[]" value="Aniversário"> Aniversário</label>
                <label><input type="checkbox" name="etiqueta[]" value="Páscoa"> Páscoa</label>
                <label><input type="checkbox" name="etiqueta[]" value="Halloween"> Halloween</label>
            </div>

            <h3>Ordenar por</h3>
            <select name="ordem">
                <option value="data_publicacao_receita DESC">Mais recentes (↑)</option>
                <option value="data_publicacao_receita ASC">Mais antigos (↓)</option>
                <option value="visualizacoes_receita DESC">Mais vistos (↑)</option>
                <option value="visualizacoes_receita AASC">Menos vistos (↓)</option>
            </select>

            <button type="submit" class="btn_aplicar_filtros">
                <span class="btn_top_aplicar_filtros">Aplicar</span>
            </button>
        </form>
    </aside>

    <section class="conteudo_listagem">

        <h2 class="titulo_explorar">Explorando <?php echo $idCat ? 'categoria' : 'todas as receitas'; ?></h2>

        <div class="grid_receitas">
            <?php if (!empty($listaReceitas)): ?>
                <?php foreach ($listaReceitas as $rec): ?>
                    <div class="card_receita">
                        <img src="imagens/<?php echo $rec['img_receita']; ?>" alt="">
                        <h3><?php echo $rec['titulo_receita']; ?></h3>
                        <p><?php echo $rec['subtitulo_receita']; ?></p>
                        <a href="index.php?action=detalheReceita&id=<?php echo $rec['id_receita']; ?>">Ver mais</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhuma receita encontrada para esta seleção.</p>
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