<?php
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?action=login');
    exit;
}

include 'view/include/cabecalho.php';
?>

<link rel="stylesheet" href="css/paginas/minhaconta.css">

<a href="javascript:history.back()" class="btn_voltar_fixo">
    <span class="material-symbols-rounded">arrow_back</span>
</a>

<div class="titulo">
    <h1 class="titulo_bolinha">Minha Conta</h1>
</div>

<div class="subtitulo">
    <p>Gerencie suas informações.</p>
</div>

<div class="container_conta">

    <div class="card_usuario">

        <div class="container_foto">

            <?php if (!empty($_SESSION['usuario']['img_usuario'])): ?>
                <img src="uploads/usuarios/<?= $_SESSION['usuario']['img_usuario'] ?>" class="foto_perfil">
            <?php else: ?>
                <div class="foto_usuario">
                    <span class="material-symbols-rounded">account_circle</span>
                </div>
            <?php endif; ?>

            <form action="index.php?action=uploadFoto" method="POST" enctype="multipart/form-data" class="form_foto">
                <label for="uploadFoto" class="btn_editar_foto">
                    <span class="material-symbols-rounded">photo_camera</span>
                </label>
                <input type="file" name="fotoUsuario" id="uploadFoto" accept="image/*" onchange="this.form.submit()" hidden>
            </form>

        </div>

        <div class="info_usuario">
            <h2><?= $_SESSION['usuario']['nome_usuario'] ?></h2>
            <p class="nivel_acesso">Nivel de acesso: <?= $_SESSION['usuario']['rotulo_usuario'] ?? 'Administrador' ?></p>
        </div>

        <div class="botoes_usuario">
            <a href="#" class="btn_tag">
                <span class="material-symbols-rounded">favorite</span> Favoritos
            </a>
            <a href="#" class="btn_tag">
                <span class="material-symbols-rounded">bookmark</span> Salvos
            </a>
        </div>

    </div>

    <div class="area_dados">

        <div class="box_dado">
            <h3>Email cadastrado</h3>
            <div class="input_fake">
                <?= $_SESSION['usuario']['email_usuario'] ?>
            </div>
        </div>

        <div class="box_dado">
            <h3>Data de entrada</h3>
            <div class="input_fake">
                <?= 
                    date(
                        'd/m/Y',
                        strtotime($_SESSION['usuario']['data_cadastro'])
                    ) 
                ?>
            </div>
        </div>
        
        <a href="index.php?action=editarDados" class="btn_editar_dados">
            Editar dados
        </a>

        <div class="container_logout">

        <a href="index.php?action=logout" class="btn_logout">
            Sair da Conta
        </a>

    </div>

    </div>

</div>

<?php include 'view/include/rodape.php'; ?>