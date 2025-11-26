<?php

header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../Configuracion/conexion.php'; 
require_once __DIR__ . '/../modelo/Calificaciones.php'; 

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

try {
    $db = conectar();
    if (!$db) {
        throw new Exception("No se pudo establecer conexión con la base de datos.");
    }

    $calificaciones = new Calificaciones($db);
    $accion = $_POST['accion'] ?? $_GET['accion'] ?? 'obtener';
    
    $usuario_id = $_SESSION['usuario_id'] ?? null;
    $rol = $_SESSION['rol'] ?? 'alumno'; 

    if ($accion === 'guardar') {
        $herramienta_id = $_POST['herramienta_id'] ?? null;
        $puntuacion     = $_POST['puntuacion'] ?? null;
        $comentario     = $_POST['comentario'] ?? '';
        
        if (!$herramienta_id || !$usuario_id || !$puntuacion) {
            http_response_code(400);
            echo json_encode(["error" => "Faltan parámetros obligatorios (Herramienta, Usuario o Puntuación)."]);
            exit;
        }

        if (!is_numeric($herramienta_id) || !is_numeric($puntuacion)) {
            http_response_code(400);
            echo json_encode(["error" => "Los IDs y la puntuación deben ser numéricos."]);
            exit;
        }

        $resultado = $calificaciones->guardarPuntuacion(
            (int)$herramienta_id,
            (int)$usuario_id,
            $rol,
            (int)$puntuacion,
            $comentario
        );

        if (isset($resultado['error'])) {
            http_response_code(409);
            echo json_encode(["error" => $resultado['error']]);
        } else {
            $message = ($resultado['status'] === 'updated') 
                ? "Calificación actualizada correctamente." 
                : "Calificación guardada correctamente.";
                
            echo json_encode(["status" => "success", "message" => $message]);
        }
        exit;
    }

    if ($accion === 'obtener') {
        $herramienta_id = $_GET['herramienta_id'] ?? $_POST['herramienta_id'] ?? null;

        if (!$herramienta_id || !is_numeric($herramienta_id)) {
            http_response_code(400);
            echo json_encode(["error" => "Falta el parámetro herramienta_id o es inválido."]);
            exit;
        }

        $promedio = $calificaciones->obtenerPromedioYTotal((int)$herramienta_id);
        $resenas  = $calificaciones->obtenerResenas((int)$herramienta_id);

        echo json_encode([
            "promedio" => (float)($promedio['promedio'] ?? 0),
            "total"    => (int)($promedio['total'] ?? 0),
            "resenas"  => $resenas ?? []
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($accion === 'obtener_top_ias') {
        // El límite por defecto es 4, pero se permite pasarlo por GET si se desea cambiar
        $limite = $_GET['limite'] ?? 4; 
        
        $resultado = $calificaciones->obtenerTopIAs((int)$limite);

        if (isset($resultado['error'])) {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => $resultado['error']]);
        } else {
            // Devuelve un arreglo de objetos JSON con el top de IAs
            echo json_encode(["status" => "success", "data" => $resultado], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    http_response_code(400);
    echo json_encode(["error" => "Acción no reconocida."]);
    exit;

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "error"   => "Excepción en el servidor",
        "detalle" => $e->getMessage(),
        "linea"   => $e->getLine(),
        "archivo" => basename($e->getFile())
    ], JSON_UNESCAPED_UNICODE);
    exit;
}