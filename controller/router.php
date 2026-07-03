<?php
require_once __DIR__.'/usuarioController.php';
require_once __DIR__.'/subcategoriaController.php';
require_once __DIR__.'/receitaController.php';
require_once __DIR__.'/artigoController.php';
require_once __DIR__.'/glossarioController.php';

$action = $_GET['action']??'home';

$idCat = $_GET['idCat'] ?? null;
$idSubcat = $_GET['idSubcat'] ?? null;
$idReceita = $_GET['id'] ?? null;
$idArtigo = $_GET['id'] ?? null;

$ctrlUsuario = new UsuarioController();
$ctrlSubcategoria = new SubcategoriaController();
$ctrlReceita = new ReceitaController();
$ctrlArtigo = new ArtigoController();
$ctrlGlossario = new GlossarioController();

$subcategorias = [];

switch ($action) {
    // ----- HOME -----
    case 'home':
        include __DIR__.'/../view/inicio/home.php';
        break;  

    // ----- USUÁRIO -----
    // abrir páginas
    case 'cadastroUsuario':
        include __DIR__.'/../view/usuarios/cadastroUsuario.php';
        break;

    case 'contaUsuario':
        include __DIR__.'/../view/usuarios/contaUsuario.php';
        break;

    case 'edicaoUsuario':
        include __DIR__.'/../view/usuarios/edicaoUsuario.php';
        break;

    case 'cadastrarUsuario':
        $ctrlUsuario->cadastrarUsuario();
        break;

    // login e logout
    case 'autenticarUsuario':
        require_once('usuarioController.php');
        $ctrlUsuario->autenticarUsuario();
        break;
    
    case 'logoutUsuario':
        require_once('usuarioController.php');
        $ctrlUsuario->logoutUsuario();
        break;

    // manipulação
    case 'uploadFotoUsuario':
        $ctrlUsuario->uploadFotoUsuario();
        break;

    case 'excluirUsuario':
        $controller = new UsuarioController();
        $controller->excluirUsuario();
        break;

    // ----- INSTITUCIONAL -----
    // quem somos
    case 'quemSomos':
        include __DIR__.'/../view/institucional/quemSomos.php';
        break;

    // glossário
    case '0-9':
    case 'A': case 'B': case 'C': case 'D': case 'E': case 'F':
    case 'G': case 'H': case 'I': case 'J': case 'K': case 'L':
    case 'M': case 'N': case 'O': case 'P': case 'Q': case 'R':
    case 'S': case 'T': case 'U': case 'V': case 'W': case 'X':
    case 'Y': case 'Z':
        // todos esses acima vão carregar a mesma página
        $letraSelecionada = $action; 

        $itensGlossario = $ctrlGlossario->listarGlossarioUnificado($letraSelecionada);

        include __DIR__.'/../view/institucional/glossario.php';
        break;

    // ----- RECEITAS -----
    case 'receitas':
        if ($idCat) {
            $subcategorias = $ctrlSubcategoria->listarPorCategoria($idCat);
        }

        $listaReceitas = $ctrlReceita->listarReceitas($idCat, $idSubcat);
        
        include __DIR__.'/../view/receitas/listagemReceitas.php';
        
        break;

    case 'detalhesReceita':
        $dados = $ctrlReceita->exibirDetalhes($idReceita);
        include __DIR__.'/../view/receitas/detalhesReceita.php';
        break;

    // ----- BLOG -----
    case 'blog':
        if ($idCat) {
            $subcategorias = $ctrlSubcategoria->listarPorCategoria($idCat);
        }

        $listaArtigos = $ctrlArtigo->listarArtigos($idCat, $idSubcat);

        include __DIR__.'/../view/blog/listagemBlog.php';
        break;
    
    default: 
        include __DIR__.'/../view/inicio/home.php';
        break;

    case 'detalhesArtigo':
        $dados = $ctrlArtigo->exibirDetalhes($idArtigo);
        include __DIR__.'/../view/blog/detalhesArtigo.php';
        break;
}
?>