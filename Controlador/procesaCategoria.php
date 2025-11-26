<?php
// Controlador/procesaCategoria.php

header('Content-Type: application/json');
require_once __DIR__ . '/../Configuracion/conexion.php';
require_once __DIR__ . '/../modelo/CategoriaIA.php';

$response = ['success' => false, 'message' => 'Acción no válida.'];

try {
    $categoriaIA = new CategoriaIA();
    
    // Usamos REQUEST para manejar tanto GET como POST
    $action = $_REQUEST['action'] ?? '';

    switch ($action) {
        //aqui el administrador puede ejecutar , eliminar o modificar una categoria 
        
        case 'listar':
            $categorias = $categoriaIA->getCategorias();
            $response = [
                'success' => true,
                'categorias' => $categorias,
                'message' => 'Categorías listadas con éxito.'
            ];
            break;
            
        case 'crear':
        case 'editar':
            // Recolección de datos
            $nombre = trim($_POST['Nombre'] ?? '');
            $descripcion = trim($_POST['Descripcion'] ?? null);
            
            // Validaciones básicas
            if (empty($nombre)) {
                throw new Exception("El nombre de la categoría es obligatorio.");
            }
            
            // Si la descripción es una cadena vacía, la convertimos a NULL para la BD
            if ($descripcion === "") {
                $descripcion = null;
            }

            if ($action === 'crear') {
                $creadoPor = trim($_POST['Creado_por'] ?? 'Usuario Desconocido');
                if ($categoriaIA->crearCategoria($nombre, $descripcion, $creadoPor)) {
                    $response = ['success' => true, 'message' => "Categoría '{$nombre}' creada con éxito."];
                } else {

                    throw new Exception("Error al crear. El nombre '{$nombre}' ya existe o hubo un error de conexión.");
                }
            } else { // editar
                $id = (int)($_POST['Id'] ?? 0);
                if ($id <= 0) {
                    throw new Exception("ID de categoría no válido para editar.");
                }
                
                if ($categoriaIA->editarCategoria($id, $nombre, $descripcion)) {
                    $response = ['success' => true, 'message' => "Categoría ID {$id} actualizada con éxito."];
                } else {
                    throw new Exception("Error al actualizar. El nombre '{$nombre}' ya existe o hubo un error de conexión.");
                }
            }
            break;

        case 'eliminar':
            $id = (int)($_POST['Id'] ?? 0);
            if ($id <= 0) {
                throw new Exception("ID de categoría no válido para eliminar.");
            }
            
            if ($categoriaIA->eliminarCategoria($id)) {
                $response = ['success' => true, 'message' => "Categoría ID {$id} eliminada con éxito."];
            } else {
                // Podría fallar si hay herramientas asociadas (FK), pero aquí solo reportamos el error genérico.
                throw new Exception("Error al eliminar categoría. Podría tener elementos asociados.");
            }
            break;

        default:
            throw new Exception("Acción no reconocida.");
    }
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    // Si la acción fue crear/editar y falló, enviamos un estado HTTP 400
    if ($action === 'crear' || $action === 'editar' || $action === 'eliminar') {
        http_response_code(400); 
    }
}

echo json_encode($response);