<?php

require_once __DIR__ . '/../modelo/CategoriaIA.php';
$categoriaId = $_GET['id'] ?? null;
class obtenerCatalogoController {
    public function index() {
        $categoriaModel = new CategoriaIA();

        $categorias = $categoriaModel->getCategorias();


        require_once __DIR__ . '/../Vista/CatalogoIA_view.php';
    }
}


$controller = new obtenerCatalogoController();
$controller->index();
