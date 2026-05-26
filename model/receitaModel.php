<?php
require_once __DIR__.'/../config/conexao.php';

class ReceitaModel {
    public function listarReceitasPorFiltros($idCat = null, $idSubcat = null) {
        $sql = "SELECT r.* FROM receitas r 
                INNER JOIN subcategorias s ON r.id_subcategoria = s.id_subcategoria 
                WHERE 1=1"; // 1=1 facilita a concatenacao de filtros

        // adiciona de acordo com o filtro aplicado
        if ($idSubcat) {
            $sql .= " AND r.id_subcategoria = :idSubcat";
        } 
        else if ($idCat) {
            $sql .= " AND s.id_categoria = :idCat";
        }

        $sql .= " ORDER BY r.data_publicacao_receita DESC";
        
        $stmt = Conexao::getConn()->prepare($sql);

        if ($idSubcat) $stmt->bindValue(':idSubcat', $idSubcat, PDO::PARAM_INT);
        else if ($idCat) $stmt->bindValue(':idCat', $idCat, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>