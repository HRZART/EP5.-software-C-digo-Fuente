<?php


header('Content-Type: application/json; charset=utf-8');
require_once '../Configuracion/conexion.php';
require_once '../modelo/Publicacion.php';
require_once '../modelo/claseMiembros.php';
require_once '../modelo/Herramienta.php';

$response = ['status' => 'error', 'message' => 'Error desconocido.'];


if (!isset($_GET['clase_id']) || !is_numeric($_GET['clase_id'])) {
    $response['message'] = 'ID de clase no válido.';
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}

$claseId = (int)$_GET['clase_id'];
$alumnoId = (isset($_GET['alumno_id']) && is_numeric($_GET['alumno_id'])) ? (int)$_GET['alumno_id'] : null;

try {
    $pdo = conectar();

    // Modelos
    $publicacionModel = new Publicacion($pdo);
    $miembrosModel = new ClaseMiembrosModelo($pdo);
    $herramientaModel = new Herramienta($pdo);

    //  Información de la clase
    $clase = $miembrosModel->obtenerInformacionClase($claseId);
    if (!$clase) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Clase no encontrada.'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    //  Publicaciones con IA
    $publicaciones = $publicacionModel->obtenerPublicacionesPorClaseConIA($claseId, $alumnoId);

    //  Miembros (maestro + alumnos)
    $miembros = [];

    // Maestro
    if (!empty($clase['Maestro_Id'])) {
        $maestro = $miembrosModel->obtenerMaestro($clase['Maestro_Id']);
        if ($maestro) {
            $miembros[] = ClaseMiembrosModelo::agregarIniciales($maestro);
        }
    }

    // Alumnos
    $alumnos = $miembrosModel->obtenerAlumnosPorClase($claseId);
    foreach ($alumnos as $alumno) {
        $miembros[] = ClaseMiembrosModelo::agregarIniciales($alumno);
    }

    //  Herramientas IA 
    $todasHerramientas = $herramientaModel->obtenerTodas();

    // Respuesta JSON final
    $response = [
        'status' => 'success',
        'message' => 'Clase, publicaciones, miembros y herramientas cargadas correctamente.',
        'clase' => [
            'id' => $claseId,
            'nombre' => $clase['Nombre'] ?? 'Sin nombre'
        ],
        'publicaciones' => $publicaciones,
        'miembros' => $miembros,
        'herramientas' => $todasHerramientas
    ];

} catch (PDOException $e) {
    $response = [
        'status' => 'error',
        'message' => 'Error en la base de datos: ' . $e->getMessage()
    ];
}


echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit;
