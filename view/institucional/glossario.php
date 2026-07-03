<?php
include 'view/include/cabecalho.php'; 
?>

<div class="titulo-geral">
    <h1 class="titulo-bolinha">Glossário</h1>
</div>

<div class="subtitulo-geral">
    Com o nosso glossário, é possível navegar pelas receitas e artigos so site de maneira rápida. 
    É só selecionar uma das letras abaixo, de acordo com o título procurado. Experimente!
</div>

<div class="wrapper-glossario-pagina">
    <div class="container-glossario">
        <div class="glossario">
            <a href="index.php?action=0-9" class="<?php echo ($letraSelecionada === '0-9') ? 'active' : ''; ?>"><span>0-9</span></a>
    
            <?php
            // array com todas as letras do alfabeto para não ter que digitar um monte
            $letras = range('A', 'Z');
            foreach ($letras as $letra) {
                // se a letra da vez for a que o usuário clicou, ela ganha a classe active e fica destacada
                $classeAtiva = ($letraSelecionada === $letra) ? 'active' : '';
                echo "<a href='index.php?action={$letra}' class='{$classeAtiva}'><span>{$letra}</span></a> ";
            }
            ?>
        </div>
    </div>

    <div class="resultados-glossario">
        <h2>Resultados para: <span><?php echo htmlspecialchars($letraSelecionada); ?></span></h2>

        <?php if (!empty($itensGlossario)): ?>
            <ul class="lista-resultados-glossario">
                <?php foreach ($itensGlossario as $item): ?>
                    <li class="item-glossario tipo-<?php echo $item['tipo']; ?>">
                        <div class="item-info-esquerda">
                            <?php if ($item['tipo'] === 'receita'): ?>
                                <i class="fa-solid fa-utensils icon-receita" title="Receita"></i>
                            <?php else: ?>
                                <i class="fa-solid fa-book-open icon-artigo" title="Artigo do Blog"></i>
                            <?php endif; ?>
                            
                            <span><?php echo htmlspecialchars($item['titulo']); ?></span>
                        </div>

                        <div>
                            <?php if ($item['tipo'] === 'receita'): ?>
                                <a href="index.php?action=detalhesReceita&id=<?php echo $item['id']; ?>" class="link-ver-mais link-receita">
                                    Ver Receita →
                                </a>
                            <?php else: ?>
                                <a href="index.php?action=detalhesArtigo&id=<?php echo $item['id']; ?>" class="link-ver-mais link-artigo">
                                    Ler Artigo →
                                </a>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="glossario-vazio">
                Nenhum conteúdo encontrado começando com "<?php echo htmlspecialchars($letraSelecionada); ?>".
            </p>
        <?php endif; ?>
    </div>
</div>

<?php 
include 'view/include/rodape.php'; 
?>