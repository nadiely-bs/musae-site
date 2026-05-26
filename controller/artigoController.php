<?php
require_once __DIR__.'/../model/artigoModel.php';

class ArtigoController {
    
    public function listarArtigos($idCat = null, $idSubcat = null) {
        
        $artigoModel = new ArtigoModel();

        return $artigoModel->listarArtigosPorFiltros($idCat, $idSubcat);
    }
}
?>