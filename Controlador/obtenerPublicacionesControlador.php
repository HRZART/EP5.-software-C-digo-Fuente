<?php
require_once '../modelo/PublicacionModelo.php';


header('Content-Type: application/json; charset=utf-8');

try {
    $modelo = new PublicacionModelo();
    //llamamos a las funciones para poder visualizar las publicaciones y el total de vistas
    //que ha generado para el reporte de popularidad
    $publicaciones = $modelo->obtenerPublicaciones();
    $reporteMasVistas = $modelo->obtenerPublicacionesMasVistas(5);

    echo json_encode([
        "status" => "success",
        "publicaciones" => $publicaciones,
        "reporteMasVistas" => $reporteMasVistas
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
