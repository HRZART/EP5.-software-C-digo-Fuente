<?php
// Controlador/listar_clases_alumno.php

ini_set('session.cookie_path', '/');
session_start();
header('Content-Type: application/json');

// 1. Verificación de Seguridad
if (!isset($_SESSION['alumno_id'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Sesión no iniciada.']);
    exit;
}

// Inclusión de Dependencias
require_once '../Configuracion/conexion.php'; 
require_once '../modelo/clase.php'; // Se incluye el modelo que contiene la lógica de consulta



$alumno_id = $_SESSION['alumno_id'];

// Coordinación (Llamada al Modelo)
$claseModel = new Clase($pdo);
$clases = $claseModel->obtenerClasesInscritasPorAlumno($alumno_id);

// Respuesta
if ($clases !== false) {
    echo json_encode(['status' => 'success', 'data' => $clases]);
} else {
    // Manejo de error de la base de datos reportado por el Modelo
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Error al consultar la base de datos.']);
}
?>