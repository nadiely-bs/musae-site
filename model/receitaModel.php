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

    // busca as receitas por id e traz os dados do autor
    public function buscarPorId($idReceita) {
        $sql = "SELECT r.*, u.nome_usuario, u.sobrenome_usuario, u.img_usuario 
                FROM receitas r
                INNER JOIN usuarios u ON r.id_autor = u.id_usuario
                WHERE r.id_receita = :id";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':id', $idReceita, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // incrementa o contador de visualizações toda vez que a página é aberta
    public function incrementarVisualizacao($idReceita) {
        $sql = "UPDATE receitas SET visualizacoes_receita = visualizacoes_receita + 1 WHERE id_receita = :id";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':id', $idReceita, PDO::PARAM_INT);

        $stmt->execute();
    }

    // busca os ingredientes vinculados às suas respectivas quantidades e medidas
    public function buscarIngredientes($idReceita) {
        $sql = "SELECT ri.quantidade_ingrediente, ri.medida_ingrediente, i.nome_ingrediente 
                FROM receita_ingredientes ri
                INNER JOIN ingredientes i ON ri.id_ingrediente = i.id_ingrediente
                WHERE ri.id_receita = :id";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':id', $idReceita, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // busca todos os utensílios necessários
    public function buscarUtensilios($idReceita) {
        $sql = "SELECT u.nome_utensilio 
                FROM receita_utensilios ru
                INNER JOIN utensilios u ON ru.id_utensilio = u.id_utensilio
                WHERE ru.id_receita = :id";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':id', $idReceita, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // busca as etiquetas (dieta, temperatura, eventos) associadas à receita
    public function buscarEtiquetas($idReceita) {
        $sql = "SELECT e.nome_etiqueta, e.tipo_etiqueta 
                FROM receita_etiquetas re
                INNER JOIN etiquetas e ON re.id_etiqueta = e.id_etiqueta
                WHERE re.id_receita = :id";
                
        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':id', $idReceita, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // busca os passos organizados pela coluna ordem_passo
    public function buscarPassos($idReceita) {
        $sql = "SELECT * FROM receita_passos 
                WHERE id_receita = :id 
                ORDER BY ordem_passo ASC";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':id', $idReceita, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>