<?php
// Controlador/procesaDashboard.php

header('Content-Type: application/json');

// Incluir la conexión (asumo que está en Configuracion/conexion.php)
require_once __DIR__ . '/../Configuracion/conexion.php'; 

// Ajustar estas rutas si es necesario
require_once __DIR__ . '/../modelo/CategoriaIA.php'; 
// Asegúrate de que este es el nombre de tu archivo de modelo de herramientas
require_once __DIR__ . '/../modelo/Herramienta.php'; 

$response = ['success' => false, 'message' => 'Error al obtener datos del Dashboard.'];

try {
    // 1. Obtener la conexión a la BD
    $pdo = conectar(); // Llama a tu función de conexión, devuelve el objeto PDO
    
    // 2. Inicializar Modelos, pasándoles la conexión requerida
    $categoriaIA = new CategoriaIA(); // Asumo que CategoriaIA() maneja la conexión internamente o no la requiere en el constructor
    
    // 🌟 CORRECCIÓN CLAVE: Pasar el objeto de conexión ($pdo) al constructor de Herramienta
    $herramientaModel = new Herramienta($pdo); 
    
    // 3. Obtener datos de Categorías
    $todasCategorias = $categoriaIA->getCategorias();
    $totalCategorias = count($todasCategorias);
    
    // Ordenar y limitar categorías
    usort($todasCategorias, function($a, $b) {
        return $b['Id'] <=> $a['Id'];
    });
    $ultimasCategorias = array_slice($todasCategorias, 0, 3);
    
    // 4. Obtener Total de Herramientas
    // Asegúrate de que getTotalHerramientas() existe en tu clase Herramienta
    $totalHerramientas = $herramientaModel->getTotalHerramientas(); 
    

    $response = [
        'success' => true,
        'totalCategorias' => $totalCategorias,
        'ultimasCategorias' => $ultimasCategorias,
        'totalHerramientas' => $totalHerramientas
    ];
    
} catch (Exception $e) {
    // Manejo de errores que captura fallos de conexión
    $response['message'] = 'Error al procesar la solicitud: ' . $e->getMessage();
    http_response_code(500);
}

echo json_encode($response);