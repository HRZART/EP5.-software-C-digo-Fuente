<?php
session_start();
require_once '../modelo/Clase.php';
require_once '../Configuracion/conexion.php'; 

header("Content-Type: application/json");

if (!isset($_SESSION['maestro_id'])) {
    echo json_encode(["status" => "error", "message" => "Debes iniciar sesión como maestro"]);
    exit;
}

$maestro_id = $_SESSION['maestro_id'];

if (!isset($pdo)) {
    echo json_encode(["status" => "error", "message" => "Error de conexión a la base de datos (PDO no inicializado)."]);
    exit;
}

$claseModel = new Clase($pdo);

try {
    //  Obtener el listado básico de clases del maestro
    $clases = $claseModel->obtenerClasesPorMaestro($maestro_id);
    
    $clasesConTotal = [];
    
    //Obtener el TOTAL de Alumnos del Maestro usando el nuevo método
    $alumnosTotalesDelMaestro = $claseModel->contarAlumnosTotalesDelMaestro($maestro_id);
    
    // Iterar y enriquecer los datos de cada clase
    foreach ($clases as $clase) {
        $totalEstudiantes = $claseModel->contarEstudiantesPorClase($clase['Id']);
        $clase['TotalEstudiantes'] = $totalEstudiantes;
        $clasesConTotal[] = $clase;
    }
    
    //  Devolver la respuesta final con la lista de clases Y el total de alumnos
    echo json_encode([
        "status" => "success", 
        "data" => $clasesConTotal,
        "totalAlumnosMaestro" => $alumnosTotalesDelMaestro 
    ]);

} catch (PDOException $e) {
    error_log("Error al listar clases: " . $e->getMessage());
    echo json_encode(["status" => "error", "message" => "Error en la base de datos: " . $e->getMessage()]);
}
?>