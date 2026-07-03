<footer>
    <!-- ondinha -->
    <div class="onda-svg">
        <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
            <path 
                d="M0,40 C120,10 120,100 240,60 C360,10 360,100 480,60 C600,10 600,100 720,60 C840,10 840,100 960,60 C1080,10 1080,100 1200,60 C1320,10 1320,100 1440,40 L1440,120 L0,120 Z" 
                fill="#4d271a">
            </path>
        </svg>
    </div>

    <div class="footer-conteudo">
        <div class="footer-superior">
            <div class="logo-musae-sec">
                <a href="index.php?action=home">
                    <img src="imagens/musae_logoSec.png" alt="Musae">
                </a>
            </div>

            <div class="alfabeto-glossario">
                <a href="index.php?action=0-9" class="<?php echo ($letraSelecionada === '0-9') ? 'active' : ''; ?>"><span>0-9</span></a>
        
                <?php
                // array com todas as letras do alfabeto
                $letras = range('A', 'Z');
                foreach ($letras as $letra) {
                    echo "<a href='index.php?action={$letra}'><span>{$letra}</span></a> ";
                }
                ?>
            </div>

            <div class="social">
                <span>Siga-nos</span>
                <a href="#">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="#">
                    <i class="fa-brands fa-x-twitter"></i>
                </a>
            </div>
        </div>

        <p class="copyright">
            © 2026 | Todos os direitos reservados.
        </p>
    </div>
</footer>

<!-- mudar para apenas um main depois -->
<script src="assets/js/mostrarSenha.js"></script>
<script src="assets/js/buscaDinamica.js"></script>
<script src="assets/js/mostrarFiltros.js"></script>
<script src="assets/js/abrirModalLogin.js"></script>
<script src="assets/js/barraLeitura.js"></script>

</body>
</html>