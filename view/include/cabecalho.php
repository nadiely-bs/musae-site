<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <title>Musae</title>
</head>
<body>

<header>
    <div class="navbar">
        <div class="logo-musae">
            <a href="index.php?action=home">
                <img src="imagens/musae_logo.png" alt="Musae">
            </a>
        </div>

        <ul class="nav-links">
            <li><a href="index.php?action=home">home</a></li>
            
            <li class="dropdown">
                <a href="index.php?action=receitas">receitas</a>
                <ul class="dropdown-conteudo">
                    <li><a href="index.php?action=receitas&idCat=1">Doces</a></li>
                    <li><a href="index.php?action=receitas&idCat=2">Salgados</a></li>
                    <li><a href="index.php?action=receitas&idCat=3">Bebidas</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="index.php?action=blog">blog</a>
                <ul class="dropdown-conteudo">
                    <li><a href="index.php?action=blog&idCat=4">Dicas</a></li>
                    <li><a href="index.php?action=blog&idCat=5">Explorações</a></li>
                </ul>
            </li>    
        
            <li><a href="index.php?action=quemSomos">quem somos</a></li>
        </ul>

        <div class="direita">
            <div class="busca-container">
                <input type="text" id="campoBusca" onkeyup="buscar()" placeholder="Procura algo?">
                <span class="material-symbols-rounded icon-busca">search</span>
            </div>

            <li class="dropdown conta-dropdown">
                <?php if(isset($_SESSION['usuario'])) { ?>  
                    <a href="index.php?action=contaUsuario" class="link-foto-conta">    
                        <?php if (!empty($_SESSION['usuario']['img_usuario'])): ?>
                            <img src="uploads/usuarios/<?= $_SESSION['usuario']['img_usuario'] ?>" class="fotinha">
                        <?php else: ?>
                            <span class="material-symbols-rounded icon-conta">account_circle</span>
                        <?php endif; ?>
                    </a>

                    <a href="index.php?action=contaUsuario">
                        <div class="nome-usuario">                  
                            <?= htmlspecialchars($_SESSION['usuario']['nome_usuario']) ?>
                        </div>
                    </a>  
                <?php } else { ?>
                    <a href="index.php?action=cadastroUsuario">
                        <span class="material-symbols-rounded icon-conta">account_circle</span>
                    </a>
                <?php } ?>

                <ul class="dropdown-conteudo">
                    <?php if(isset($_SESSION['usuario'])) { ?>
                        <li><a href="index.php?action=contaUsuario">Minha Conta</a></li>
                        <li><a href="index.php?action=logoutUsuario">Sair da conta</a></li>
                        <li><a href="index.php?action=excluirUsuario">Excluir conta</a></li>
                    <?php } else { ?>
                        <li><a href="index.php?action=cadastroUsuario">Criar Conta</a></li>
                        <li><a href="#" class="abrirModalLogin">Fazer login</a></li>
                    <?php } ?>
                </ul>
            </li>

            <?php include __DIR__ . '/../usuarios/modalLogin.php'; ?>

        </div>
    </div>
</header>