<?php
// verifica a existência da sessão
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?action=login');
    exit;
}

include 'view/include/cabecalho.php';
?>

<a href="javascript:history.back()" class="btn-voltar-fixo">
    <span class="material-symbols-rounded">arrow_back</span>
</a>

<div class="titulo-geral">
    <h1 class="titulo-bolinha">Minha Conta</h1>
</div>

<div class="subtitulo-geral">
    Gerencie suas informações.
</div>

<div class="container-conta">
    <div class="card-usuario">
        <div class="container-foto">
            <?php if (!empty($_SESSION['usuario']['img_usuario'])): ?>
                <img src="uploads/usuarios/<?= $_SESSION['usuario']['img_usuario'] ?>" class="foto-perfil">
            <?php else: ?>
                <div class="foto-usuario">
                    <span class="material-symbols-rounded">account_circle</span>
                </div>
            <?php endif; ?>

            <form action="index.php?action=uploadFotoUsuario" method="POST" enctype="multipart/form-data" class="form-foto">
                <label for="uploadFoto" class="btn-editar-foto">
                    <span class="material-symbols-rounded">photo_camera</span>
                </label>
                <input type="file" name="fotoUsuario" id="uploadFoto" accept="image/*" onchange="this.form.submit()" hidden>
            </form>

        </div>

        <div class="info-usuario">
            <h2><?= $_SESSION['usuario']['nome_usuario'] ?> <?= $_SESSION['usuario']['sobrenome_usuario'] ?></h2>
            <p class="nivel-acesso">Nivel de acesso: <?= $_SESSION['usuario']['rotulo_usuario'] ?? 'Comum' ?></p>
        </div>

        <div class="botoes-usuario">
            <a href="#" class="btn-tag">
                <span class="material-symbols-rounded">favorite</span> Favoritos
            </a>
            
            <a href="#" class="btn-tag">
                <span class="material-symbols-rounded">bookmark</span> Salvos
            </a>
        </div>
    </div>

    <div class="area-dados">
        <div class="box-dado">
            <label class="label-input">E-mail cadastrado</label>
            <div class="input-fake">
                <?= $_SESSION['usuario']['email_usuario'] ?>
            </div>
        </div>

        <div class="box-dado">
            <label class="label-input">Data de entrada</label>
            <div class="input-fake">
                <?= 
                    date(
                        'd/m/Y',
                        strtotime($_SESSION['usuario']['data_cadastro'])
                    ) 
                ?>
            </div>
        </div>
        
        <a href="index.php?action=abrirEdtUsuario" class="btn-editar-dados">
            Editar dados
        </a>

        <div class="container_logout">
        </div>
    </div>
</div>

<?php include 'view/include/rodape.php'; ?>