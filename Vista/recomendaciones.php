<?php
// Vista: recomendaciones.php - ADAPTADO PARA ALUMNO Y MAESTRO

ini_set('session.cookie_path', '/');
session_start();

// 1. **VERIFICACIÓN DE ACCESO GENERAL**
if (!isset($_SESSION['usuario_id'])) {
    header("Location: Menu_de_inicio.php");
    exit;
}

// CARACTERES LIMPIADOS
$nombre     = htmlspecialchars($_SESSION['nombre'] ?? '');
$apellido   = htmlspecialchars($_SESSION['apellido'] ?? '');
$usuario_id = htmlspecialchars($_SESSION['usuario_id'] ?? '');
$rol        = htmlspecialchars($_SESSION['rol'] ?? '');

// 2. **DEFINICIÓN DE RUTAS DINÁMICAS POR ROL**
if ($rol === 'alumno') {
    $dashboard_url = 'panelPrincipalAlumno.php';
    $clases_url = 'clases_alumno.php';
} elseif ($rol === 'maestro') {
    $dashboard_url = 'panelPrincipalMaestro.php';
    $clases_url = 'clases.php'; // Asume que 'clases.php' es la vista de clases para maestros
} else {
    // Valores de seguridad
    $dashboard_url = '#';
    $clases_url = '#';
}

$nombre_completo = $nombre . " " . $apellido;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Recomendaciones de IA - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
 <link rel="stylesheet" href="../css/recomendaciones.css">
   <script src="../js/recomendaciones.js"></script>
</head>
<body>
    <div class="sidebar">
        <div class="logo">IAulaNova</div>
        
        <div class="sidebar-nav-wrapper">
            <nav class="sidebar-nav">
                <a href="<?php echo $dashboard_url; ?>"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a>
                <a href="<?php echo $clases_url; ?>"><i class="fa-solid fa-chalkboard"></i><span>Mis Clases</span></a>
                <a href="../Controlador/obtenerCatalogoController.php"><i class="fa-solid fa-robot"></i><span>Catálogo IA</span></a>
                <a href="../Vista/foro.php"><i class="fa-solid fa-comments"></i><span>Foro</span></a>
                
                <a href="recomendaciones.php" class="active"><i class="fa-solid fa-lightbulb"></i><span>Recomendaciones</span></a>
                
                <a href="miPerfil.php"><i class="fa-solid fa-user-circle"></i><span>Mi Perfil</span></a>

                
                <a href="../Controlador/CerrarSesion.php" class="logout-link">
                    <i class="fa-solid fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </nav>
        </div>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <h1><i class="fa-solid fa-gem" style="color: gold;"></i> Top IAs Calificadas por la Comunidad de <?php echo ($rol === 'maestro' ? 'Maestros' : 'Alumnos'); ?></h1>
            <div class="search-bar">
                <i class="fa-solid fa-filter"></i>
                <input type="text" placeholder="Filtrar por nombre o etiqueta..." id="searchInput">
            </div>
        </div>
        
        <div class="recommendation-grid" id="recommendationGrid">
            </div>
    </div>
</body>
</html>