<?php
require_once __DIR__.'/../model/subcategoriaModel.php';

class SubcategoriaController {
    public function listarPorCategoria($idCat) {
        $subcategoria = new SubcategoriaModel();
        
        return $subcategoria->buscarPorCategoria($idCat);
    }
}

?>