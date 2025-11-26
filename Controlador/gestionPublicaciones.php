<?php
// Controlador: ../Controlador/gestionPublicaciones.php

session_start();

$admin_autor_id = 1; 
$admin_autor_tipo = 'Admin'; 

require_once __DIR__ . '/../Configuracion/conexion.php'; 
require_once __DIR__ . '/../modelo/PublicacionModelo.php';
require_once __DIR__ . '/../modelo/Calificaciones.php'; 


$db = $pdo; 
$publicacionModelo = new PublicacionModelo($db);
$calificacionesModel = new Calificaciones($db); 


$mensaje_estado = ''; 
$publicacion_a_editar = null; 
$resena_a_editar = null; 
$publicaciones = []; 
$resenas_moderacion = []; 




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    switch ($accion) {
        
        
        case 'crear':
            $titulo = trim($_POST['titulo'] ?? '');
            $contenido = trim($_POST['contenido'] ?? '');
            $imagenRuta = null; 

            if (!empty($titulo) && !empty($contenido)) {
                $exito = $publicacionModelo->crearPublicacion($titulo, $contenido, $admin_autor_tipo, $admin_autor_id, $imagenRuta);
                if ($exito) {
                    header("Location: gestionPublicaciones.php?msg=creado"); 
                    exit();
                } else {
                    $mensaje_estado = '<div class="alert error"> Error al crear la publicación.</div>';
                }
            } else {
                $mensaje_estado = '<div class="alert warning"> El título y el contenido no pueden estar vacíos.</div>';
            }
            break;
            
        case 'eliminar':
            $id = intval($_POST['id_eliminar'] ?? 0);
            if ($id > 0) {
                $exito = $publicacionModelo->eliminarPublicacion($id);
                if ($exito) {
                    header("Location: gestionPublicaciones.php?msg=eliminado");
                    exit();
                } else {
                    $mensaje_estado = '<div class="alert error"> Error al eliminar la publicación ID ' . $id . '.</div>';
                }
            }
            break;
            
        case 'actualizar':
            $id = intval($_POST['id_publicacion'] ?? 0);
            $titulo = trim($_POST['titulo'] ?? '');
            $contenido = trim($_POST['contenido'] ?? '');
            $imagenRuta = null; 

            if ($id > 0 && !empty($titulo) && !empty($contenido)) {
                $exito = $publicacionModelo->actualizarPublicacion($id, $titulo, $contenido, $imagenRuta);
                if ($exito) {
                    header("Location: gestionPublicaciones.php?msg=actualizado");
                    exit();
                } else {
                    $mensaje_estado = '<div class="alert error"> Error al actualizar la publicación ID ' . $id . '.</div>';
                }
            } else {
                $mensaje_estado = '<div class="alert warning"> ID, título y contenido son requeridos para actualizar.</div>';
            }
            break;

        
        case 'eliminar_resena':
            $id = intval($_POST['id_eliminar'] ?? 0);
            if ($id > 0) {
                // Aquí usamos la función que debe estar en el modelo Calificaciones
                $resultado = $calificacionesModel->eliminarPuntuacion($id); 
                if (isset($resultado['status']) && $resultado['status'] === 'deleted') {
                    header("Location: gestionPublicaciones.php?msg=resena_eliminada");
                    exit();
                } else {
                    $mensaje_estado = "<div class='alert error'> Error al eliminar reseña ID $id: " . htmlspecialchars($resultado['error'] ?? 'Desconocido') . "</div>";
                }
            } else {
                $mensaje_estado = "<div class='alert warning'> ID de reseña inválido.</div>";
            }
            break;

        case 'actualizar_resena':
            $id = intval($_POST['id_resena'] ?? 0);
            $puntuacion = (int)($_POST['puntuacion'] ?? 0);
            $comentario = trim($_POST['comentario'] ?? '');

            if ($id > 0 && $puntuacion >= 1 && $puntuacion <= 5) {
                // Aquí usamos la función que debe estar en el modelo Calificaciones
                $resultado = $calificacionesModel->editarPuntuacion($id, $puntuacion, $comentario); 
                if (isset($resultado['status']) && $resultado['status'] === 'updated') {
                    header('Location: gestionPublicaciones.php?msg=resena_actualizada'); 
                    exit;
                } else {
                    $mensaje_estado = "<div class='alert error'>❌ Error al actualizar reseña ID $id: " . htmlspecialchars($resultado['error'] ?? 'No se hicieron cambios') . "</div>";
                }
            } else {
                $mensaje_estado = "<div class='alert warning'>⚠️ Datos de reseña inválidos. Puntuación debe ser entre 1 y 5.</div>";
            }
            break;
            
        default:
            // Acción no reconocida
            break;
    }
}


//  Mostrar mensajes después de la redirección
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'creado':
            $mensaje_estado = '<div class="alert success">✅ Publicación creada con éxito.</div>';
            break;
        case 'eliminado':
            $mensaje_estado = '<div class="alert success">🗑️ Publicación eliminada con éxito.</div>';
            break;
        case 'actualizado':
            $mensaje_estado = '<div class="alert success">✏️ Publicación actualizada con éxito.</div>';
            break;
        case 'resena_eliminada': 
            $mensaje_estado = '<div class="alert success">🗑️ Reseña eliminada con éxito.</div>';
            break;
        case 'resena_actualizada': 
            $mensaje_estado = '<div class="alert success">✏️ Reseña actualizada con éxito.</div>';
            break;
        default:
            break;
    }
}

// Cargar datos si la acción es "editar" publicación
if (isset($_GET['accion']) && $_GET['accion'] === 'editar') {
    $id = intval($_GET['id'] ?? 0);
    if ($id > 0) {
        $publicacion_completa = $publicacionModelo->obtenerPublicacionPorId($id);
        if ($publicacion_completa) {
            $publicacion_a_editar = (object)[
                'Id' => $publicacion_completa->Id,
                'Titulo' => $publicacion_completa->Titulo,
                'Contenido' => $publicacion_completa->Contenido,
            ];
        } else {
            $mensaje_estado = '<div class="alert error">❌ Publicación no encontrada.</div>';
        }
    }
}

//  Cargar datos si la acción es "editar_resena"
if (isset($_GET['accion']) && $_GET['accion'] === 'editar_resena') {
    $id_resena = intval($_GET['id_resena'] ?? 0); 
    if ($id_resena > 0) {
        // Llama a la función que debe existir en Calificaciones.php
        $resena_a_editar = $calificacionesModel->obtenerResenaConDetallesPorId($id_resena); 
        if (!$resena_a_editar) {
            $mensaje_estado = '<div class="alert error">❌ Reseña no encontrada.</div>';
        }
    }
}


$publicaciones = $publicacionModelo->obtenerPublicaciones();

// Obtener todas las reseñas para la tabla de moderación
$resenas_moderacion = $calificacionesModel->obtenerResenasConDetallesParaModeracion();


// Incluir la vista
require_once __DIR__ . '/../vista/AdminPublicaciones-reseñas.php';
?>