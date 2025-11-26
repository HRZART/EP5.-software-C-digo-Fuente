<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (headers_sent($file, $line)) {

    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'error',
        'message' => 'ERROR CRÍTICO: No se puede iniciar la sesión porque un archivo ya envió datos.',
        'debug_info' => "El problema está en el archivo: '$file', en la línea: $line."
    ]);
    exit();
}

ini_set('session.cookie_path', '/');
session_start();

header('Content-Type: application/json');

require_once '../Configuracion/conexion.php';
require_once '../modelo/Publicacion.php';

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado. No has iniciado sesión (revisado después del diagnóstico).']);
    exit();
}
$usuario_id = $_SESSION['usuario_id'];


$post_id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;
if (!$post_id) {
    echo json_encode(['status' => 'error', 'message' => 'El ID de la publicación no es válido o no fue proporcionado.']);
    exit();
}

try {
    $publicacion_modelo = new Publicacion($pdo);
    if ($publicacion_modelo->eliminarPublicacion($post_id, $usuario_id)) {
        echo json_encode(['status' => 'success', 'message' => 'Publicación eliminada correctamente.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No tienes permisos para eliminar esta publicación o no existe.']);
    }
} catch (Exception $e) {
    error_log("Error en eliminar_publicacion.php: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Ocurrió un error en el servidor.']);
}
?>