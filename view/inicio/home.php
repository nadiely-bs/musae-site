<?php
include 'view/include/cabecalho.php'; 
?>

<!-- EM ESTADO DE PRODUÇÃO. ATUALMENTE, SEU CONTEÚDO É MERAMENTE EXEMPLIFICATÓRIO -->

<main>
    <section class="hero-banner">
        <div class="hero-conteudo">
            <h1>Suas paixões em um só lugar.</h1>
            <p>
                Neste espaço, nossa missão é reunir toda a criatividade e paixão pela culinária, 
                compartilhando receitas típicas de padarias e cafeterias, além de disseminar o 
                conhecimento acerca do tema. Aqui, cada receita é pensada para transformar 
                momentos comuns em experiências especiais.
            </p>
        </div>
        <div class="hero-img">
            <img src="imagens/bolo_provisorio.png" alt="Fatia de bolo">
        </div>
    </section>

    <section class="destaques-bar">
        <div class="destaque-item">
            <span class="material-symbols-rounded">cooking</span>
            <div class="destaque-texto">
                <p>Receitas para<br><strong>todos os gostos</strong></p>
            </div>
        </div>

        <div class="destaque-item">
            <span class="material-symbols-rounded">lightbulb</span>
            <div class="destaque-texto">
                <p>Dicas e curiosidades<br><strong>imperdíveis</strong></p>
            </div>
        </div>

        <div class="destaque-item">
            <span class="material-symbols-rounded">menu_book</span>
            <div class="destaque-texto">
                <p>Informações que<br><strong>edificam</strong></p>
            </div>
        </div>
    </section>

    <div class="divisor-container">
        <div class="divisor-linha"></div>
        <div class="divisor-ponto"></div>
        <div class="divisor-linha"></div>
    </div>

    <section class="recentes-container">
        <h2 class="recentes-titulo">Recentes</h2>
        
        <div class="cards-wrapper">
            <span class="material-symbols-rounded seta">chevron_left</span>

            <article class="card">
                <img src="imagens/bolo.png" alt="Bolo Red Velvet">
                <div class="card-corpo">
                    <h3>História do Red Velvet</h3>
                    <div class="card-footer">
                        <span class="views"><span class="material-symbols-rounded">visibility</span> 150</span>
                        <div class="card-icons">
                            <span class="material-symbols-rounded">favorite</span>
                            <span class="material-symbols-rounded">bookmark</span>
                        </div>
                    </div>
                </div>
            </article>

            <article class="card">
                <img src="imagens/cafeteria.png" alt="Cafeteria em SP">
                <div class="card-corpo">
                    <h3>Cafeterias históricas em São Paulo</h3>
                    <div class="card-footer">
                        <span class="views"><span class="material-symbols-rounded">visibility</span> 320</span>
                        <div class="card-icons">
                            <span class="material-symbols-rounded">favorite</span>
                            <span class="material-symbols-rounded">bookmark</span>
                        </div>
                    </div>
                </div>
            </article>

            <span class="material-symbols-rounded seta">chevron_right</span>
        </div>
    </section>

    <div class="divisor-container">
        <div class="divisor-linha"></div>
        <div class="divisor-ponto"></div>
        <div class="divisor-linha"></div>
    </div>

    <section class="categorias-container">
        <h2 class="secao-titulo">O que você deseja hoje?</h2>
        <div class="categorias-wrapper">
            <a href="index.php?action=receitas&idCat=3&idSubcat=7" class="categoria-item">
                <div class="categoria-circulo">
                    <span class="material-symbols-rounded">coffee</span>
                </div>
                <p>Hora do Café</p>
            </a>

            <a href="index.php?action=receitas&idCat=1" class="categoria-item">
                <div class="categoria-circulo">
                    <span class="material-symbols-rounded">cake</span>
                </div>
                <p>Doces & Bolos</p>
            </a>

            <a href="index.php?action=receitas&idCat=2&idSubcat=4" class="categoria-item">
                <div class="categoria-circulo">
                    <span class="material-symbols-rounded">bakery_dining</span>
                </div>
                <p>Pães Frescos</p>
            </a>
            
            <a href="index.php?action=blog&idCat=5" class="categoria-item">
                <div class="categoria-circulo">
                    <span class="material-symbols-rounded">auto_stories</span>
                </div>
                <p>Histórias</p>
            </a>
        </div>
    </section>

    <section class="dica-container">
        <div class="dica-box">
            <div class="dica-icone">
                <span class="material-symbols-rounded">restaurant_menu</span>
            </div>
            <div class="dica-texto">
                <span>Curiosidade do dia</span>
                <h3>Por que o pão de fermentação natural dura mais?</h3>
                <p>Os ácidos produzidos durante a fermentação prolongada agem como conservantes naturais, retardando o mofo e mantendo o miolo macio por dias sem nenhuma química!</p>
            </div>
        </div>
    </section>

    <section class="newsletter-banner">
        <div class="newsletter-conteudo">
            <h2>Não perca nenhuma fornada!</h2>
            <p>Cadastre-se para acessar os conteúdos na íntegra e salvar suas publicações favoritas! É de graça!</p>
            
            <form class="newsletter-form" action="#" method="POST">
                <input type="email" placeholder="Seu melhor e-mail..." required class="campo-input">
                <button type="submit" class="btn-confirmar">
                    <span class="btn-top">Fazer Parte</span>
                </button>
            </form>
        </div>
    </section>
</main>

<?php 
include 'view/include/rodape.php'; 
?>