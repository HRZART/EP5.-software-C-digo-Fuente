<?php

session_start();
header('Content-Type: application/json');


require_once '../Configuracion/conexion.php'; 
require_once '../modelo/Publicacion.php';
require_once '../modelo/Archivo.php'; 


$response = ['status' => 'error', 'message' => 'Error desconocido.'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    $response['message'] = 'Método no permitido.';
    echo json_encode($response);
    exit;
}

if (!isset($_SESSION['maestro_id'])) {
    http_response_code(403);
    $response['message'] = 'Debes iniciar sesión para publicar.';
    echo json_encode($response);
    exit;
}


$claseId = $_POST['clase_id'] ?? null;
$titulo = $_POST['titulo'] ?? null;
$contenido = $_POST['contenido'] ?? null;
$iaRecomendada = $_POST['ia_recomendada'] ?? null;
$fechaEntrega = $_POST['fecha_entrega'] ?? null; 
$usuarioId = $_SESSION['maestro_id']; 

if (!$claseId || !$titulo || !$contenido) {
    http_response_code(400);
    $response['message'] = 'Faltan datos obligatorios para la publicación.';
    echo json_encode($response);
    exit;
}

try {
   
    
    global $pdo; 

    $pdo->beginTransaction();
    $publicacionModel = new Publicacion($pdo);
    $archivoModel = new Archivo($pdo);  // creamos las instancias 
    
    // Crear la Publicación 
    $publicacionId = $publicacionModel->crearPublicacion(
        $claseId, 
        $usuarioId, 
        $titulo, 
        $contenido, 
        $fechaEntrega, 
        $iaRecomendada
    );

    if (!$publicacionId) {
        throw new Exception("Fallo al insertar la publicación en la base de datos.");
    }

    // Gestión y Subida de Archivos (Lógica del Modelo de Archivo)
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $archivoModel->procesarArchivo($publicacionId, $_FILES['archivo']);
    }

    //  Confirmar Transacción
    $pdo->commit();
    $response = ['status' => 'success', 'message' => 'Publicación creada y archivos subidos correctamente.', 'publicacion_id' => $publicacionId];

} catch (Exception $e) {
    //  Revertir Transacción en caso de error
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // Devolver un mensaje de error detallado
    http_response_code(500);
    $response['message'] = 'Error al crear la publicación: ' . $e->getMessage();
}

echo json_encode($response);
