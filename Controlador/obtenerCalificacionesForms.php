<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');


require_once __DIR__ . '/../Configuracion/conexion.php'; 
require_once __DIR__ . '/../modelo/CalificacionesForms.php'; 

try {
    $db = conectar(); 
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "ERROR", "msg" => "Fallo al conectar con la base de datos."]);
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}



// Obtiene el cuerpo de la solicitud HTTP 
$raw_input = file_get_contents('php://input');
$data = []; // Array para almacenar los datos finales.




// Verifica si hay datos brutos y si el método es POST (común para AJAX/cURL/Webhooks).
if (!empty($raw_input) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si la entrada no es JSON, intenta parsear la cadena como URL-encoded (ej. de Google Forms).
    parse_str($raw_input, $data);
} 

elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;
}


// Recolecta las variables del formulario (o webhook), aplicando trim() y usando el operador de fusión (??) para 
// evitar errores.
$nombre = trim($data['nombre'] ?? '');
$rol = trim($data['rol'] ?? '');
$nombreH = trim($data['nombreH'] ?? '');
$frecuencia = trim($data['frecuencia'] ?? '');
$puntuacion = trim($data['puntuacion'] ?? '');
$destacarIa = trim($data['destacarIa'] ?? '');
$comentarioHerramienta = trim($data['comentarioHerramienta'] ?? '');
$comentarioSistema = trim($data['comentarioSistema'] ?? '');
$recomendarUso = trim($data['recomendarUso'] ?? '');




// Valida que el método sea POST y que los campos esenciales estén presentes.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $nombre && $nombreH && $puntuacion) {
    
    // Define el array de datos listo para la inserción en el modelo.
    $datos_a_insertar = [
        'nombre' => $nombre,
        'rol' => $rol,
        'nombreH' => $nombreH,
        'frecuencia' => $frecuencia,
        'puntuacion' => (int)$puntuacion, // Convierte la puntuación a entero.
        'destacarIa' => $destacarIa,
        'comentarioHerramienta' => $comentarioHerramienta,
        'comentarioSistema' => $comentarioSistema,
        'recomendarUso' => $recomendarUso
    ];

    // Instancia el Modelo y ejecuta la inserción
    $model = new CalificacionesForms($db); 
    $exito = $model->insertarCalificacion($datos_a_insertar);

    

    if ($exito) {
        // Éxito: Envía código HTTP 200 y mensaje de confirmación.
        http_response_code(200);
        echo json_encode([
            "status" => "OK",
            "msg" => "Datos recibidos e insertados correctamente en la base de datos."
        ]);
    } else {
        // Error de BD: Envía código HTTP 500
        http_response_code(500);
        echo json_encode([
            "status" => "ERROR",
            "msg" => "Datos recibidos, pero falló la inserción en la base de datos."
        ]);
    }

} 
//Respuesta para Peticiones GET 
elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    // Informa que el endpoint está activo.
    http_response_code(200);
    echo json_encode([
        "status" => "INFO",
        "msg" => "Endpoint activo. Usa método POST para enviar datos desde Google Apps Script."
    ]);

} 

else {
    

    http_response_code(400);
    echo json_encode([
        "status" => "ERROR",
        "msg" => "Faltan campos esenciales (nombre, herramienta o puntuacion) o el método no es POST.",
        "server_method" => $_SERVER['REQUEST_METHOD']
    ]);
}
?>