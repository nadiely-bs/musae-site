<?php
include 'view/include/cabecalho.php'; 

// carrega os dados
$receita = $dados['receita'];
$ingredientes = $dados['ingredientes'];
$utensilios = $dados['utensilios'];
$etiquetas = $dados['etiquetas'];
$passos = $dados['passos'];

// formatação (01:30:00 vira 1h 30min, por exemplo)
$tempoOriginal = $receita['tempo_preparo_receita'];
$partesTempo = explode(':', $tempoOriginal);
$horas = (int)$partesTempo[0];
$minutos = (int)$partesTempo[1];
$tempoFormatado = ($horas > 0 ? "{$horas}h " : "") . ($minutos > 0 ? "{$minutos}min" : "");

// formatação da data por extenso
$dataBanco = $receita['data_publicacao_receita'];
$dateTime = new DateTime($dataBanco);

$dia = $dateTime->format('d');
$ano = $dateTime->format('Y');

// array traduz os meses
$meses = [
    '01' => 'janeiro', '02' => 'fevereiro', '03' => 'março', '04' => 'abril',
    '05' => 'maio', '06' => 'junho', '07' => 'julho', '08' => 'agosto',
    '09' => 'setembro', '10' => 'outubro', '11' => 'novembro', '12' => 'dezembro'
];

$mesNum = $dateTime->format('m');
$mesExtenso = $meses[$mesNum];

$dataExtenso = "{$dia} de {$mesExtenso} de {$ano}";
?>

<!-- barrinha de progresso -->
<div class="progresso-container">
    <div class="barra-progresso" id="barraLeitura"></div>
</div>

<main class="receita-detalhe-container">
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

    <section class="receita-apresentacao">
        <div class="receita-imagem-fundo">
            <img src="imagens/<?php echo htmlspecialchars($receita['img_receita']); ?>" alt="<?php echo htmlspecialchars($receita['titulo_receita']); ?>">
        </div>
        
        <div class="receita-intro-conteudo">
            <h1 class="receita-titulo-principal"><?php echo htmlspecialchars($receita['titulo_receita']); ?></h1>
            <p class="receita-subtitulo-texto"><?php echo htmlspecialchars($receita['subtitulo_receita']); ?></p>
            
            <div class="receita-tags-info">
                <span class="tag-info-item dificuldade-<?php echo $receita['dificuldade_receita']; ?>">
                    <?php echo ucfirst($receita['dificuldade_receita']); ?>
                </span>
                
                <span class="tag-info-item">
                    <span class="material-symbols-rounded">schedule</span> <?php echo $tempoFormatado; ?>
                </span>

                <span class="tag-info-item">
                    <span class="material-symbols-rounded">visibility</span> <?php echo $receita['visualizacoes_receita']; ?>
                </span>
            </div>

            <?php if (!empty($etiquetas)): ?>
                <div class="receita-etiquetas-lista">
                    <?php foreach($etiquetas as $etq): ?>
                        <span class="etiqueta-badge tipo-<?php echo $etq['tipo_etiqueta']; ?>">
                            #<?php echo htmlspecialchars($etq['nome_etiqueta']); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="receita-texto-introducao">
        <p><?php echo nl2br(htmlspecialchars($receita['texto_introducao_receita'])); ?></p>
    </section>

    <div class="divisor-container">
        <div class="divisor-linha"></div>
        <div class="divisor-ponto"></div>
        <div class="divisor-linha"></div>
    </div>

    <section class="receita-recursos-grid">
        <div class="card-recurso-bloco">
            <h2>Ingredientes (<?php echo $receita['porcoes_receita'] . " " . htmlspecialchars($receita['tipo_porcao_receita']); ?>)</h2>

            <div class="recursos-lista-check">
                <?php if (!empty($ingredientes)): ?>
                    <?php foreach($ingredientes as $i): ?>
                        <label class="item-check-label">
                            <input type="checkbox" class="checkbox-customizado">
                            <span class="checkbox-falso"></span>
                            <span class="texto-recurso">
                                <strong>
                                    <?php 
                                        // remove zeros desnecessários
                                        echo (float)$i['quantidade_ingrediente']; 
                                        echo " " . htmlspecialchars($i['medida_ingrediente']); 
                                    ?>
                                </strong>
                                <?php echo "de " . htmlspecialchars($i['nome_ingrediente']); ?>
                            </span>
                        </label>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Nenhum ingrediente listado.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-recurso-bloco">
            <h2>Utensílios Necessários</h2>
            
            <div class="recursos-lista-check">
                <?php if (!empty($utensilios)): ?>
                    <?php foreach($utensilios as $u): ?>
                        <label class="item-check-label">
                            <input type="checkbox" class="checkbox-customizado">
                            <span class="checkbox-falso"></span>
                            <span class="texto-recurso"><?php echo htmlspecialchars($u['nome_utensilio']); ?></span>
                        </label>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Nenhum utensílio específico necessário.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="receita-modo-preparo">
        <h2 class="titulo-secao-preparo">Modo de Preparo</h2>
        
        <div class="cronologia-passos">
            <?php if (!empty($passos)): ?>
                <?php foreach($passos as $index => $passo): ?>
                    <div class="passo-preparo-item">
                        <div class="passo-numero-esfera">
                            <?php echo $passo['ordem_passo']; ?>
                        </div>
                        
                        <div class="passo-conteudo-detalhe">
                            <p class="passo-descricao"><?php echo nl2br(htmlspecialchars($passo['descricao_passo'])); ?></p>
                            
                            <?php if (!empty($passo['img_passo'])): ?>
                                <figure class="passo-imagem-container">
                                    <img src="imagens/passos/<?php echo htmlspecialchars($passo['img_passo']); ?>" alt="Passo <?php echo $passo['ordem_passo']; ?>">
                                    <?php if (!empty($passo['legenda_img_passo'])): ?>
                                        <figcaption><?php echo htmlspecialchars($passo['legenda_img_passo']); ?></figcaption>
                                    <?php endif; ?>
                                </figure>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum passo a passo cadastrado para essa receita.</p>
            <?php endif; ?>
        </div>
    </section>

    <footer class="receita-footer-feedback">
        <div class="caixa-agradecimento">
            <p>Esperamos que tenha gostado!</p>
        </div>
        
        <div class="autor-creditos-box">
            <span>Receita publicada por: </span>
            <div class="autor-perfil-min">
                <?php if (!empty($receita['img_usuario'])): ?>
                    <img src="uploads/usuarios/<?php echo htmlspecialchars($receita['img_usuario']); ?>" alt="Foto do Autor">
                <?php else: ?>
                    <span class="material-symbols-rounded icon-autor-padrao">account_circle</span>
                <?php endif; ?>
                <strong><?php echo htmlspecialchars($receita['nome_usuario'] . " " . $receita['sobrenome_usuario']); ?></strong>
            </div>
        </div>
    </footer>
</main>

<?php 
include 'view/include/rodape.php'; 
?>