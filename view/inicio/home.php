<?php
include 'view/include/cabecalho.php'; 
?>

<main>
    <font size="30">PROVISÓRIO</font>
    <section class="hero_banner">
        <div class="hero_conteudo">
            <h2>Suas paixões em um só lugar.</h2>
            <p>
                Neste espaço, nossa missão é reunir toda a criatividade e paixão pela culinária, 
                compartilhando receitas típicas de padarias e cafeterias, além de disseminar o 
                conhecimento acerca do tema. Aqui, cada receita é pensada para transformar 
                momentos comuns em experiências especiais.
            </p>
        </div>
        <div class="hero_img">
            <img src="caminho/para/seu-bolo.png" alt="Fatia de bolo Red Velvet">
        </div>
    </section>

    <section class="destaques_bar">
        <div class="destaque_item">
            <span class="material-symbols-rounded">cooking</span>
            <div class="destaque_text">
                <p>Receitas para<br><strong>todos os gostos</strong></p>
            </div>
        </div>
        <div class="destaque_item">
            <span class="material-symbols-rounded">lightbulb</span>
            <div class="destaque_text">
                <p>Dicas e curiosidades<br><strong>imperdíveis</strong></p>
            </div>
        </div>
        <div class="destaque_item">
            <span class="material-symbols-rounded">menu_book</span>
            <div class="destaque_text">
                <p>Informações que<br><strong>edificam</strong></p>
            </div>
        </div>
    </section>

    <div class="divisor_container">
        <div class="divisor"></div>
        <div class="divisor_ponto"></div>
    </div>

    <section class="recentes_container">
        <h2 class="recentes_titulo">Recentes</h2>
        
        <div class="cards_wrapper">
            <span class="material-symbols-rounded seta">chevron_left</span>

            <article class="card">
                <img src="caminho/foto-red-velvet.jpg" alt="Bolo Red Velvet">
                <div class="card_corpo">
                    <h3>História do Red Velvet</h3>
                    <div class="card_footer">
                        <span class="views"><span class="material-symbols-rounded">visibility</span> 150</span>
                        <div class="card_icons">
                            <span class="material-symbols-rounded">favorite</span>
                            <span class="material-symbols-rounded">bookmark</span>
                        </div>
                    </div>
                </div>
            </article>

            <article class="card">
                <img src="caminho/foto-cafeteria.jpg" alt="Cafeteria em SP">
                <div class="card_corpo">
                    <h3>Cafeterias históricas em São Paulo</h3>
                    <div class="card_footer">
                        <span class="views"><span class="material-symbols-rounded">visibility</span> 320</span>
                        <div class="card_icons">
                            <span class="material-symbols-rounded">favorite</span>
                            <span class="material-symbols-rounded">bookmark</span>
                        </div>
                    </div>
                </div>
            </article>

            <span class="material-symbols-rounded seta">chevron_right</span>
        </div>
    </section>
</main>

<?php 
include 'view/include/rodape.php'; 
?>