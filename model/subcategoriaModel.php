<?php
require_once __DIR__.'/../config/conexao.php';

class SubcategoriaModel {
    // traz o conteudo das categorias/subcategorias procuradas
    public function buscarPorCategoria($idCat) {
        $sql = "SELECT s.id_subcategoria, s.nome_subcategoria, c.nome_categoria 
                FROM subcategorias s
                INNER JOIN categorias c ON s.id_categoria = c.id_categoria
                WHERE s.id_categoria = :idCat";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindParam(":idCat", $idCat);
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>