<?php



ini_set('session.cookie_path', '/');
session_start();


if (!isset($_SESSION['usuario_id'])) {
    header("Location: Menu_de_inicio.php");
    exit;
}

$nombre     = htmlspecialchars($_SESSION['nombre'] ?? '');
$apellido   = htmlspecialchars($_SESSION['apellido'] ?? '');
$usuario_id = htmlspecialchars($_SESSION['usuario_id'] ?? '');
$rol        = htmlspecialchars($_SESSION['rol'] ?? '');


$dashboard_url = '#'; 
$clases_url     = '#';      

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
    <title>Catálogo IA - IAulaNova</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/CatalogoIA_view.css">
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
                
                <a href="../Vista/recomendaciones.php">
                    <i class="fa-solid fa-lightbulb"></i>
                    <span>Recomendaciones</span>
                </a>
                
                <a href="../Vista/miPerfil.php"><i class="fa-solid fa-user-circle"></i><span>Mi Perfil</span></a>

                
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
            <h1>Catálogo de Herramientas IA 🤖</h1>
            <div class="action-container">
                <div class="search-bar">
                    <i class="fa-solid fa-search"></i>
                    
                    <input type="text" placeholder="Buscar categoría..." id="searchInput">
                </div>
            </div>
        </div>
        
        <p style="color: var(--text-muted); margin-bottom: 30px;">Explora las diferentes categorías para encontrar las herramientas que necesitas y potencia tu aprendizaje con la Inteligencia Artificial.</p>

    
        <?php 
        // Se asume que $categorias es provista por el controlador.
        if (!empty($categorias) && is_array($categorias)): 
            $default_icons = [
                'fa-pencil-alt', 
                'fa-palette',       
                'fa-chart-bar',     
                'fa-code',          
                'fa-microphone-alt', 
                'fa-lightbulb',
            ];
            $i = 0;
        ?>
            <div class="catalogo-grid">
                <?php foreach ($categorias as $categoria): 
                    
                    // Ciclo de 6 colores
                    $colorIndex = ($i % 6) + 1;
                    $cardIconClass = $categoria['iconClass'] ?? $default_icons[$i % count($default_icons)];
                    $bgColorClass = 'color-' . $colorIndex; 
                ?>
                    <a href="../Controlador/herramientas.php?id=<?php echo htmlspecialchars($categoria['Id']); ?>" 
                        class="categoria-card <?php echo $bgColorClass; ?>"
                        style="animation-delay: <?php echo 0.4 + ($i * 0.1); ?>s;">
                    
                        <i class="fa-solid <?php echo $cardIconClass; ?> icon-bg"></i>
                        <div>
                            <h2 class="categoria-nombre"><?php echo htmlspecialchars($categoria['Nombre']); ?></h2>
                            <p class="categoria-descripcion">
                                <?php echo !empty($categoria['Descripcion']) ? nl2br(htmlspecialchars($categoria['Descripcion'])) : 'Sin descripción disponible.'; ?>
                            </p>
                        </div>
                        <span class="categoria-enlace">
                            Ver Herramientas
                        </span>
                    </a>
                <?php 
                    $i++; 
                    endforeach; 
                ?>
            </div>
        <?php else: ?>
            <p class="no-data">Actualmente no hay categorías de IA registradas en el catálogo.</p>
        <?php endif; ?>
    

    </div>


    <script src="../js/CatalogoIA_view.js"></script>
</body>
</html>