<?php

session_start();

require_once '../modelo/PublicacionModelo.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['usuario_id'])) {
    header('Location: ../Vista/foro.php');
    exit();
}

$uploadDir = __DIR__ . '/../imagenes/foro/'; 

if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        $_SESSION['error_mensaje'] = "Error del sistema: No se pudo crear el directorio de subida de imágenes.";
        header('Location: ../Vista/foro.php'); // Redirige a un lugar seguro en caso de error fatal
        exit();
    }
}

$publicacion_id      = filter_input(INPUT_POST, 'publicacion_id', FILTER_VALIDATE_INT);
$autor_id            = filter_input(INPUT_POST, 'autor_id', FILTER_VALIDATE_INT);
$autor_tipo          = filter_input(INPUT_POST, 'autor_tipo', FILTER_SANITIZE_STRING);
$contenido           = filter_input(INPUT_POST, 'contenido', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$comentario_padre_id = filter_input(INPUT_POST, 'comentario_padre_id', FILTER_VALIDATE_INT);


if ($comentario_padre_id === false || $comentario_padre_id === null) {
    $comentario_padre_id = NULL;
}

$ruta_imagen_db = NULL;
$uploadPath = NULL; 


if (!$publicacion_id || !$autor_id || empty($autor_tipo) || empty($contenido)) {
    $_SESSION['error_mensaje'] = 'Error: Faltan campos obligatorios para el comentario (Contenido/ID).';
    header('Location: ../Vista/foroDetalle.php?id=' . $publicacion_id);
    exit();
}

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    
    $file = $_FILES['imagen'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5 MB

    // a. Validación de tipo MIME y tamaño del archivo
    if (!in_array($file['type'], $allowedTypes) || $file['size'] > $maxSize) {
        $_SESSION['error_mensaje'] = 'Error de imagen: Solo se permiten JPG, PNG o GIF, máximo 5MB.';
        header('Location: ../Vista/foroDetalle.php?id=' . $publicacion_id);
        exit();
    }
    
    // b. Generar nombre de archivo único
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('com_', true) . '.' . $extension;
    $uploadPath = $uploadDir . $fileName;

    // c. Mover el archivo subido
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        // Esta es la ruta que se guardará en la DB (relativa a la raíz web)
        $ruta_imagen_db = 'imagenes/foro/' . $fileName; 
    } else {
        // Error al mover, lo registramos pero permitimos que el texto se guarde (opcional)
        // En este caso, hacemos que falle toda la publicación del comentario.
        $_SESSION['error_mensaje'] = 'Error al mover la imagen subida. Fallo de escritura en el servidor.';
        header('Location: ../Vista/foroDetalle.php?id=' . $publicacion_id);
        exit();
    }
}


// Instanciar el modelo
$modelo = new PublicacionModelo();

//  Llamar al método del modelo para guardar el comentario
try {
    // Parámetros: Publicacion_Id, Comentario_Padre_Id (que ahora sí puede ser un entero), Contenido, Autor_Tipo, Autor_Id, Imagen_Ruta
    $resultado = $modelo->crearComentario($publicacion_id, $comentario_padre_id, $contenido, $autor_tipo, $autor_id, $ruta_imagen_db);

    if ($resultado) {
        $_SESSION['exito_mensaje'] = '¡Comentario publicado con éxito!';
    } else {
        // Si falla la DB, intentar borrar la imagen si se subió
        if ($uploadPath && file_exists($uploadPath)) {
            unlink($uploadPath);
        }
        $_SESSION['error_mensaje'] = 'Error al guardar el comentario en la base de datos.';
    }

} catch (Exception $e) {
    // Si falla la DB, intentar borrar la imagen si se subió
    if ($uploadPath && file_exists($uploadPath)) {
        unlink($uploadPath);
    }
    $_SESSION['error_mensaje'] = 'Error del sistema al crear comentario: ' . $e->getMessage();
}

// Redirigir de vuelta a la página de detalle
header('Location: ../Vista/foroDetalle.php?id=' . $publicacion_id);
exit();