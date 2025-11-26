<?php
session_start();
require_once '../modelo/clase.php';
require_once '../Configuracion/conexion.php'; 

header("Content-Type: application/json");

if (!isset($_SESSION['maestro_id'])) {
    echo json_encode(["status" => "error", "message" => "Debes iniciar sesión como maestro"]);
    exit;
}

$maestro_id = $_SESSION['maestro_id'];

$claseModel = new Clase($pdo);//incluimos la estancia 

//usamos el metodo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre_clase'] ?? '';
    $codigo = $_POST['codigo_clase'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    if (empty($nombre) || empty($codigo)) {
        echo json_encode(["status" => "error", "message" => "Nombre y código son obligatorios"]);
        exit;
    }

    try {
        //Llamamos a la funcion para registrar la clase 
        $resultado = $claseModel->agregarClase($nombre, $codigo, $descripcion, $maestro_id);
        if ($resultado) {
            echo json_encode(["status" => "success", "message" => "Clase creada correctamente"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al crear la clase"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Error en la base de datos: " . $e->getMessage()]);
    }
}

