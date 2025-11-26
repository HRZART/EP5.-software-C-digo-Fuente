<?php
ini_set('session.cookie_path', '/');
session_start();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../Vista/Menu_de_inicio.php");
    exit;
}

require_once '../modelo/PublicacionModelo.php';

// Solo aceptar POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../Vista/foro.php");
    exit;
}



// Ruta en el servidor (absoluta)
$uploadDir = __DIR__ . '/../imagenes/foro/';

// Asegurar que exista
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        $_SESSION['error_mensaje'] = "Error del sistema: No se pudo crear el directorio de imágenes.";
        header('Location: ../Vista/foro.php');
        exit();
    }
}

// Ruta base para el navegador (AJUSTA A TU PROYECTO)
$PROJECT_ROOT_URL = '/Proyecto_Estancia_ll/';

$usuario_id = intval($_SESSION['usuario_id']);
$rol = htmlspecialchars($_SESSION['rol'] ?? 'Alumno');

$titulo = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_STRING);
$contenido = filter_input(INPUT_POST, 'contenido', FILTER_SANITIZE_STRING);

// Valor predeterminado en base de datos
$ruta_imagen_db = null;

// Validación
if (empty($titulo) || empty($contenido)) {
    $_SESSION['error_mensaje'] = "El título y el contenido son obligatorios.";
    header("Location: ../Vista/foro.php");
    exit;
}

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {

    $file = $_FILES['imagen'];
    $allowed = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if (!in_array($file['type'], $allowed) || $file['size'] > $maxSize) {
        $_SESSION['error_mensaje'] = 'Solo JPG, PNG o GIF — Máximo 5MB.';
        header('Location: ../Vista/foro.php');
        exit();
    }

    // Nombre único
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('foro_', true) . '.' . $extension;

    // Ruta física (servidor)
    $uploadPath = $uploadDir . $fileName;

if (move_uploaded_file($file['tmp_name'], $uploadPath)) {

    // Ruta EXACTA que quieres guardar en la BD
    $ruta_imagen_db = '/Proyecto_Estancia_ll/imagenes/foro/' . $fileName;

} else {
    $_SESSION['error_mensaje'] = "Error al guardar la imagen. Revisar permisos.";
    header('Location: ../Vista/foro.php');
    exit;
}

}

$modelo = new PublicacionModelo();
$autor_tipo_db = ucfirst(strtolower($rol));

$resultado = $modelo->crearPublicacion(
    $titulo,
    $contenido,
    $autor_tipo_db,
    $usuario_id,
    $ruta_imagen_db
);

if ($resultado) {
    $_SESSION['exito_mensaje'] = "¡Publicación creada exitosamente!";
    header("Location: ../Vista/foro.php");
    exit;
} else {

    // Eliminar imagen si no se guardó en BD
    if ($ruta_imagen_db && file_exists($uploadPath)) {
        unlink($uploadPath);
    }

    $_SESSION['error_mensaje'] = "Error al guardar la publicación.";
    header("Location: ../Vista/foro.php");
    exit;
}
?>
