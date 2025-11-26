<?php
// Iniciar sesión y establecer el tipo de contenido como JSON
ini_set('session.cookie_path', '/');
session_start();
header('Content-Type: application/json');

// Incluir la conexión y los modelos
require_once '../Configuracion/conexion.php';
require_once '../modelo/alumno.php';
require_once '../modelo/maestro.php';

// Conectar a la base de datos
$pdo = conectar();
$alumnoModel = new Alumno($pdo);
$maestroModel = new Maestro($pdo);


if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['rol'])) {
    http_response_code(401); // No autorizado
    echo json_encode(['success' => false, 'error' => 'Sesión no iniciada o inválida.']);
    exit;
}

$id = $_SESSION['usuario_id'];
$rol = $_SESSION['rol'];
$modelo = ($rol === 'alumno') ? $alumnoModel : $maestroModel;



if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // PETICIÓN GET: Cargar los datos del perfil
    
    $data = $modelo->obtenerInformacion($id);
    
    if ($data) {
        // Renombrar campos para consistencia
        if ($rol === 'alumno') {
            $data['dato_extra'] = $data['Carrera'];
            $data['titulo_extra'] = 'Carrera';
            unset($data['Carrera']);
        } elseif ($rol === 'maestro') {
            $data['dato_extra'] = $data['Grado']; // En tu modelo Maestro, lo renombraste a 'Grado'
            $data['titulo_extra'] = 'Ing/Lic/Maestría';
            unset($data['Grado']);
        }
        
        $data['rol'] = $rol;
        
        echo json_encode(['success' => true, 'data' => $data]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Error al cargar los datos del perfil.']);
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    
    $updateData = [
        'Nombre' => $input['nombre'] ?? '',
        'Apellido' => $input['apellido'] ?? '',
        'Matricula' => $input['matricula'] ?? '',
        'Correo' => $input['correo'] ?? '',
        'Contrasena' => $input['contrasena'] ?? '', 
    ];

    
    if ($rol === 'alumno') {
        $updateData['Carrera'] = $input['carrera'] ?? '';
    } elseif ($rol === 'maestro') {
        $updateData['Ingenieria'] = $input['grado'] ?? ''; 
    }


    if (empty($updateData['Nombre']) || empty($updateData['Apellido']) || empty($updateData['Correo']) || empty($updateData['Matricula'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Error: Faltan campos obligatorios.']);
        exit;
    }

    
    $resultado = $modelo->editar($id, $updateData);
    
    if ($resultado) {
        
        $_SESSION['nombre'] = $updateData['Nombre'];
        $_SESSION['apellido'] = $updateData['Apellido'];
        
        
        echo json_encode(['success' => true, 'message' => 'Perfil actualizado exitosamente.']);
    } else {
        http_response_code(500);
        $error = $modelo->getError() ?: 'No se pudo actualizar el perfil. Revise si el correo o matrícula ya existen.';
        echo json_encode(['success' => false, 'error' => $error]);
    }

} else {
    // Otros métodos no permitidos
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido.']);
}

?>