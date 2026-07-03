<?php
include 'view/include/cabecalho.php'; 

// carrega os dados
$artigo = $dados['artigo'];
$subtitulos = $dados['subtitulos'];

// formatação da data por extenso
$dataBanco = $artigo['data_publicacao_artigo'];
$dateTime = new DateTime($dataBanco);

$dia = $dateTime->format('d');
$ano = $dateTime->format('Y');

// array para traduzir os meses
$meses = [
    '01' => 'janeiro', '02' => 'fevereiro', '03' => 'março', '04' => 'abril',
    '05' => 'maio', '06' => 'junho', '07' => 'julho', '08' => 'agosto',
    '09' => 'setembro', '10' => 'outubro', '11' => 'novembro', '12' => 'dezembro'
];

$mesNum = $dateTime->format('m');
$mesExtenso = $meses[$mesNum];

$dataExtenso = "{$dia} de {$mesExtenso} de {$ano}";

$subtituloAtual = null;
?>

<!-- barrinha de progresso da leitura -->
<div class="progresso-container">
    <div class="barra-progresso" id="barraLeitura"></div>
</div>

<main class="artigo-detalhe-container">
    <div class="receita-header-acoes">
        <div class="data-publicacao">
            Publicado em <?php echo $dataExtenso; ?>
        </div>

        <button class="btn-acao-interacao" title="Favoritar">
            <span class="material-symbols-rounded">favorite</span>
        </button>

        <button class="btn-acao-interacao" title="Salvar">
            <span class="material-symbols-rounded">bookmark</span>
        </button>
    </div>

    <section class="artigo-apresentacao">
        <div class="artigo-imagem-fundo">
            <img src="imagens/<?php echo htmlspecialchars($artigo['img_artigo']); ?>" alt="<?php echo htmlspecialchars($artigo['titulo_artigo']); ?>">
        </div>
        
        <div class="artigo-intro-conteudo">
            <h1 class="artigo-titulo-principal"><?php echo htmlspecialchars($artigo['titulo_artigo']); ?></h1>
        </div>
    </section>

    <div class="artigo-metricas-barra">
        <span class="artigo-views-count">
            <span class="material-symbols-rounded">visibility</span> 
            <?php echo $artigo['visualizacoes_artigo']; ?>
        </span>
    </div>

    <section class="artigo-descricao-apoio">
        <p class="subtitulo-artigo-texto"><?php echo htmlspecialchars($artigo['subtitulo_artigo']); ?></p>
    </section>

    <section class="artigo-texto-introducao">
        <p><?php echo nl2br(htmlspecialchars($artigo['texto_introducao_artigo'])); ?></p>
        <!-- nl2br converte as quebras de linha de texto em quebras visíveis -->
    </section>

    <section class="artigo-conteudo-dinamico">
        <?php if (!empty($subtitulos)): ?>
            <?php foreach($subtitulos as $bloco): ?>
                <?php 
                // se mudou o nome do subtítulo, fecha o bloco anterior (se houver) e abre um novo h2
                if ($subtituloAtual !== $bloco['nome_subtitulo']): 
                    if ($subtituloAtual !== null): echo '</div>'; endif; // fecha a div anterior
                    $subtituloAtual = $bloco['nome_subtitulo'];
                ?>
                    <div class="artigo-bloco-secao">
                        <h2 class="artigo-subtitulo-bloco"><?php echo htmlspecialchars($bloco['nome_subtitulo']); ?></h2>
                <?php endif; ?>

                <?php if ($bloco['tipo_bloco'] === 'texto'): ?>
                    <p class="artigo-texto-bloco"><?php echo nl2br(htmlspecialchars($bloco['conteudo_texto'])); ?></p>
                <?php elseif ($bloco['tipo_bloco'] === 'imagem'): ?>
                    <figure class="artigo-bloco-imagem-container">
                        <img src="imagens/<?php echo htmlspecialchars($bloco['img_bloco']); ?>" alt="Imagem explicativa">

                        <?php if (!empty($bloco['legenda_img_bloco'])): ?>
                            <figcaption><?php echo htmlspecialchars($bloco['legenda_img_bloco']); ?></figcaption>
                        <?php endif; ?>
                    </figure>
                <?php endif; ?>
            <?php endforeach; ?>
                    </div> 
        <?php endif; ?>
    </section>

    <footer class="artigo-footer-feedback">
        <div class="caixa-agradecimento-artigo">
            <p>Esperamos que tenha gostado!</p>
        </div>
        
        <div class="autor-creditos-box">
            <span>Artigo escrito por: </span>
            <div class="autor-perfil-min">
                <?php if (!empty($artigo['img_usuario'])): ?>
                    <img src="uploads/usuarios/<?php echo htmlspecialchars($artigo['img_usuario']); ?>" alt="Foto do Autor">
                <?php else: ?>
                    <span class="material-symbols-rounded icon-autor-padrao">account_circle</span>
                <?php endif; ?>
                <strong><?php echo htmlspecialchars($artigo['nome_usuario'] . " " . $artigo['sobrenome_usuario']); ?></strong>
            </div>
        </div>
    </footer>
</main>

<?php 
include 'view/include/rodape.php'; 
?>