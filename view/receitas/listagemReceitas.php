<?php
include 'view/include/cabecalho.php'; 
?>

<!-- BARRA DE SUBCATEGORIAS -->
<?php if (!empty($subcategorias)): ?>
    <nav class="barra-subcategorias">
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

<div class="container-titulo-btn">
    <div class="btn-filtros">
        <a href="javascript:void(0)" onclick="toggleSidebar()">
            <span class="material-symbols-rounded icon-filtros">filter_alt</span>Filtros
        </a>
    </div>

    <div class="titulo-geral">
        <h1 class="titulo-bolinha">Receitas</h1>
    </div>
</div>

<div class="subtitulo-geral">
    <p>Receitas deliciosas para você fazer!</p>
</div>

<div class="listagem-container">

    <!-- FILTROS (ESCONDIDOS POR PADRAO) -->
    <aside class="sidebar-filtros" id="sidebarFiltros">
        <form action="index.php" method="GET">
            <input type="hidden" name="action" value="receitas">
            
            <div class="conteudo-filtros">
                <h3>Temperatura</h3>
                <div class="grupo-filtro">
                    <label><input type="checkbox" name="etiqueta[]" value="Quente"> Quente</label>
                    <label><input type="checkbox" name="etiqueta[]" value="Gelado"> Gelado</label>
                </div>

                <h3>Dieta</h3>
                <div class="grupo-filtro">
                    <label><input type="checkbox" name="etiqueta[]" value="Vegano"> Vegana</label>
                    <label><input type="checkbox" name="etiqueta[]" value="Vegetariano"> Vegetariana</label>
                    <label><input type="checkbox" name="etiqueta[]" value="Sem Glúten"> Sem Glúten</label>
                    <label><input type="checkbox" name="etiqueta[]" value="Sem Lactose"> Sem Lactose</label>
                </div>

                <h3>Dificuldade</h3>
                <div class="grupo-filtro">
                    <label><input type="checkbox" name="dificuldade[]" value="facil"> Fácil</label>
                    <label><input type="checkbox" name="dificuldade[]" value="media"> Média</label>
                    <label><input type="checkbox" name="dificuldade[]" value="dificil"> Difícil</label>
                </div>
                
                <h3>Eventos especiais</h3>
                <div class="grupo-filtro">
                    <label><input type="checkbox" name="etiqueta[]" value="Natal"> Natal</label>
                    <label><input type="checkbox" name="etiqueta[]" value="Ano-Novo"> Ano-Novo</label>
                    <label><input type="checkbox" name="etiqueta[]" value="Aniversário"> Aniversário</label>
                    <label><input type="checkbox" name="etiqueta[]" value="Páscoa"> Páscoa</label>
                    <label><input type="checkbox" name="etiqueta[]" value="Halloween"> Halloween</label>
                </div>

                <h3>Ordenar por</h3>
                <select name="ordem" class="campo-input">
                    <option value="data_publicacao_receita DESC">Mais recentes (↑)</option>
                    <option value="data_publicacao_receita ASC">Mais antigos (↓)</option>
                    <option value="visualizacoes_receita DESC">Mais vistos (↑)</option>
                    <option value="visualizacoes_receita ASC">Menos vistos (↓)</option>
                </select>
            </div>

            <button type="submit" class="btn-aplicar-filtros">
                <span class="btn-top-aplicar-filtros">Aplicar</span>
            </button>
        </form>
    </aside>

    <section class="conteudo-listagem">
        <div class="container-explorando">
            <h2>Explorando:</h2>
            
            <?php 
            // se o array das subcategorias não estiver vazio, se pega o nome da categoria da primeira linha
            if (!empty($subcategorias)) {
                $nomeCatAtual = $subcategorias[0]['nome_categoria'];
            } 
            else {
                $nomeCatAtual = "";
            }

            // descobre se o usuário clicou em alguma subcategoria filtrada pela URL
            $idCatAtual = isset($_GET['idCat']) ? $_GET['idCat'] : null;
            $idSubcatAtual = isset($_GET['idSubcat']) ? $_GET['idSubcat'] : null;
            $nomeSubcatAtual = "";

            if ($idSubcatAtual && !empty($subcategorias)) {
                foreach ($subcategorias as $sub) {
                    if ($sub['id_subcategoria'] == $idSubcatAtual) {
                        $nomeSubcatAtual = $sub['nome_subcategoria'];
                        break;
                    }
                }
            }

            // exibe com links
            echo '<a href="index.php?action=home">Início</a>';
            echo " &rsaquo; ";

            if (!empty($nomeCatAtual)) {
                echo '<a href="index.php?action=receitas">Receitas</a>';
            } 
            else {
                echo "Receitas";
            }

            if (!empty($nomeSubcatAtual)) {
                echo " &rsaquo; ";
                echo '<a href="index.php?action=receitas&idCat=' . $idCatAtual . '">' . htmlspecialchars($nomeCatAtual) . '</a>';
                echo " &rsaquo; ";
                echo htmlspecialchars($nomeSubcatAtual);
            } 
            else if (!empty($nomeCatAtual)) {
                echo " &rsaquo; ";
                echo htmlspecialchars($nomeCatAtual);
            } 
            else {
                echo " &rsaquo; ";
                echo "Todas as Receitas";
            }

            ?>
        </div>

        <div class="grid-cards">
            <?php if (!empty($listaReceitas)): ?>
                <?php foreach ($listaReceitas as $r): ?>
                    <div class="card-item">
                        <img src="imagens/<?php echo $r['img_receita']; ?>" alt="">
                        <h3><?php echo $r['titulo_receita']; ?></h3>
                        <p><?php echo $r['subtitulo_receita']; ?></p>
                        <a href="index.php?action=detalhesReceita&id=<?php echo $r['id_receita']; ?>">Ver mais</a>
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