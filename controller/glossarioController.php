<?php
require_once __DIR__.'/../model/glossarioModel.php';

class GlossarioController {
    public function listarGlossarioUnificado($letra) {
        $glossarioModel = new GlossarioModel();

        return $glossarioModel->buscarTodoGlossario($letra);
    }
}
?>