<?php

$nombreCategoria = $nombreCategoria ?? 'Herramientas';
$herramientas = $herramientas ?? [];

ini_set('session.cookie_path', '/');
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: /RutaAbsoluta/Menu_de_inicio.php"); 
    exit;
}

$usuario_id = htmlspecialchars($_SESSION['usuario_id'] ?? '');
$rol = htmlspecialchars($_SESSION['rol'] ?? 'alumno'); 

$dashboard_url = '#'; 
$clases_url = '#'; 

if ($rol === 'alumno') {
    $dashboard_url = '../Vista/panelPrincipalAlumno.php';
    $clases_url = '../Vista/clases_alumno.php';
    $dato_extra = htmlspecialchars($_SESSION['carrera'] ?? 'N/A'); 
} elseif ($rol === 'maestro') {
    $dashboard_url = '../Vista/panelPrincipalMaestro.php';
    $clases_url = '../Vista/clases.php';
    $dato_extra = htmlspecialchars($_SESSION['lic'] ?? 'N/A');
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Herramientas de <?php echo htmlspecialchars($nombreCategoria); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/herramientas_por_categoria_view.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">IAulaNova</div>
        <div class="sidebar-nav-wrapper"> 
            <nav class="sidebar-nav">
                <a href="<?php echo $dashboard_url; ?>"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a>
                <a href="<?php echo $clases_url; ?>"><i class="fa-solid fa-chalkboard"></i><span>Mis Clases</span></a>
                <a href="../Controlador/obtenerCatalogoController.php" class="active"><i class="fa-solid fa-robot"></i><span>Catálogo IA</span></a>
                
                <a href="../Vista/foro.php"><i class="fa-solid fa-comments"></i><span>Foro</span></a>
                <a href="../Vista/recomendaciones.php"><i class="fa-solid fa-lightbulb"></i><span>Recomendaciones</span></a>
                
                <a href="../Vista/miPerfil"><i class="fa-solid fa-user-circle"></i><span>Mi Perfil</span></a>

                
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
            <h1>Herramientas en la Categoría: <?php echo htmlspecialchars($nombreCategoria ?? 'N/A'); ?> ⚙️</h1>
        </div>
        <a href="../Controlador/obtenerCatalogoController.php" class="back-link">
            &larr; Volver al Catálogo de Categorías
        </a>

        <?php 
        if (!empty($herramientas) && is_array($herramientas)): 
            $default_tool_icons = [
                'fa-lightbulb', 'fa-cogs', 'fa-magic', 'fa-robot', 'fa-brain',
                'fa-microchip', 'fa-laptop-code', 'fa-terminal', 'fa-feather-alt', 'fa-vector-square'
            ];
            $color_palette = ['color-bg-1', 'color-bg-2', 'color-bg-3', 'color-bg-4', 'color-bg-5'];
            $i = 0;
        ?>
            <div class="grid-container">
                <?php foreach ($herramientas as $h): 
                    $toolId = htmlspecialchars($h['Id'] ?? $h['ID_Herramienta'] ?? '0'); 
                    $toolIconClass = $h['Icono'] ?? $default_tool_icons[$i % count($default_tool_icons)]; 
                    $bgColorClass = $color_palette[$i % count($color_palette)];
                    $currentAvg = $h['Promedio_Estrellas'] ?? 0.0; 
                    $currentTotal = $h['Total_Valoraciones'] ?? 0;
                    
                    if (empty($toolId) || $toolId == '0') {
                        $toolId = '0';
                    }
                ?>
                    <div class="card" data-tool-id="<?php echo $toolId; ?>">
                        <i class="fa-solid <?php echo $toolIconClass; ?> bg-icon <?php echo $bgColorClass; ?>"></i>
                        <div class="card-icon-container">
                            <?php 
                            $logo_url = htmlspecialchars($h['Logo_URL'] ?? '');
                            $first_letter = !empty($h['Nombre']) ? htmlspecialchars(strtoupper($h['Nombre'][0])) : '?';
                            ?>
                            <?php if (!empty($logo_url)): ?>
                                <img src="<?php echo $logo_url; ?>" 
                                    alt="Logo de <?php echo htmlspecialchars($h['Nombre'] ?? 'Herramienta'); ?>" 
                                    class="card-logo"
                                    onerror="this.style.display='none'; this.closest('.card-icon-container').querySelector('.logo-fallback').style.display='flex';">
                                <div class="logo-fallback" style="display: none;"><?php echo $first_letter; ?></div>
                            <?php else: ?>
                                <div class="logo-fallback" style="display: flex;"><?php echo $first_letter; ?></div>
                            <?php endif; ?>
                        </div>
                        <h2 class="card-nombre"><?php echo htmlspecialchars($h['Nombre'] ?? 'Nombre Herramienta'); ?></h2>
                        <p class="card-descripcion"><?php echo nl2br(htmlspecialchars($h['Descripcion'] ?? 'Descripción no disponible.')); ?></p>

                        <div class="rating-display">
                            <span class="star-rating" style="--rating: <?php echo number_format((float)$currentAvg, 1); ?>;" aria-label="Calificación promedio: <?php echo number_format((float)$currentAvg, 1); ?> de 5">
                                </span>
                            <span class="average-text">
                                **<?php echo number_format((float)$currentAvg, 1); ?>** de 5
                            </span>
                        </div>
                        <div class="total-reviews">
                            (<?php echo $currentTotal; ?> valoraciones)
                        </div>
                        <span class="card-costo">Costo: <?php echo htmlspecialchars($h['Costo'] ?? 'N/A'); ?></span>
                        
                        <a href="<?php echo htmlspecialchars($h['URL'] ?? '#'); ?>" target="_blank" class="card-link">
                            Visitar Sitio Web 🔗
                        </a>

                        <button class="card-link review-button" data-tool-id="<?php echo $toolId; ?>">
                            Calificar y Ver Reseñas
                        </button>
                    </div>
                <?php $i++; endforeach; ?>
            </div>
        <?php else: ?>
            <p class="no-data">No se encontraron herramientas registradas para la categoría "<?php echo htmlspecialchars($nombreCategoria ?? 'N/A'); ?>".</p>
        <?php endif; ?>
    </div>


    <div id="reviewModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2>Reseñas de <span id="modalToolName">Herramienta IA</span></h2>
            
            <div class="user-rating-section">
                <h3>Tu Puntuación y Comentario</h3>
                <div id="modal-rating-stars" class="rating-stars big-stars" data-current-rating="0">
                    <i class="fa-solid fa-star star" data-value="1"></i>
                    <i class="fa-solid fa-star star" data-value="2"></i>
                    <i class="fa-solid fa-star star" data-value="3"></i>
                    <i class="fa-solid fa-star star" data-value="4"></i>
                    <i class="fa-solid fa-star star" data-value="5"></i>
                </div>
                <textarea id="reviewComment" placeholder="Escribe tu comentario aquí (máximo 255 caracteres)..." maxlength="255"></textarea>
                <button id="submitReview" class="card-link">Enviar Reseña</button>
                <p id="reviewMessage" style="color: var(--accent-green); margin-top: 10px; display: none; font-weight: bold;"></p>
            </div>

            <hr style="border-color: rgba(255, 255, 255, 0.1); margin: 30px 0;">

            <h3>Todas las Reseñas (<span id="totalReviewsCount">0</span>)</h3>
            <div id="reviewsList" class="reviews-container">
                <p id="noReviewsMessage">Aún no hay reseñas. ¡Sé el primero en calificar!</p>
            </div>
        </div>
    </div>
    <script>
    window.AppConfig = {
        userId: '<?php echo $usuario_id; ?>', // Siempre envuelve en comillas si es texto o puede ser vacío
        userRole: '<?php echo $rol; ?>'
    };
</script>


  <script src="../js/herramientas_por_categoria_view.js"></script>
</body>
</html>