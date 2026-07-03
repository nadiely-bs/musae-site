<?php
include 'view/include/cabecalho.php'; 
?>

<!-- BARRA DE SUBCATEGORIAS -->
<?php if (!empty($subcategorias)): ?>
    <nav class="barra-subcategorias">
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

<div class="container-titulo-btn">
    <!-- <div class="btn-filtros">
        <a href="javascript:void(0)" onclick="toggleSidebar()">
            <span class="material-symbols-rounded icon-filtro">filter_alt</span>Filtros
        </a>
    </div> -->

    <div class="titulo-geral">
        <h1 class="titulo-bolinha">Blog</h1>
    </div>
</div>

<div class="subtitulo-geral">
    <p>Artigos incríveis para você ler!</p>
</div>

<div class="listagem-container">
    <section class="conteudo-listagem">
        <div class="topo-listagem-blog">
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
                echo " &rsaquo; "; // faz uma setinha

                if (!empty($nomeCatAtual)) {
                    echo '<a href="index.php?action=blog">Blog</a>';
                } 
                else {
                    echo "Blog";
                }

                if (!empty($nomeSubcatAtual)) {
                    echo " &rsaquo; ";
                    echo '<a href="index.php?action=blog&idCat=' . $idCatAtual . '">' . htmlspecialchars($nomeCatAtual) . '</a>';
                    echo " &rsaquo; ";
                    echo htmlspecialchars($nomeSubcatAtual);
                } 
                else if (!empty($nomeCatAtual)) {
                    echo " &rsaquo; ";
                    echo htmlspecialchars($nomeCatAtual);
                } 
                else {
                    echo " &rsaquo; ";
                    echo "todos os artigos";
                }

                ?>
            </div>

            <form action="index.php" method="GET" class="form-ordenacao-horizontal">
                <input type="hidden" name="action" value="artigos">
                
                <div class="grupo-ordenacao-horizontal">
                    <label for="ordem_blog">Ordenar por:</label>
                    <select name="ordem" id="ordem_blog" onchange="this.form.submit()">
                        <option value="data_publicacao_artigo DESC" <?php echo (isset($_GET['ordem']) && $_GET['ordem'] == 'data_publicacao_artigo DESC') ? 'selected' : ''; ?>>Mais recentes (↑)</option>
                        <option value="data_publicacao_artigo ASC" <?php echo (isset($_GET['ordem']) && $_GET['ordem'] == 'data_publicacao_artigo ASC') ? 'selected' : ''; ?>>Mais antigos (↓)</option>
                        <option value="visualizacoes_artigo DESC" <?php echo (isset($_GET['ordem']) && $_GET['ordem'] == 'visualizacoes_artigo DESC') ? 'selected' : ''; ?>>Mais vistos (↑)</option>
                        <option value="visualizacoes_artigo ASC" <?php echo (isset($_GET['ordem']) && $_GET['ordem'] == 'visualizacoes_artigo ASC') ? 'selected' : ''; ?>>Menos vistos (↓)</option>
                    </select>
                </div>
            </form>
        </div>

        <div class="grid-cards">
            <?php if (!empty($listaArtigos)): ?>
                <?php foreach ($listaArtigos as $rec): ?>
                    <div class="card-item">
                        <img src="imagens/<?php echo $rec['img_artigo']; ?>" alt="">
                        <h3><?php echo $rec['titulo_artigo']; ?></h3>
                        <p><?php echo $rec['subtitulo_artigo']; ?></p>
                        <a href="index.php?action=detalhesArtigo&id=<?php echo $rec['id_artigo']; ?>">Ver mais</a>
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