<?php

ini_set('session.cookie_path', '/');
session_start();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Sesión no iniciada. Por favor, inicia sesión nuevamente."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}


$publicacion_id = $_GET['id'] ?? null;
$usuario_id_sesion = $_SESSION['usuario_id'] ?? null;

// Validar ID
if (empty($publicacion_id) || !is_numeric($publicacion_id)) {
    echo json_encode([
        "status" => "error",
        "message" => "ID de publicación no válido o faltante."
    ], JSON_UNESCAPED_UNICODE);
    exit;
}


require_once '../Modelo/PublicacionModelo.php';

try {
    $modelo = new PublicacionModelo(); // creamos la instancia 
    $publicacion_detalle = $modelo->obtenerPublicacionPorId($publicacion_id); // llamamos a la funcion

    if (!$publicacion_detalle) {
        echo json_encode([
            "status" => "error",
            "message" => "La publicación solicitada no existe o fue eliminada."
        ], JSON_UNESCAPED_UNICODE); // si no hay mandamos mensaje de error
        exit;
    }

   
    $comentarios = $publicacion_detalle->Comentarios ?? [];
    $respuestas_count = is_array($comentarios) ? count($comentarios) : 0;

    $response = [
        "status" => "success",
        "message" => "Detalle de la publicación obtenido correctamente.",
        "publicacion" => [
            "id" => (int)$publicacion_id,
            "titulo" => $publicacion_detalle->Titulo ?? "",
            "contenido" => $publicacion_detalle->Contenido ?? "",
            "autor_nombre" => $publicacion_detalle->Autor_Nombre ?? "",
            "autor_tipo" => $publicacion_detalle->Autor_Tipo ?? "",
            "fecha_publicacion" => $publicacion_detalle->Fecha_Publicacion ?? "",
            "visitas" => $publicacion_detalle->Visitas ?? 0,
            "imagen_ruta" => $publicacion_detalle->Imagen_Ruta ?? "", // si si hay mandamos en formato json
            "respuestas_count" => $respuestas_count,
            "comentarios" => $comentarios
        ],
        "usuario_sesion" => [
            "id" => (int)$usuario_id_sesion,
            "rol" => $_SESSION['rol'] ?? "",
            "nombre" => $_SESSION['nombre'] ?? "",
            "apellido" => $_SESSION['apellido'] ?? ""
        ]
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Error al obtener detalle de la publicación: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
