<?php
require_once __DIR__.'/../model/artigoModel.php';

class ArtigoController {
    // retorna a exibição geral do blog
    public function listarArtigos($idCat = null, $idSubcat = null) {
        $artigoModel = new ArtigoModel();

        return $artigoModel->listarArtigosPorFiltros($idCat, $idSubcat);
    }

    // retorna os artigos individuais
    public function exibirDetalhes($idArtigo) {
        if (!$idArtigo) {
            header("Location: index.php?action=artigos");
            exit;
        }

        $artigoModel = new ArtigoModel();
        
        // incrementa a visualização do artigo
        $artigoModel->incrementarVisualizacao($idArtigo);

        // array reúne todos os dados necessários
        $dadosArtigo = [];
        $dadosArtigo['artigo'] = $artigoModel->buscarPorId($idArtigo);
        
        // se a artigo não existir no banco, redireciona
        if (! $dadosArtigo['artigo']) {
            header("Location: index.php?action=artigos");
            exit;
        }

        $dadosArtigo['artigo'] = $artigoModel->buscarPorId($idArtigo);
        $dadosArtigo['subtitulos'] = $artigoModel->buscarSubtitulos($idArtigo);

        return $dadosArtigo;
    }
}
?>