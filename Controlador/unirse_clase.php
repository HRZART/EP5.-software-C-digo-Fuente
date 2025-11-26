<?php

ini_set('session.cookie_path', '/');
session_start();

// Verifica la sesión y el método
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['alumno_id'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado o sesión expirada.']);
    exit;
}

require_once '../Configuracion/conexion.php'; 

$codigo_clase = trim($_POST['codigo_clase'] ?? '');
$alumno_id = $_SESSION['alumno_id'];

if (empty($codigo_clase)) {
    echo json_encode(['status' => 'error', 'message' => 'El código de la clase es obligatorio.']);
    exit;
}

try {

    $stmt = $pdo->prepare("SELECT Id FROM clases WHERE Codigo_clase = ?");
    $stmt->execute([$codigo_clase]);
    $clase = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$clase) {
        echo json_encode(['status' => 'error', 'message' => 'Clase no encontrada. Verifica el código.']);
        exit;
    }

    $id_clase = $clase['Id'];


    $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones WHERE Alumno_id = ? AND Clase_id = ?");
    $stmt->execute([$alumno_id, $id_clase]);
    if ($stmt->fetchColumn() > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Ya estás inscrito en esta clase.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO inscripciones (Alumno_id, Clase_id) VALUES (?, ?)");
    $stmt->execute([$alumno_id, $id_clase]);

    echo json_encode(['status' => 'success', 'message' => '¡Inscripción exitosa! Ya eres parte de la clase.']);

} catch (PDOException $e) {

    echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos al inscribir.']);
}
?>