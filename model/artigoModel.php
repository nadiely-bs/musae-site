<?php
require_once __DIR__.'/../config/conexao.php';

class ArtigoModel {
    public function listarArtigosPorFiltros($idCat = null, $idSubcat = null) {
        $sql = "SELECT a.* FROM artigos a 
                INNER JOIN subcategorias s ON a.id_subcategoria = s.id_subcategoria 
                WHERE 1=1"; // 1=1 facilita a concatenacao de filtros

        // adiciona de acordo com o filtro aplicado
        if ($idSubcat) {
            $sql .= " AND a.id_subcategoria = :idSubcat";
        } 
        else if ($idCat) {
            $sql .= " AND s.id_categoria = :idCat";
        }

        $sql .= " ORDER BY a.data_publicacao_artigo DESC";
        
        $stmt = Conexao::getConn()->prepare($sql);

        if ($idSubcat) $stmt->bindValue(':idSubcat', $idSubcat, PDO::PARAM_INT);
        else if ($idCat) $stmt->bindValue(':idCat', $idCat, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>