<?php

ini_set('session.cookie_path', '/');

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: Menu_de_inicio.php");
    exit;
}

$nombre    = htmlspecialchars($_SESSION['nombre']);
$apellido = htmlspecialchars($_SESSION['apellido']);
$lic      = htmlspecialchars($_SESSION['lic']);
$usuario_id = htmlspecialchars($_SESSION['usuario_id']);
$rol = htmlspecialchars($_SESSION['rol']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
 <link rel="stylesheet" href="../css/panelPrincipalMaestro.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">IAulaNova</div>
        <div class="sidebar-nav-wrapper">
            <nav class="sidebar-nav">
                <a href="#" class="active">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>
                <a href="clases.php">
                    <i class="fa-solid fa-chalkboard"></i>
                    <span>Mis Clases</span>
                </a>
                <a href="../Controlador/obtenerCatalogoController.php">
                    <i class="fa-solid fa-robot"></i>
                    <span>Catálogo IA</span>
                </a>
                <a href="foro.php"> 
                    <i class="fa-solid fa-comments"></i> 
                    <span>Foro</span>
                </a>
                <a href="recomendaciones.php">
                    <i class="fa-solid fa-lightbulb"></i>
                    <span>Recomendaciones</span>
                </a>
                <a href="miPerfil.php">
                    <i class="fa-solid fa-user-circle"></i>
                    <span>Mi Perfil</span>
                </a>

                <a href="../Controlador/CerrarSesion.php" class="logout-link">
                    <i class="fa-solid fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </nav>
            <div class="sidebar-bottom">
                
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h1>Dashboard del Maestro</h1>
            <div class="profile-info">
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($nombre . "+" . $apellido); ?>&background=38b2ac&color=0a1128&bold=true&size=128" alt="Avatar de usuario">
                <span class="name"><?php echo $nombre; ?></span>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <div class="section-card profile-summary-card">
                <h2>Mi Resumen</h2>
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding-top: 15px;">
                    <div class="profile-summary">
                        <div class="avatar">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($nombre . "+" . $apellido); ?>&background=38b2ac&color=0a1128&bold=true&size=128" alt="Avatar de usuario">
                        </div> 
                        <div class="details">
                            <h3>¡Hola, <?php echo $nombre . " " . $apellido; ?>!</h3>
                            <p><?php echo $lic; ?></p>
                        </div>
                    </div>
                    <a href="#" class="action-button">Ver Perfil Completo</a>
                </div>
            </div>

            <div class="section-card news-card">
                <h2><i class="fa-solid fa-bullhorn"></i> Novedades</h2>
                <ul class="news-list">
                    <li class="news-item">
                        <h4>¡Nueva IA en el Catálogo!</h4>
                        <p>Descubre "Generador de Cuestionarios Inteligente" para tus clases.</p>
                    </li>
                    <li class="news-item">
                        <h4>Mantenimiento Programado</h4>
                        <p>Mejoras en el servidor el 25/10/2025 de 2:00 a 4:00 AM.</p>
                    </li>
                    <li class="news-item">
                        <h4>¡Webinar Gratuito!</h4>
                        <p>Únete a nuestra sesión sobre "Integrando IAs en la Educación".</p>
                    </li>
                </ul>
            </div>
            
            <div class="section-card my-classes-card">
                <h2><i class="fa-solid fa-graduation-cap"></i> Mis Clases Activas</h2>
                <div class="class-list" id="dashboardActiveClassesList"> 
                    <p style="text-align: center; color: var(--text-muted);">Cargando tus clases...</p>
                </div>
                <a href="clases.php" class="action-button">Gestionar Todas las Clases</a>
            </div>
            
            <div class="section-card">
                <h2><i class="fa-solid fa-chart-line"></i> Estadísticas Rápidas</h2>
                <div class="stats-container">
                    <div class="stat-item">
                        <div class="value" id="clasesActivasValue">4</div>
                        <div class="label">Clases Activas</div>
                    </div>
                    <div class="stat-item">
                        <div class="value" id="totalAlumnosValue">105</div>
                        <div class="label">Alumnos Totales</div>
                    </div>

                </div>
            </div>

            <div class="section-card ai-recommendations-card">
                <h2><i class="fa-solid fa-robot"></i> IAs recomendadas mediante encuestas</h2>
                
                <a href="https://docs.google.com/forms/d/e/1FAIpQLSdSRm4Er5KAUP_oQQdWYcROceLqUy4cmugqrrqseXABEDP5xw/viewform?usp=dialog" target="_blank" class="survey-button">
                    Realizar encuesta
                </a>

                <div class="ai-rec-list" id="aiRecommendationsList">
                    <p style="text-align: center; color: var(--text-muted);">Cargando recomendaciones de la comunidad...</p>
                </div>
                </div>

            <div class="activity-chart">
                <h2><i class="fa-solid fa-chart-bar"></i> Actividad Reciente</h2>
                <div class="chart-placeholder">
                    <p>Gráfico de uso y actividad (próximamente)</p>
                </div>
            </div>
        </div>
    </div>
    
  <script src="../js/panelPrincipalMaestro.js"></script>
</body>
</html>