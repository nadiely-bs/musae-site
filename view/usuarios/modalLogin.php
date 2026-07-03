<?php 
// captura os dados da sessão referentes ao login
$mensagemLogin = $_SESSION['mensagemLogin'] ?? '';
$tipoMensagemLogin = $_SESSION['tipoMensagemLogin'] ?? '';
$erroVazioLogin = $_SESSION['erroVazioLogin'] ?? '';
$dadosLogin = $_SESSION['dadosLogin'] ?? [];

// gatilho para o javascript saber se deve abrir a modal (por exemplo, se errar o login)
$abrirModal = isset($_SESSION['abrirModalLogin']) ? 'true' : 'false';

// limpa a sessão de login imediatamente
unset(
    $_SESSION['mensagemLogin'], 
    $_SESSION['tipoMensagemLogin'], 
    $_SESSION['erroVazioLogin'], 
    $_SESSION['dadosLogin'], 
    $_SESSION['abrirModalLogin']
);
?>

<div class="modal-login" id="modalLogin" data-abrir="<?= $abrirModal ?>" data-tipo="<?= $tipoMensagemLogin ?>">
    <div class="modal-conteudo-login">
        <span class="fechar-modal" id="fecharModalLogin">&times;</span>

        <div class="titulo-modal-login">
            <!-- identifica a mensagem trazida para que ela seja exibida -->
            <?php if (!empty($mensagemLogin)): ?>
                <div class="container-msg">
                    <p class="msg-resultado <?= htmlspecialchars($tipoMensagemLogin) ?>">
                        <?= htmlspecialchars($mensagemLogin) ?>
                    </p>
                </div>
            <?php endif; ?>
            <?php
                if (!empty($erroVazioLogin)) {
                    echo "<p class='erro'><span class='material-symbols-rounded icon-erro'>error</span>" . $erroVazioLogin . "</p>";
                }
            ?>

            <h1>Login</h1>
            <p>Faça seu login para acessar o conteúdo do site na íntegra.</p>
        </div>

        <form action="index.php?action=autenticarUsuario" method="POST">
            <label class="label-input">E-mail</label>
            <input 
                type="email" 
                name="txtEmailUsuarioLogin" 
                value="<?= htmlspecialchars($dadosLogin['email'] ?? '') ?>" 
                class="campo-input" 
                placeholder="ex: seunome@email.com" 
                minlength="3" 
                maxlength="150" 
                required
            >

            <label class="label-input">Senha</label>
            <div class="container-senha">
                <input 
                    type="password" 
                    name="txtSenhaUsuarioLogin" 
                    id="senhaLogin" 
                    class="campo-input" 
                    placeholder="Insira sua senha" 
                    minlength="8" 
                    maxlength="255" 
                    required
                >
                <span onclick="toggleSenha('senhaLogin', this)" class="material-symbols-rounded" id="icon-senha">visibility_off</span>
            </div>

            <button type="submit" name="txtEnviarLogin" class="btn-confirmar">
                <span class="btn-top">Entrar</span>
            </button>

            <div class="link-alternativa">
                Não possui uma conta? <a href="index.php?action=cadastroUsuario">Crie a sua!</a>
            </div>  
        </form>
    </div>
</div>