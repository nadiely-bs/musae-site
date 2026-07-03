<?php
require_once __DIR__.'/../config/conexao.php';

class ArtigoModel {
    // lista os artigos de acordo com a categoria/subcategoria explorada
    public function listarArtigosPorFiltros($idCat = null, $idSubcat = null) {
        $sql = "SELECT a.* FROM artigos a 
                INNER JOIN subcategorias s ON a.id_subcategoria = s.id_subcategoria 
                WHERE 1=1"; // 1=1 facilita a concatenacao de filtros (permite empilhar ANDs)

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

    // busca um artigo específico por id
    public function buscarPorId($idArtigo) {
        $sql = "SELECT a.*, u.nome_usuario, u.sobrenome_usuario, u.img_usuario 
                FROM artigos a
                INNER JOIN usuarios u ON a.id_autor = u.id_usuario
                WHERE a.id_artigo = :id";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':id', $idArtigo, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // incrementa o contador de visualizações toda vez que o artigo é aberto
    public function incrementarVisualizacao($idArtigo) {
        $sql = "UPDATE artigos 
                SET visualizacoes_artigo = visualizacoes_artigo + 1 
                WHERE id_artigo = :id";

        $stmt = Conexao::getConn()->prepare($sql);

        $stmt->bindValue(':id', $idArtigo, PDO::PARAM_INT);

        $stmt->execute();
    }

    // busca os subtitulos vinculados trazendo também os seus respectivos blocos de conteúdo
    public function buscarSubtitulos($idArtigo) {
        // o LEFT JOIN garante que mesmo que um subtítulo não tenha blocos, ele ainda apareça
        $sql = "SELECT s.id_subtitulo, s.nome_subtitulo, s.ordem_subtitulo,
                       b.id_bloco, b.ordem_bloco, b.tipo_bloco, b.conteudo_texto, 
                       b.img_bloco, b.legenda_img_bloco
                FROM artigos_subtitulos s
                LEFT JOIN artigos_blocos b ON s.id_subtitulo = b.id_subtitulo
                WHERE s.id_artigo = :id 
                ORDER BY s.ordem_subtitulo ASC, b.ordem_bloco ASC";

        $stmt = Conexao::getConn()->prepare($sql);
        
        $stmt->bindValue(':id', $idArtigo, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>