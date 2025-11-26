<?php
ini_set('session.cookie_path', '/');
session_start();


if (!isset($_SESSION['maestro_id'])) {
    header("Location: login.php");
    exit;
}

$maestro_id = $_SESSION['maestro_id'];

$nombre = htmlspecialchars($_SESSION['nombre']);
$apellido = htmlspecialchars($_SESSION['apellido']);
$lic = htmlspecialchars($_SESSION['lic']);




?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Clase - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/clase-detalle.css"> 
</head>
<body>
    <div class="sidebar">
        <div class="profile-info">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($nombre . ' ' . $apellido); ?>&background=random&color=fff&bold=true" alt="User Avatar">
            <div class="details">
                <div class="name"><?php echo $nombre . ' ' . $apellido; ?></div>
                <div class="role"><?php echo $lic; ?></div>
            </div>
        </div>
        <div class="logo">IAulaNova</div>
        <nav class="sidebar-nav">
            <a href="../Vista/panelPrincipalMaestro.php">
                <i class="fa-solid fa-home"></i>
                <span>Inicio</span>
            </a>
            <a href="../Vista/clases.php" class="active">
                <i class="fa-solid fa-chalkboard"></i>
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
                
                <div class="post-card post-input-container">
                    <form id="publicarForm" action ="crear_publicacion.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="clase_id" id="clase-id-input">
                        <input type="hidden" name="usuario_id" value="<?php echo htmlspecialchars($maestro_id); ?>">

                        <div class="form-group">
                            <input type="text" name="titulo" placeholder="Título de la publicación..." required>
                        </div>
                        
                        <div class="form-group">
                            <textarea name="contenido" placeholder="Escribe tu trabajo o anuncio aquí..." rows="4" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="fecha-entrega">📅 Fecha de Entrega (opcional):</label>
                            <input type="datetime-local" id="fecha-entrega" name="fecha_entrega">
                        </div>

                <div class="form-group">
                    <label for="ia-select">🧠 Recomendar IA para este trabajo (opcional):</label>
                    <select name="ia_recomendada" id="ia-select"> 
                        <option value="">-- No recomendar IA --</option>
                        </select>
                </div>

                        <div class="post-actions">
                            <div class="file-upload-container">
                                <label for="file-upload" class="file-upload-label">
                                    <i class="fa-solid fa-paperclip"></i>
                                    Adjuntar archivo
                                </label>
                                <input id="file-upload" name="archivo" type="file" class="file-upload-input">
                                <span id="file-name" class="file-name"></span>
                            </div>
                            <button type="submit" class="publish-btn">
                                <i class="fa-solid fa-paper-plane"></i>
                                Publicar
                            </button>
                        </div>
                    </form>
                </div>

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
            </div>
        </div>
    </div>

    <div id="editPostModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Editar Publicación</h2>
                <button class="close-btn" onclick="closeModal('editPostModal')">&times;</button>
            </div>
            <form id="editForm" action="../Controlador/editar_publicacion.php" method="POST">
                <input type="hidden" name="id" id="edit-post-id">
                <input type="hidden" name="usuario_id" value="<?php echo htmlspecialchars($maestro_id); ?>">

                <div class="form-group">
                    <input type="text" name="titulo" id="edit-titulo" placeholder="Título de la publicación..." required>
                </div>
                
                <div class="form-group">
                    <textarea name="contenido" id="edit-contenido" placeholder="Escribe tu trabajo o anuncio aquí..." rows="6" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="edit-fecha-entrega">📅 Fecha de Entrega (opcional):</label>
                    <input type="datetime-local" id="edit-fecha-entrega" name="fecha_entrega">
                </div>
                <div class="form-group">
                    <label for="edit-ia-select">🧠 Recomendar IA para este trabajo (opcional):</label>
                    <select name="ia_recomendada" id="edit-ia-select">
                        <option value="">-- No recomendar IA --</option>
                        </select>
                </div>


                
                

                <div class="modal-footer">
                    <button type="button" class="cancel-btn" onclick="closeModal('editPostModal')">Cancelar</button>
                    <button type="submit" class="publish-btn">
                        <i class="fa-solid fa-save"></i>
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="deliveries-modal" class="modal-overlay">
        <div class="modal-content" style="max-width: 750px; padding: 30px; border-radius: 15px;">
            <h3 style="color: var(--text-light); border-bottom: 2px solid var(--accent-purple); padding-bottom: 15px;">
                <i class="fa-solid fa-file-invoice"></i> Entregas de Tarea: <span id="deliveries-modal-title" style="color: var(--accent-purple);"></span>
            </h3>
            
            <div id="deliveries-list-container" style="margin-top: 20px;">
                <p style="text-align: center; color: var(--text-muted);">Cargando lista de entregas...</p>
            </div>
            
            <div class="modal-actions" style="justify-content: flex-end; margin-top: 30px;">
                <button type="button" class="btn-task modal-close-btn" onclick="closeDeliveriesModal()">
                    <i class="fa-solid fa-times-circle"></i> Cerrar
                </button>
            </div>
        </div>
    </div>

<script>
    // Inyectar la variable de PHP
    window.AppConfig = {
        maestroId: '<?php echo $maestro_id; ?>' 
    };
</script>
<script src="../js/clase-detalle.js"></script>
</body>
</html>