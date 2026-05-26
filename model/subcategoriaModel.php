<?php
require_once __DIR__.'/../config/conexao.php';

class SubcategoriaModel {
    public function buscarPorCategoria($idCat) {
        $sql = "SELECT id_subcategoria, nome_subcategoria 
                FROM subcategorias 
                WHERE id_categoria = :idCat";

        $stmt = Conexao::getConn()->prepare($sql);
        $stmt->bindParam(":idCat", $idCat);
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>