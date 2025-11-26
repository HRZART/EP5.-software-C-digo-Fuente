<?php
// Controlador/subir_entrega.php

require_once "../Configuracion/conexion.php";
require_once "../modelo/Entrega.php";


header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Método de solicitud no permitido.']);
    exit;
}

// Recopilar y validar IDs 
$publicacion_id = isset($_POST['publicacion_id']) ? (int)$_POST['publicacion_id'] : 0;
$alumno_id      = isset($_POST['alumno_id']) ? (int)$_POST['alumno_id'] : 0;
$clase_id       = isset($_POST['clase_id']) ? (int)$_POST['clase_id'] : 0; 
//Mensaje de error 
if ($publicacion_id <= 0 || $alumno_id <= 0) {
    
    echo json_encode(['status' => 'error', 'message' => 'Datos de publicación o alumno inválidos.']);
    exit;
}

// Manejar la subida del archivo 
if (!isset($_FILES['task_file']) || $_FILES['task_file']['error'] !== UPLOAD_ERR_OK) {
    // Si la clave 'task_file' no existe o hay un error de subida (ej. archivo muy grande)
    $error_msg = 'No se subió ningún archivo o hubo un error de subida. ';
    if (isset($_FILES['task_file']) && $_FILES['task_file']['error'] == UPLOAD_ERR_INI_SIZE) {
        $error_msg .= 'El archivo excede el tamaño máximo permitido por el servidor.';
    }
    echo json_encode(['status' => 'error', 'message' => $error_msg]);
    exit;
}

// Inicializar variables
$file = $_FILES['task_file'];
$upload_dir = "../tareas/"; 
$nombre_original = basename($file['name']);
$extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
$nombre_temporal = $file['tmp_name'];

//  Validaciones de archivo
$tamano_maximo = 5 * 1024 * 1024; // 5 MB
$extensiones_permitidas = ['pdf'];

if ($file['size'] > $tamano_maximo) {
    echo json_encode(['status' => 'error', 'message' => 'El archivo es demasiado grande (máx 5MB).']);
    exit;
}

if (!in_array(strtolower($extension), $extensiones_permitidas)) {
    echo json_encode(['status' => 'error', 'message' => 'Solo se permiten archivos PDF.']);
    exit;
}

//  Definir la ruta de guardado del archivo
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0777, true)) {
        echo json_encode(['status' => 'error', 'message' => 'No se pudo crear el directorio de subida.']);
        exit;
    }
}

// Generar un nombre único para el archivo 
$nombre_unico = 'entrega_' . $publicacion_id . '_' . $alumno_id . '_' . uniqid() . '.' . $extension;
$target_path = $upload_dir . $nombre_unico;

// La ruta a guardar en la DB es relativa a la raíz del proyecto
$ruta_archivo_db = str_replace('../', '', $target_path);

//  Intentar mover el archivo a la ubicación final
if (!move_uploaded_file($nombre_temporal, $target_path)) {
    echo json_encode(['status' => 'error', 'message' => 'Fallo al mover el archivo al servidor. Verifica los permisos de la carpeta.']);
    exit;
}

//  Insertar/Actualizar la entrega en la base de datos usando el modelo
$pdo = null; 

try {
    $pdo = conectar();
    $entregaModel = new EntregaModelo($pdo); // Instancia del modelo
    
    // Llamar al método del modelo
    $ejecutado = $entregaModel->registrarEntrega($publicacion_id, $alumno_id, $nombre_original, $ruta_archivo_db);

    if ($ejecutado) {
        echo json_encode([
            'status' => 'success', 
            'message' => 'Tarea entregada/actualizada con éxito.',
            'ruta' => $ruta_archivo_db
        ]);
    } else {
        // Error de ejecución de BD. Eliminar el archivo subido.
        if (file_exists($target_path)) {
            unlink($target_path);
        }
        
        $message = $entregaModel->getError() ?: 'Error de base de datos al registrar la entrega.';
        echo json_encode(['status' => 'error', 'message' => $message]);
    }

} catch (PDOException $e) {
    // Manejo de errores de conexión. Eliminar el archivo subido.
    if (file_exists($target_path)) {
        unlink($target_path);
    }
    echo json_encode(['status' => 'error', 'message' => 'Error de conexión a la BD: ' . $e->getMessage()]);
} finally {
    $pdo = null;
}