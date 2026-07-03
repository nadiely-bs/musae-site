<?php
include __DIR__.'/../include/cabecalho.php';

// captura os dados da sessão para variáveis locais
$mensagemCadastro = $_SESSION['mensagemCadastro'] ?? '';
$tipoMensagemCadastro = $_SESSION['tipoMensagemCadastro'] ?? '';
$erroVazioCadastro = $_SESSION['erroVazioCadastro'] ?? '';
$errosCadastro = $_SESSION['errosCadastro'] ?? [];
$dadosCadastro = $_SESSION['dadosCadastro'] ?? [];

// limpa a sessão imediatamente
unset(
    $_SESSION['erroVazioCadastro'], 
    $_SESSION['errosCadastro'], 
    $_SESSION['dadosCadastro'], 
    $_SESSION['mensagemCadastro'], 
    $_SESSION['tipoMensagemCadastro']
);
?>

<div class="titulo-geral">
    <h1 class="titulo-bolinha">Criar conta</h1>
</div>

<div class="subtitulo-geral">
    Ao criar sua conta, você pode aprender receitas e ler artigos sobre o 
    mundo das cafeterias de maneira ilimitada. É de graça!
</div>

<div class="container-form">
    <!-- identifica a mensagem trazida para que ela seja exibida -->
    <?php if (!empty($mensagemCadastro)): ?>
        <div class="container-msg">
            <p class="msg-resultado <?= $tipoMensagemCadastro ?? '' ?>">
                <?= $mensagemCadastro ?>
            </p>
        </div>
    <?php endif; ?>
    <?php
        if (!empty($erroVazioCadastro)) {
            echo "<p class='erro-campo'><span class='material-symbols-rounded icon-erro'>error</span>" . $erroVazioCadastro . "</p>";
        }
    ?>
    
    <form action="index.php?action=cadastrarUsuario" method="post">
        <label class="label-input">Nome</label>
        <input  
            type="text" 
            value="<?= htmlspecialchars($dadosCadastro['nome'] ?? '') ?>" 
            name="txtNomeUsuario"
            class="campo-input" 
            placeholder="ex: Maria"  
            minlength="2" 
            maxlength="70" 
            required
        >
        <?php
            if (!empty($errosCadastro['nome'])) {
                echo "<p class='erro-campo'><span class='material-symbols-rounded icon-erro'>error</span>" .$errosCadastro['nome'] . "</p>";
            }
        ?>

        <label class="label-input">Sobrenome</label>
        <input  
            type="text" 
            value="<?= htmlspecialchars($dadosCadastro['sobrenome'] ?? '') ?>" 
            name="txtSobrenomeUsuario" 
            class="campo-input" 
            placeholder="ex: Silva" 
            minlength="2" 
            maxlength="70" 
            required
        >
        <?php
            if (!empty($errosCadastro['sobrenome'])) {
                echo "<p class='erro-campo'><span class='material-symbols-rounded icon-erro'>error</span>" . $errosCadastro['sobrenome'] . "</p>";
            }
        ?>

        <label class="label-input">E-mail</label>
        <input 
            type="email" 
            name="txtEmailUsuario" 
            value="<?= htmlspecialchars($dadosCadastro['email'] ?? '') ?>" 
            class="campo-input" 
            placeholder="ex: seunome@email.com" 
            minlength="3" 
            maxlength="150" 
            required
        >
        <?php
            if (!empty($errosCadastro['email'])) {
                echo "<p class='erro-campo'><span class='material-symbols-rounded icon-erro'>error</span>" . $errosCadastro['email'] . "</p>";
            }
        ?>

        <label class="label-input">Senha</label>
        <div class="container-senha">
            <input 
                type="password" 
                name="txtSenhaUsuario" 
                id="senha" 
                class="campo-input" 
                placeholder="Crie uma senha" 
                minlength="8" 
                maxlength="255" 
                required
            >
            <span onclick="toggleSenha('senha', this)" class="material-symbols-rounded" id="iconSenha">visibility_off</span>
        </div>
        <?php
            if (!empty($errosCadastro['senha'])) {
                echo "<p class='erro-campo'><span class='material-symbols-rounded icon-erro'>error</span>" . $errosCadastro['senha'] . "</p>";
            }
        ?>

        <label class="label-input">Confirmar senha</label>
        <div class="container-senha">
            <input 
                type="password" 
                name="txtConfSenhaUsuario" 
                id="confSenha" 
                class="campo-input" 
                placeholder="Confirme sua senha" 
                minlength="8" 
                maxlength="255"  
                required
            >
            <span onclick="toggleSenha('confSenha', this)" class="material-symbols-rounded" id="iconConf">visibility_off</span>
        </div>
        <?php
            if (!empty($errosCadastro['confSenha'])) {
                echo "<p class='erro-campo'><span class='material-symbols-rounded icon-erro'>error</span>" . $errosCadastro['confSenha'] . "</p>";
            }
        ?>

        <button type="submit" name="txtEnviarUsuario" class="btn-confirmar">
            <span class="btn-top">Criar minha conta</span>
        </button>
        
    </form>
</div>

<div class="link-alternativa">
    Já possui uma conta? <a href="#" class="abrirModalLogin">Inicie sua sessão!</a>
</div>

<?php
include __DIR__.'/../include/rodape.php';
?>