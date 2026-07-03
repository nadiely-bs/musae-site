<?php
require_once __DIR__.'/../config/conexao.php';

class GlossarioModel {
    public function buscarTodoGlossario($letra) {
        // define a condição de busca baseado na escolha do usuário
        if ($letra === '0-9') {
            $condicaoReceita = "titulo_receita REGEXP '^[0-9]'";
            $condicaoArtigo = "titulo_artigo REGEXP '^[0-9]'";
        } 
        else {
            $condicaoReceita = "titulo_receita LIKE :letra";
            $condicaoArtigo = "titulo_artigo LIKE :letra";
        }

        // junta as tabelas em uma única lista e ordena por apelidos comuns
        $sql = "SELECT id_receita AS id, titulo_receita AS titulo, 'receita' AS tipo 
                FROM receitas 
                WHERE $condicaoReceita
            
                UNION ALL
            
                SELECT id_artigo AS id, titulo_artigo AS titulo, 'artigo' AS tipo 
                FROM artigos 
                WHERE $condicaoArtigo
            
                ORDER BY titulo ASC";

        $stmt = Conexao::getConn()->prepare($sql);

        // se for uma letra, vincula o parâmetro para a busca com like
        if ($letra !== '0-9') {
            $stmt->bindValue(':letra', $letra . '%');
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>