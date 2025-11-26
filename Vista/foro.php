<?php
// Vista: foro.php (Con formulario de Nuevo Tema en un Modal con Imagen)

// ELIMINADO: require_once '../Controlador/obtenerPublicacionesControlador.php';

// Iniciar sesión si no está iniciada (esto es crucial para usar $_SESSION)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Variables de sesión
$nombre = htmlspecialchars($_SESSION['nombre'] ?? '');
$apellido = htmlspecialchars($_SESSION['apellido'] ?? '');
$usuario_id = htmlspecialchars($_SESSION['usuario_id'] ?? '');
$rol = htmlspecialchars($_SESSION['rol'] ?? '');

$dashboard_url = '#';
$clases_url = '#';
$catalogo_url = '../Controlador/obtenerCatalogoController.php';
$recomendaciones_url = 'recomendaciones.php'; 

if ($rol === 'alumno') {
    $dashboard_url = '../Vista/panelPrincipalAlumno.php';
    $clases_url = '../Vista/clases_alumno.php';
    $dato_extra = htmlspecialchars($_SESSION['carrera'] ?? 'N/A');
} elseif ($rol === 'maestro') {
    $dashboard_url = '../Vista/panelPrincipalMaestro.php';
    $clases_url = '../Vista/clases.php';
    $dato_extra = htmlspecialchars($_SESSION['lic'] ?? 'N/A');
}

// La URL base se mantiene para ser usada por JavaScript al generar los enlaces
$link_base = 'foroDetalle.php?usuario_id=' . urlencode($usuario_id) . '&id=';

// Mensajes de éxito/error (Limpiando la sesión después de usarlos)
$mensaje_exito = $_SESSION['exito_mensaje'] ?? null;
$mensaje_error = $_SESSION['error_mensaje'] ?? null;
unset($_SESSION['exito_mensaje'], $_SESSION['error_mensaje']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Foro - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/foro.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">IAulaNova</div>
        
        <div class="sidebar-nav-wrapper">
            <nav class="sidebar-nav">
                <a href="<?php echo $dashboard_url; ?>"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a>
                <a href="<?php echo $clases_url; ?>"><i class="fa-solid fa-chalkboard"></i><span>Mis Clases</span></a>
                <a href="<?php echo $catalogo_url; ?>"><i class="fa-solid fa-robot"></i><span>Catálogo IA</span></a>
                <a href="#" class="active"><i class="fa-solid fa-comments"></i><span>Foro</span></a>
                
                <a href="<?php echo $recomendaciones_url; ?>"><i class="fa-solid fa-lightbulb"></i><span>Recomendaciones</span></a>
                <a href="miPerfil.php"><i class="fa-solid fa-user-circle"></i><span>Mi Perfil</span></a>

                
                <a href="../Controlador/CerrarSesion.php" class="logout-link">
                    <i class="fa-solid fa-sign-out-alt"></i><span>Cerrar Sesión</span>
                </a>
            </nav>
        </div>
        <div class="sidebar-bottom">
            </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Foro de Reseñas y Preguntas 🗣️</h1>
            <div class="action-container">
                <div class="search-bar">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" placeholder="Buscar temas..." id="searchInput">
                </div>
            </div>
        </div>

        <?php if ($mensaje_exito): ?>
            <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> <?php echo $mensaje_exito; ?></div>
        <?php endif; ?>
        <?php if ($mensaje_error): ?>
            <div class="alert alert-error"><i class="fa-solid fa-times-circle"></i> <?php echo $mensaje_error; ?></div>
        <?php endif; ?>

        <div class="forum-header">
            <h2>Hilos Recientes</h2>
            <button class="new-topic-btn" id="openModalBtn">
                <i class="fa-solid fa-plus-circle"></i> Nuevo Tema
            </button>
        </div>

        <table class="topic-table" id="topicTable">
            <thead>
                <tr>
                    <th>Tema</th>
                    <th>Autor</th>
                    <th style="text-align:center;">Respuestas</th>
                    <th style="text-align:center;">Vistas</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody id="topicsTableBody">
                </tbody>
        </table>
        
        <p class="no-data" id="noDataMessage" style="display: none;">Parece que no hay temas en el foro. ¡Sé el primero en publicar!</p>
    </div>
    
    <div id="newTopicModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2><i class="fa-solid fa-feather-alt"></i> Crear Nueva Publicación</h2>
            
            <form id="newTopicForm" action="../Controlador/crearPublicacionControlador.php" method="POST" enctype="multipart/form-data">
                
                <input type="hidden" name="autor_id" value="<?php echo $usuario_id; ?>">
                <input type="hidden" name="autor_tipo" value="<?php echo $rol; ?>">

                <label for="titulo">Título del Tema</label>
                <input type="text" id="titulo" name="titulo" placeholder="Ej: Reseña sobre IA X o Pregunta sobre la clase Y" required maxlength="100">

                <label for="contenido">Contenido de la Publicación</label>
                <textarea id="contenido" name="contenido" rows="8" placeholder="Escribe el cuerpo de tu publicación, pregunta o reseña aquí..." required></textarea>

                <label for="imagen">Adjuntar Imagen (Opcional)</label>
                <input type="file" id="imagen" name="imagen" accept="image/*">

                <button type="submit" class="submit-btn"><i class="fa-solid fa-paper-plane"></i> Publicar Tema</button>
            </form>
        </div>
    </div>
    
<script>
    // Inyectar la variable de PHP
    window.AppConfig = {
        linkBase: '<?php echo $link_base; ?>' // Asegúrate de que $link_base esté definido
    };
</script>
<script src="../js/foro.js"></script>
</body>
</html>