<?php

require_once '../Configuracion/conexion.php';
require_once '../modelo/clase.php';

header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'message' => 'Ocurrió un error inesperado.'
];

$id_clase = isset($_GET['id']) ? $_GET['id'] : null;

if ($id_clase !== null) {
 
    $id_clase = filter_var($id_clase, FILTER_VALIDATE_INT);

    if ($id_clase) {
        $clase_modelo = new Clase($pdo);// Creamos la instancia 

        if ($clase_modelo->eliminarClase($id_clase)) { // llamamos a la funcion 
            $response['status'] = 'success';
            $response['message'] = 'Clase eliminada exitosamente.';
        } else {
            $response['message'] = 'No se pudo eliminar la clase. Inténtalo de nuevo.';
        }
    } else {
        $response['message'] = 'ID de clase no válido.';
    }
} else {
    $response['message'] = 'No se proporcionó un ID de clase para eliminar.';
}

echo json_encode($response);// mandamos en formato json 
?>