<?php
require_once __DIR__.'/usuarioController.php';
require_once __DIR__.'/subcategoriaController.php';
require_once __DIR__.'/receitaController.php';
require_once __DIR__.'/artigoController.php';

$action = $_GET['action']??'home';

$idCat = $_GET['idCat'] ?? null;
$idSubcat = $_GET['idSubcat'] ?? null;

$ctrlUsuario = new UsuarioController();
$ctrlSubcategoria = new SubcategoriaController();
$ctrlReceita = new ReceitaController();
$ctrlArtigo = new ArtigoController();

$subcategorias = [];

switch ($action) {
    case 'home':
        include __DIR__."/../view/inicio/home.php";
        break;  

    case 'cadUsuario':
        $ctrlUsuario->cadastrarUsuario();
        break;

        case 'abrirLogin':
            $_SESSION['abrirModalLogin'] = true;
            header('location:index.php?action=home');
    
        break;
    
        case 'autenticarUsuario':
            require_once('usuarioController.php');
            $ctrlUsuario->autenticarUsuario();
            break;
    
        case 'minhaConta':
            include 'view/usuarios/contaUsuario.php';
            break;
    
        case 'uploadFoto':
            $ctrlUsuario->uploadFoto();
            break;
    
        case 'logout':
    
        require_once('usuarioController.php');
            $ctrlUsuario->logoutUsuario();
            break;
    
    case 'login':
        include __DIR__."/../view/usuarios/loginUsuario.php";
        break;

    case 'formCadUsuario':
        include __DIR__."/../view/usuarios/cadastroUsuario.php";
        break;

    case 'edtUsuario':
        include __DIR__."/../view/usuarios/edicaoUsuario.php";
        break;

    case 'quemSomos':
        include __DIR__."/../view/institucional/quemSomos.php";
        break;

    case '0-9':
    case 'A': case 'B': case 'C': case 'D': case 'E': case 'F':
    case 'G': case 'H': case 'I': case 'J': case 'K': case 'L':
    case 'M': case 'N': case 'O': case 'P': case 'Q': case 'R':
    case 'S': case 'T': case 'U': case 'V': case 'W': case 'X':
    case 'Y': case 'Z':
        // todos esses acima vão carregar a mesma página
        $letraSelecionada = $action; 
        include __DIR__."/../view/institucional/glossario.php";
        break;

    case 'receitas':
        if ($idCat) {
            $subcategorias = $ctrlSubcategoria->listarPorCategoria($idCat);
        }

        $listaReceitas = $ctrlReceita->listarReceitas($idCat, $idSubcat);
        
        include __DIR__."/../view/receitas/listagemReceitas.php";
        
        break;

    case 'blog':
        if ($idCat) {
            $subcategorias = $ctrlSubcategoria->listarPorCategoria($idCat);
        }

        $listaArtigos = $ctrlArtigo->listarArtigos($idCat, $idSubcat);

        include __DIR__."/../view/blog/listagemBlog.php";
        break;
    
    default: 
        include __DIR__."/../view/inicio/home.php";
        break;
}
?>