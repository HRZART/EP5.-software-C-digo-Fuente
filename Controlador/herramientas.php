<?php
// Controlador/herramientas.php

require_once __DIR__ . '/../Configuracion/conexion.php'; 
require_once __DIR__ . '/../Modelo/Herramienta.php'; 
require_once __DIR__ . '/../Modelo/CategoriaIA.php'; 

class HerramientaController {

    public function mostrarPorCategoria() {
        //  Validar el ID
        $categoriaId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        //mensaje si el ID es = 0

        if ($categoriaId === 0) {
            http_response_code(400);
            die("Error: Se requiere un ID de categoría válido.");
        }


        $db = conectar();
        $herramientaModel = new Herramienta($db);
        $categoriaModel = new CategoriaIA();
        //llamamos al metodo para ver las herramientas por categoria


        $categoriaInfo = $categoriaModel->getCategoriaPorId($categoriaId);
        
        if (!$categoriaInfo) {
            http_response_code(404);
            die("Error 404: Categoría no encontrada.");
        }

        $nombreCategoria = $categoriaInfo['Nombre'];


        $herramientas = $herramientaModel->obtenerPorCategoriaId($categoriaId);
        

        require_once __DIR__ . '/../Vista/herramientas_por_categoria_view.php';
    }
}


$controller = new HerramientaController();
$controller->mostrarPorCategoria();
?>