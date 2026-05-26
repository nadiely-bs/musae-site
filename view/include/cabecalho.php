<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Musae</title>
</head>
<body>

<header>
    <div class="navbar">
        <div class="logo_musae">
            <a href="index.php?action=home">
                <img src="imagens/musae_logo.png" alt="Musae">
            </a>
        </div>

        <ul class="nav_links">
            <li><a href="index.php?action=home">home</a></li>
            
            <li class="dropdown">
                <a href="index.php?action=receitas">receitas</a>
                <ul class="dropdown_conteudo">
                    <li><a href="index.php?action=receitas&idCat=1">Doces</a></li>
                    <li><a href="index.php?action=receitas&idCat=2">Salgados</a></li>
                    <li><a href="index.php?action=receitas&idCat=3">Bebidas</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="index.php?action=blog">blog</a>
                <ul class="dropdown_conteudo">
                    <li><a href="index.php?action=blog&idCat=4">Dicas</a></li>
                    <li><a href="index.php?action=blog&idCat=5">Explorações</a></li>
                </ul>
            </li>    
        
            <li><a href="index.php?action=quemSomos">quem somos</a></li>
        </ul>

        <div class="direita">
            <div class="busca">
                <input type="text" id="campoBusca" onkeyup="buscar()" placeholder="Procura algo?">
                <span class="material-symbols-rounded icon_busca">search</span>
            </div>

            <li class="dropdown conta_dropdown">

                <?php if (!empty($_SESSION['usuario']['img_usuario'])): ?>
                    <img src="uploads/usuarios/<?= $_SESSION['usuario']['img_usuario'] ?>" class="foto_usuario" alt="Foto do usuário">
                <?php else: ?>
                    <span class="material-symbols-rounded icon_conta">
                        account_circle
                    </span>
                <?php endif; ?>

                <ul class="dropdown_conteudo">

                    <?php if(isset($_SESSION['usuario'])) { ?>

                        <li>
                            <a href="index.php?action=minhaConta">
                                Minha Conta
                            </a>
                        </li>

                    <?php } 
                    else { ?>

                        <li>
                            <a href="index.php?action=formCadUsuario">
                                Criar Conta
                            </a>
                        </li>

                        <li>
                            <a href="#" id="abrirModalLogin">
                                Fazer login
                            </a>
                        </li>

                    <?php } ?>

                </ul>
            </li>

          <!-- MODAL LOGIN -->
        <div class="modal_login" id="modalLogin">

            <div class="modal_conteudo_login">

                <span class="fechar_modal" id="fecharModalLogin">
                    &times;
                </span>

                <div class="titulo_modal_login">

                    <?php if(isset($_SESSION['mensagemLogin'])) { ?>

                        <?php $tipoMensagemLogin = $_SESSION['tipoLogin']; ?>

                        <div class="mensagem_modal_login <?= $tipoMensagemLogin ?>">

                            <?= $_SESSION['mensagemLogin'] ?>

                        </div>

                    <?php } ?>

                    <h1>Login</h1>

                    <p>
                        Para conseguir acessar o conteúdo do site na íntegra,
                        você precisa fazer seu login. Mas não se preocupe,
                        é de graça!
                    </p>

                </div>

                <form action="index.php?action=autenticarUsuario" method="POST">

                    <label>E-mail</label>

                    <input
                        type="email"
                        name="txtEmailUsuario"
                        class="campo_modal"
                        placeholder="ex: seuemail@email.com"
                        required
                    >

                    <label>Senha</label>

                    <div class="container_senha_modal">

                        <input
                            type="password"
                            name="txtSenhaUsuario"
                            id="senhaModal"
                            class="campo_modal"
                            required
                        >

                        <span
                            onclick="toggleSenha('senhaModal', this)"
                            class="material-symbols-rounded olho_modal"
                        >
                            visibility_off
                        </span>

                    </div>

                    <button type="submit" class="botao_modal_login">
                        Entrar
                    </button>

                    <a href="index.php?action=formCadUsuario" class="criar_conta_modal">
                        Não possui conta? Crie a sua!
                    </a>

                </form>

            </div>

        </div>

</div>
</div>
</header>

<script>

    const abrirModal = document.getElementById('abrirModalLogin');
    const modal = document.getElementById('modalLogin');
    const fecharModal = document.getElementById('fecharModalLogin');

    if(abrirModal){

        abrirModal.addEventListener('click', function(event) {

            event.preventDefault();

            modal.style.display = 'flex';
        });
    }

    fecharModal.addEventListener('click', function() {

        modal.style.display = 'none';
    });

    window.addEventListener('click', function(event) {

        if(event.target === modal) {

            modal.style.display = 'none';
        }
    });

    <?php if(isset($_SESSION['abrirModalLogin'])) { ?>

        modal.style.display = 'flex';

        <?php if(isset($tipoMensagemLogin) && $tipoMensagemLogin == 'sucesso') { ?>

            setTimeout(() => {

                modal.style.display = 'none';

            }, 2000);

        <?php } ?>

    <?php } ?>

</script>

<?php

    unset($_SESSION['mensagemLogin']);
    unset($_SESSION['tipoLogin']);
    unset($_SESSION['abrirModalLogin']);

?>