<?php

ini_set('session.cookie_path', '/');
session_start();


if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: Menu_de_inicio.php");
    exit;
}


$nombre_alumno = htmlspecialchars($_SESSION['nombre'] ?? 'Alumno');
$apellido_alumno = htmlspecialchars($_SESSION['apellido'] ?? 'IAulaNova');
$alumno_id = htmlspecialchars($_SESSION['alumno_id'] ?? $_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mis Clases - <?php echo $nombre_alumno; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/clases-alumno.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">IAulaNova</div>
        
        <div class="sidebar-nav-wrapper">
            <nav class="sidebar-nav">
                <a href="panelPrincipalAlumno.php"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a>
                <a href="clases_alumno.php" class="active"><i class="fa-solid fa-chalkboard"></i><span>Mis Clases</span></a>
                <a href="../Controlador/obtenerCatalogoController.php"><i class="fa-solid fa-robot"></i><span>Catálogo IA</span></a>
                <a href="../Vista/foro.php"><i class="fa-solid fa-comments"></i><span>Foro</span></a>
                <a href="recomendaciones.php"><i class="fa-solid fa-lightbulb"></i><span>Recomendaciones</span></a>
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
            <h1>Mis Clases | Alumno: <?php echo $nombre_alumno . " " . $apellido_alumno; ?></h1>
            <div class="action-container">
                <div class="search-bar">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" placeholder="Buscar clase..." id="searchInput">
                </div>
                <a href="#" class="btn-join-class" id="show-join-form"><i class="fa-solid fa-user-plus"></i> Unirse a Clase</a>
            </div>
        </div>
        
        <div id="join-class-form">
            <h2>Unirse a una Clase</h2>
            <form id="formUnirseClase">
                <label for="codigo_clase">Introduce el Código de la Clase:</label>
                <input type="text" id="codigo_clase" name="codigo_clase" placeholder="Ej: MAT101-2025" required>
                <input type="hidden" name="alumno_id" value="<?php echo $alumno_id; ?>">
                <button type="submit">Unirme Ahora</button>
            </form>
        </div>
        
        <div class="classes-grid" id="listaClasesInscritas">
            <p style="color: var(--text-muted); text-align: center;">Cargando tus clases...</p>
        </div>
        
<script src="../js/clases_alumno.js"></script>
    </div>
</body>
</html>