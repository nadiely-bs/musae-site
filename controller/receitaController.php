<?php
require_once __DIR__.'/../model/receitaModel.php';

class ReceitaController {
    
    public function listarReceitas($idCat = null, $idSubcat = null) {

        $receitaModel = new ReceitaModel();

        return $receitaModel->listarReceitasPorFiltros($idCat, $idSubcat);
    }
}
?>