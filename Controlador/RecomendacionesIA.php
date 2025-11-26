<?php


require_once __DIR__ . '/../Configuracion/conexion.php';
require_once __DIR__ . '/../modelo/Calificaciones.php';

// Establecer el encabezado para indicar que la respuesta será JSON
header('Content-Type: application/json; charset=utf-8');

// Conexión a la base de datos
try {
    
    $db = conectar(); 

} catch (Exception $e) {

    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error de conexión a la base de datos."]);
    exit;
}

//  Instanciar el modelo de Calificaciones
$calificaciones = new Calificaciones($db);

//  Obtener el límite de resultados (por defecto 4) desde la URL (ej: ?limite=4)
$limite = $_GET['limite'] ?? 4; 

try {
    // Llamar a la función TopIaRecomendadas
    $resultado = $calificaciones->TopIaRecomendadas((int)$limite); 

    if (isset($resultado['error'])) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => $resultado['error']]);
    } else {
        // Devolver los datos en formato JSON
        echo json_encode(["status" => "success", "data" => $resultado], JSON_UNESCAPED_UNICODE);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    error_log("Error en RecomendacionesIA.php: " . $e->getMessage());
    echo json_encode(["status" => "error", "message" => "Ocurrió un error interno del servidor."]);
}