<?php
// Controlador/obtener_entregas_publicacion.php
session_start();

header('Content-Type: application/json');

// --- 1. CONFIGURACIÓN Y REQUERIMIENTOS ---
// Asegúrate de que estas rutas son CORRECTAS respecto a la ubicación de este archivo.
require_once __DIR__ . '/../Configuracion/conexion.php'; 
require_once __DIR__ . '/../modelo/Reporte.php'; 


function sendErrorResponse(int $code, string $message) {
    http_response_code($code);
    echo json_encode(['status' => 'error', 'message' => $message]);
    exit;
}



if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendErrorResponse(405, 'Método no permitido. Use GET.');
}

// Obtener IDs de la URL
$publicacionId = $_GET['publicacion_id'] ?? null;
$claseId = $_GET['clase_id'] ?? null;

// Si claseId no vino en la URL o vino vacío, lo intentamos obtener de la sesión
if (empty($claseId) && isset($_SESSION['clase_activa_id'])) {
    $claseId = $_SESSION['clase_activa_id'];
}

// Validación final de los IDs
if (empty($publicacionId) || !is_numeric($publicacionId) || empty($claseId) || !is_numeric($claseId)) {

    sendErrorResponse(400, 'IDs de publicación o clase inválidos o no definidos.');
}

$publicacionId = (int)$publicacionId;
$claseId = (int)$claseId;


try {
    // La función conectar() debe lanzar una PDOException si falla
    $pdo = conectar(); 
    $reporteModel = new ReporteModelo($pdo);

    // Llamadas a los métodos del Modelo
    $entregas = $reporteModel->obtenerEntregasYAlumnos($publicacionId, $claseId);
    $totales = $reporteModel->obtenerTotales($publicacionId, $claseId);

    if ($totales === false) {
        sendErrorResponse(500, 'Error al obtener los totales de la clase.');
    }

    // Respuesta de éxito
    $response = [
        'status' => 'success',
        'entregas' => $entregas,
        'totales' => $totales
    ];

    http_response_code(200);
    echo json_encode($response);

} catch (PDOException $e) {
    sendErrorResponse(500, 'Error de base de datos. Mensaje: ' . $e->getMessage());
} catch (Exception $e) {
    sendErrorResponse(500, 'Error interno del servidor: ' . $e->getMessage());
}