<?php
require_once __DIR__.'/../model/receitaModel.php';

class ReceitaController {
    // retorna a exibição geral das receitas
    public function listarReceitas($idCat = null, $idSubcat = null) {
        $receitaModel = new ReceitaModel();

        return $receitaModel->listarReceitasPorFiltros($idCat, $idSubcat);
    }

    // retorna as receitas individualmente
    public function exibirDetalhes($idReceita) {
        if (!$idReceita) {
            header("Location: index.php?action=receitas");
            exit;
        }

        $receitaModel = new ReceitaModel();
        
        // incrementa a visualização da receita
        $receitaModel->incrementarVisualizacao($idReceita);

        // array reúne todos os dados necessários
        $dadosReceita = [];
        $dadosReceita['receita'] = $receitaModel->buscarPorId($idReceita);
        
        // se a receita não existir no banco, redireciona
        if (! $dadosReceita['receita']) {
            header("Location: index.php?action=receitas");
            exit;
        }

        $dadosReceita['ingredientes'] = $receitaModel->buscarIngredientes($idReceita);
        $dadosReceita['utensilios'] = $receitaModel->buscarUtensilios($idReceita);
        $dadosReceita['etiquetas'] = $receitaModel->buscarEtiquetas($idReceita);
        $dadosReceita['passos'] = $receitaModel->buscarPassos($idReceita);

        return $dadosReceita;
    }
}
?>