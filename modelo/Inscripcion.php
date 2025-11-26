<?php


ini_set('session.cookie_path', '/');
session_start();
header('Content-Type: application/json');


require_once '../Configuracion/conexion.php'; 
require_once '../modelo/Inscripcion.php'; 


if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['alumno_id'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado o sesión expirada.']);
    exit;
}

$codigo_clase = trim($_POST['codigo_clase'] ?? '');
$alumno_id = (int)$_SESSION['alumno_id'];

if (empty($codigo_clase)) {
    echo json_encode(['status' => 'error', 'message' => 'El código de la clase es obligatorio.']);
    exit;
}

try {
    $pdo = conectar(); 
    $inscripcionModel = new InscripcionModelo($pdo); 

    // 1. Obtener ID de la clase
    $id_clase = $inscripcionModel->obtenerClaseIdPorCodigo($codigo_clase);

    if (!$id_clase) {
        $message = $inscripcionModel->getError() ?: 'Clase no encontrada. Verifica el código.';
        echo json_encode(['status' => 'error', 'message' => $message]);
        exit;
    }

    // 2. Verificar inscripción existente
    if ($inscripcionModel->estaAlumnoInscrito($alumno_id, $id_clase)) {
        echo json_encode(['status' => 'error', 'message' => 'Ya estás inscrito en esta clase.']);
        exit;
    }

    // 3. Realizar la inscripción
    if ($inscripcionModel->inscribirAlumno($alumno_id, $id_clase)) {
        echo json_encode(['status' => 'success', 'message' => '¡Inscripción exitosa! Ya eres parte de la clase.']);
    } else {
        // En caso de que falle la inserción por una razón no capturada antes.
        $message = $inscripcionModel->getError() ?: 'Error desconocido al inscribir.';
        echo json_encode(['status' => 'error', 'message' => $message]);
    }

} catch (PDOException $e) {
    // Esto captura errores de conexión o inicialización de PDO
    error_log("Fallo de conexión o inicialización: " . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos al conectar.']);
}
?>