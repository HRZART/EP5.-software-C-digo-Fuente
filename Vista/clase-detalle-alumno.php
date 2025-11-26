<?php
ini_set('session.cookie_path', '/');
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: Menu_de_inicio.php");
    exit;
}

$nombre     = htmlspecialchars($_SESSION['nombre']);
$apellido   = htmlspecialchars($_SESSION['apellido']);
$carrera    = htmlspecialchars($_SESSION['carrera']);
$usuario_id = htmlspecialchars($_SESSION['usuario_id']); 
$rol        = htmlspecialchars($_SESSION['rol']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Clase - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/clase-detalle-alumno.css">   
</head>
<body>
    <div class="sidebar">
        <div class="profile-info">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($nombre . ' ' . $apellido); ?>&background=random&color=fff&bold=true" alt="User Avatar">
            <div class="details">
                <div class="name"><?php echo $nombre . ' ' . $apellido; ?></div>
                <div class="role">Estudiante de <?php echo $carrera; ?></div> </div>
        </div>
        <div class="logo">IAulaNova</div>
        <nav class="sidebar-nav">
            <a href="../Vista/panelPrincipalAlumno.php">
                <i class="fa-solid fa-home"></i>
                <span>Inicio</span>
            </a>
            <a href="../Vista/clases_alumno.php" class="active">
                <i class="fa-solid fa-chalkboard-user"></i>
                <span>Mis Clases</span>
            </a>

        </nav>
        <div class="sidebar-bottom">
            <a href="../Controlador/CerrarSesion.php" class="sidebar-nav-item">
                <i class="fa-solid fa-sign-out-alt"></i>
                <span>Cerrar Sesión</span>
            </a>
        </div>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h1 id="class-title">Clase de ...</h1>
        </div>
        <div class="class-page-container">
            <div class="class-feed">
                <h2>Muro de la Clase</h2>
                
                <div id="feed-container">
                    <p style="color: var(--text-muted); text-align: center; margin-top: 50px;">Cargando publicaciones...</p>
                </div>
            </div>

            <div class="ia-recommendation">
                <div class="members-card">
                    <h3>Miembros de la Clase</h3>
                    <ul class="member-list">
                    </ul>
                </div>
                
                <div class="ia-card">
                    <h3>AI Relevante Sugerida</h3>
                    <p class="ia-category"><i class="fa-solid fa-brain"></i> Análisis de Datos</p>
                    <p class="ia-description">Esta herramienta puede ayudarte a resumir documentos complejos o preparar notas de estudio de manera eficiente.</p>
                    <a href="#" class="btn-ia-info"><i class="fa-solid fa-arrow-up-right-from-square"></i> Explorar Ahora</a>
                </div>
                
            </div>
        </div>
    </div>
    
    <div id="task-modal" class="modal-overlay">
        <div class="modal-content">
            <h3>Entregar Tarea: <span id="modal-task-title"></span></h3>
            
            <form id="task-upload-form" method="POST" enctype="multipart/form-data" action="../Controlador/subir_entrega.php">
                
                <input type="hidden" name="clase_id" id="modal-clase-id">
                <input type="hidden" name="publicacion_id" id="modal-publicacion-id">
                <input type="hidden" name="alumno_id" id="modal-alumno-id" value="<?php echo $usuario_id; ?>"> 
                
                <label for="task-file">Seleccionar archivo (PDF)</label>
                <input type="file" name="task_file" id="task-file" accept=".pdf" required>
                
                <div class="modal-actions">
                    <button type="button" class="btn-close-modal" onclick="closeModal()">
                        <i class="fa-solid fa-times-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="btn-submit-task">
                        <i class="fa-solid fa-upload"></i> Subir Entrega
                    </button>
                </div>
            </form>
        </div>
    </div>
   
<script>
    // Inyectar la variable de PHP
    window.AppConfig = {
        estudianteId: '<?php echo $usuario_id; ?>' 
    };
</script>
<script src="../js/clase-detalle-alumno.js"></script>
</body>
</html>