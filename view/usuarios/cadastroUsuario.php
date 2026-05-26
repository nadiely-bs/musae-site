<?php
include 'view/include/cabecalho.php'; 
?>

<div class="titulo">
    <h1 class="titulo_bolinha">Criar conta</h1>
</div>

<div class="subtitulo">
    <p>Aprenda receitas e leia artigos sobre o mundo das cafeterias. É de graça!</p>
</div>

<div class="container">
    <!-- identifica a mensagem trazida para que a mensagem seja exibida -->
    <?php if (!empty($_SESSION['mensagem'])): ?>
        <div class="container_msg">
            <p class="mensagem_cadastro <?= $_SESSION['tipoMensagem'] ?>">
                <?= $_SESSION['mensagem'] ?>
            </p>
        </div>
    <?php endif; ?>
    <?php
        if (!empty($_SESSION['erroVazio'])) {
            echo "<p class='erro'><span class='material-symbols-rounded icon_erro'>error</span>" . $_SESSION['erroVazio'] . "</p>";
        }
    ?>
    
    <form action="index.php?action=cadUsuario" method="post">
        
        <label>Nome completo </label>
        <input class="campo_input" type="text" value="<?= htmlspecialchars($_SESSION['dados']['nome'] ?? '') ?>" name="txtNomeUsuario" minlength="5" maxlength="100" placeholder="ex: Maria Silva" required>
        <?php
            if (!empty($_SESSION['erros']['nome'])) {
                echo "<p class='erro'><span class='material-symbols-rounded icon_erro'>error</span>" . $_SESSION['erros']['nome'] . "</p>";
            }
        ?>

        <label>E-mail</label>
        <input class="campo_input" type="email" name="txtEmailUsuario" value="<?= htmlspecialchars($_SESSION['dados']['email'] ?? '') ?>" minlength="3" maxlength="150" placeholder="ex: seunome@email.com" required>
        <?php
            if (!empty($_SESSION['erros']['email'])) {
                echo "<p class='erro'><span class='material-symbols-rounded icon_erro'>error</span>" . $_SESSION['erros']['email'] . "</p>";
            }
        ?>

        <label>Senha</label>
        <div class="container_senha">
            <input class="campo_input" type="password" name="txtSenhaUsuario" id="senha" minlength="8" maxlength="255" placeholder="Crie uma senha" required>
            <span onclick="toggleSenha('senha', this)" class="material-symbols-rounded" id="icon_senha">visibility_off</span>
        </div>
        <?php
            if (!empty($_SESSION['erros']['senha'])) {
                echo "<p class='erro'><span class='material-symbols-rounded icon_erro'>error</span>" . $_SESSION['erros']['senha'] . "</p>";
            }
        ?>

        <label>Confirmar senha</label>
        <div class="container_senha">
            <input class="campo_input" type="password" name="txtConfSenhaUsuario" id="confSenha" minlength="8" maxlength="255"  placeholder="Confirme sua senha" required>
            <span onclick="toggleSenha('confSenha', this)" class="material-symbols-rounded" id="icon_conf">visibility_off</span>
        </div>
        <?php
            if (!empty($_SESSION['erros']['confSenha'])) {
                echo "<p class='erro'><span class='material-symbols-rounded icon_erro'>error</span>" . $_SESSION['erros']['confSenha'] . "</p>";
            }
        ?>

        <button type="submit" name="txtEnviar" class="botao_confirmar">
            <span class="button_top">Criar minha conta</span>
        </button>
    </form>
</div>

<div class="login">
    Já possui uma conta? <a href="index.php?action=loginUsuario">Inicie sua sessão!</a>
</div>  

<?php 
// limpa os erros e dados da sessão
    unset($_SESSION['erroVazio']);
    unset($_SESSION['erros']);
    unset($_SESSION['dados']);
    unset($_SESSION['mensagem']);
    unset($_SESSION['tipoMensagem']);

    include 'view/include/rodape.php'; 
?>