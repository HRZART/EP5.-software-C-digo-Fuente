<?php
// ... encabezados y requerimientos ...
require_once __DIR__ . '/../Configuracion/conexion.php'; 
require_once __DIR__ . '/../modelo/CalificacionesForms.php'; 

// Obtener la conexión
$db = conectar(); 

$model = new CalificacionesForms($db); // creamos la instancia
$recomendaciones = $model->obtenerRecomendacionesAleatorias();//llamamos a la funcion 

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    "status" => "OK",
    "total" => count($recomendaciones),
    "recomendaciones" => $recomendaciones // mandamos en formato json 
]);
?>